<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\AdminSettings;
use App\Models\Images;
use App\Models\Subscriptions;
use App\Models\User;
use App\Models\Plans;
use App\Helper;
use Mail;
use Carbon\Carbon;
use App\Models\PaymentGateways;

class SubscriptionsController extends Controller
{
	use Traits\FunctionsTrait;

	public function __construct(AdminSettings $settings, Request $request) {
		$this->settings = $settings::first();
		$this->request = $request;
	}

    public function buy()
		{
			// Check Plan exists
			$plan = Plans::wherePlanId($this->request->plan)->whereStatus('1')->firstOrFail();

			$messages = [
			'interval.in' => trans('misc.error'),
			'billing_name.required' => 'Please enter your full name for the invoice.',
			'billing_country_id.required' => 'Please select your billing country.',
			'billing_address.required' => 'Please enter your billing street address.',
			'billing_city.required' => 'Please enter your billing city.',
			'billing_zip.required' => 'Please enter your billing postal/ZIP code.',
			'billing_gstin.regex' => 'Please enter a valid 15-character GSTIN.',
		];

		$selectedCountry = $this->request->billing_country_id
			? \App\Models\Countries::find($this->request->billing_country_id)
			: null;
		$isBillingIndia = $selectedCountry && strtoupper($selectedCountry->country_code) === 'IN';

		//<---- Validation
		$validator = Validator::make($this->request->all(), [
				'payment_gateway' => 'required',
				'interval' => 'required|in:month,year',
				'plan' => 'required',
				'billing_name' => 'required|string|min:2|max:100',
				'billing_country_id' => 'required|exists:countries,id',
				'billing_address' => 'required|string|max:255',
				'billing_city' => 'required|string|max:100',
				'billing_zip' => 'required|string|max:30',
				'billing_company' => 'nullable|string|max:150',
				'billing_state' => ($isBillingIndia ? 'required' : 'nullable') . '|string|max:100',
				'billing_gstin' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/i'],
	    	], $messages);

			if ($validator->fails()) {
			        return response()->json([
					        'success' => false,
					        'errors' => $validator->getMessageBag()->toArray(),
					    ]);
			    }

			// Persist validated billing details on the user before payment
			$user = auth()->user();
			$user->name = trim($this->request->billing_name);
			$user->countries_id = $this->request->billing_country_id;
			$user->state = $this->request->billing_state ? trim($this->request->billing_state) : null;
			$user->customer_gstin = $this->request->billing_gstin ? strtoupper(trim($this->request->billing_gstin)) : null;
			if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'company')) {
				$user->company = $this->request->billing_company ? trim($this->request->billing_company) : null;
				$user->address = trim($this->request->billing_address);
				$user->city = trim($this->request->billing_city);
				$user->zip = trim($this->request->billing_zip);
			}
			$user->save();

			if ($selectedCountry && !empty($selectedCountry->country_code)) {
				session()->put('user_country', strtoupper($selectedCountry->country_code));
			}

			\App\Services\AnalyticsService::logEvent('payment_attempt', request()->fullUrl(), null, [
				'plan_id' => $plan->plan_id,
				'plan_name' => $plan->name,
				'interval' => $this->request->interval,
				'payment_gateway' => $this->request->payment_gateway,
			]);

					// Wallet
	        if ($this->request->payment_gateway == 'wallet') {
	          return $this->wallet();
	        }

					// Get name of Payment Gateway
					$payment = PaymentGateways::whereId($this->request->payment_gateway)->whereSubscription('1')->first();

					if (! $payment) {
						return response()->json([
								'success' => false,
								'errors' => ['error' => trans('misc.payments_error')],
						]);
					}

					$isIndia = Helper::isIndia();
					if ($isIndia && $payment->name !== 'Razorpay') {
						return response()->json([
								'success' => false,
								'errors' => ['error' => 'Razorpay is the required payment gateway for customers in India.'],
						]);
					}

					// Razorpay JSON redirect for AJAX checkout
					if ($payment->name == 'Razorpay') {
						return response()->json([
							'success' => true,
							'url' => route('razorpay.subscription', $this->request->only(['plan', 'interval', 'payment_gateway']))
						]);
					}

					// PayPal JSON redirect for AJAX checkout
					if ($payment->name == 'PayPal') {
						return response()->json([
							'success' => true,
							'url' => route('paypal.subscription', $this->request->only(['plan', 'interval', 'payment_gateway']))
						]);
					}

					// Stripe JSON redirect for AJAX checkout
					if ($payment->name == 'Stripe') {
						return response()->json([
							'success' => true,
							'url' => route('stripe.subscription', $this->request->only(['plan', 'interval', 'payment_gateway']))
						]);
					}

					$routePayment = str_slug($payment->name).'.subscription';

					// Send data to the payment processor
					return redirect()->route($routePayment, $this->request->only(['plan', 'interval', 'payment_gateway']));

		}//<--------- End Method  Send

		private function wallet()
		{
			$plan = Plans::wherePlanId($this->request->plan)->whereStatus('1')->firstOrFail();
			$planPrice = $this->request->interval == 'month' ? $plan->localized_price : $plan->localized_price_year;
			$currencyCode = Helper::currentCurrency()['code'];
			$chargeAmount = Helper::amountGross($planPrice);

			$result = \Illuminate\Support\Facades\DB::transaction(function () use ($plan, $planPrice, $currencyCode, $chargeAmount) {
				$lockedUser = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();

				if ($lockedUser->funds < $chargeAmount) {
					return [
						'success' => false,
						'errors' => ['error' => __('misc.not_enough_funds')]
					];
				}

				// Check Subscription
				$currentSub = $lockedUser->getSubscription();
				if ($currentSub && $currentSub->stripe_price == $plan->plan_id && $currentSub->interval == $this->request->interval && $currentSub->cancelled == 'no') {
					return [
						'success' => false,
						'errors' => ['error' => trans('misc.subscription_exists')],
					];
				}

				if ($currentSub && strtolower($currentSub->payment_gateway) == 'wallet') {
					$currentSub->update(['cancelled' => 'yes', 'rebill_wallet' => 'off']);
				}

				// Insert DB
				$subscription = new Subscriptions();
				$subscription->user_id = $lockedUser->id;
				$subscription->stripe_price = $plan->plan_id;
				$subscription->ends_at = Helper::planInterval($this->request->interval);
				$subscription->rebill_wallet = 'on';
				$subscription->interval = $this->request->interval;
				$subscription->taxes = $lockedUser->taxesPayable();
				$subscription->payment_gateway = 'Wallet';
				$subscription->payment_method = 'wallet';
				$subscription->amount = $planPrice;
				$subscription->currency = $currencyCode;
				$subscription->country_code = Helper::resolveUserCountry();
				$subscription->last_refilled_at = now();
				$subscription->save();

				// Add downloads to user & subtract funds atomically
				$lockedUser->downloads = $plan->downloads_per_month;
				$lockedUser->funds = round((float) $lockedUser->funds - (float) $chargeAmount, 2);
				$lockedUser->save();

				// Create Invoice
				$this->invoiceSubscription($subscription->user_id, $subscription->id, $planPrice, $lockedUser->taxesPayable(), true, $currencyCode, 'Wallet', 'wallet_' . $subscription->id);

				return [
					'success' => true,
					'subscription_id' => $subscription->id,
					'stripe_price' => $subscription->stripe_price,
				];
			});

			if (!$result['success']) {
				return response()->json($result);
			}

      \App\Services\AnalyticsService::logEvent('payment_success', request()->fullUrl(), null, [
        'subscription_id' => $result['subscription_id'],
        'plan_id' => $result['stripe_price'],
        'payment_gateway' => 'wallet',
        'amount' => (float)$planPrice,
        'currency' => $currencyCode,
        'interval' => $this->request->interval,
      ]);

      return response()->json([
        "success" => true,
        'url' => route('success.subscription')
      ]);

		}// End Method wallet

		public function success(Request $request)
		{
			$message = __('misc.subscription_success');
			sleep(2);

			if ($request->alert) {
				return redirect('account/subscription')->withSuccessWithAlert($message);
			}

			return redirect('account/subscription')->withSuccess($message);
		}

		public function cancel(Request $request)
		{
			$checkSubscription = auth()->user()->mySubscription()->whereId($request->id)->firstOrFail();
			$gateway = strtolower($checkSubscription->payment_gateway);

			if ($gateway == 'stripe' && $checkSubscription->stripe_id && \Illuminate\Support\Str::startsWith($checkSubscription->stripe_id, 'sub_')) {
				$payment = PaymentGateways::whereName('Stripe')->whereEnabled(1)->first();

				if ($payment && $payment->key_secret) {
					try {
						$stripe = new \Stripe\StripeClient($payment->key_secret);
						$response = $stripe->subscriptions->cancel($checkSubscription->stripe_id);
						$checkSubscription->ends_at = date('Y-m-d H:i:s', $response->current_period_end);
					} catch (\Exception $e) {
						\Log::error('Stripe cancellation error: ' . $e->getMessage());
					}
				}
			} elseif ($gateway == 'paypal' && $checkSubscription->paypal_id) {
				try {
					if (class_exists(\Srmklive\PayPal\Services\PayPal::class)) {
						$provider = new \Srmklive\PayPal\Services\PayPal(config('paypal'));
						$provider->getAccessToken();
						$provider->cancelSubscription($checkSubscription->paypal_id, 'Customer requested cancellation');
					}
				} catch (\Exception $e) {
					\Log::error('PayPal cancel error: ' . $e->getMessage());
				}
			}

			$checkSubscription->cancelled = 'yes';
			$checkSubscription->cancelled_at = now();
			$checkSubscription->rebill_wallet = 'off';
			$checkSubscription->save();

			return redirect('account/subscription')->withSuccessCancel(__('misc.subscription_canceled_success'));
		}

}
