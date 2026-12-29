<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\AdminSettings;
use App\Models\Images;
use App\Models\Deposits;
use App\Models\User;
use App\Models\Plans;
use App\Helper;
use Mail;
use Carbon\Carbon;
use App\Models\PaymentGateways;

class StripeController extends Controller
{
  use Traits\FunctionsTrait;

  public function __construct( AdminSettings $settings, Request $request) {
    $this->settings = $settings::first();
    $this->request = $request;
  }

  // Add Funds to wallet
  public function show()
  {
    if (! $this->request->expectsJson()) {
        abort(404);
    }

    // Get Payment Gateway
    $payment = PaymentGateways::whereId($this->request->payment_gateway)->whereName('Stripe')->firstOrFail();

    //<---- Validation
		$validator = Validator::make($this->request->all(), [
      'amount' => 'required|integer|min:'.$this->settings->min_deposits_amount.'|max:'.$this->settings->max_deposits_amount,
      'payment_gateway' => 'required'
    ]);

			if ($validator->fails()) {
			        return response()->json([
					        'success' => false,
					        'errors' => $validator->getMessageBag()->toArray(),
					    ]);
			    }

    $email = auth()->user()->email;

  	$feeStripe   = $payment->fee;
  	$centsStripe =  $payment->fee_cents;

    $taxes = $this->settings->tax_on_wallet ? ($this->request->amount * auth()->user()->isTaxable()->sum('percentage') / 100) : 0;

    if (in_array(config('settings.currency_code'), config('currencies.zero_decimal'))) {
      $amountFixed = round($this->request->amount + ($this->request->amount * $feeStripe / 100) + $centsStripe + $taxes);
    } else {
      $amountFixed = number_format($this->request->amount + ($this->request->amount * $feeStripe / 100) + $centsStripe + $taxes, 2, '.', '');
    }

  	$amountGross = ($this->request->amount);
  	$amount   = in_array(config('settings.currency_code'), config('currencies.zero_decimal')) ? $amountFixed : ($amountFixed*100);
  	$currency_code = $this->settings->currency_code;
  	$description = trans('misc.add_funds_desc');
  	$nameSite = $this->settings->title;

    $stripe = new \Stripe\StripeClient($payment->key_secret);

    $checkout = $stripe->checkout->sessions->create([
      'line_items' => [[
        'price_data' => [
          'currency' => $currency_code,
          'product_data' => [
            'name' => $description,
          ],
          'unit_amount' => $amount,
        ],
        'quantity' => 1,
      ]],
      'mode' => 'payment',

          'metadata' => [
            'userId' => auth()->id(),
            'amount' => $this->request->amount,
            'taxes' => $this->settings->tax_on_wallet ? auth()->user()->taxesPayable() : null,
            'mode' => 'deposit'
          ],

      'payment_method_types' => ['card'],
      'customer_email' => auth()->user()->email,

      'success_url' => url('user/dashboard/add/funds'),
      'cancel_url' => url('user/dashboard/add/funds'),
    ]);

    return response()->json([
      'success' => true,
      'url' => $checkout->url,
    ]);
  }// End Add funds

  // Process Purchase
  public function buy()
  {
    if (! $this->request->expectsJson()) {
      abort(404);
    }

    // Get Payment Gateway
    $payment = PaymentGateways::whereId($this->request->payment_gateway)->whereName('Stripe')->firstOrFail();

    // Get Image
    $image = Images::where('token_id', $this->request->token)->firstOrFail();

    //<---- Validation
		$validator = Validator::make($this->request->all(), [
      'payment_gateway' => 'required'
    ]);

		if ($validator->fails()) {
		        return response()->json([
				        'success' => false,
				        'errors' => $validator->getMessageBag()->toArray(),
				    ]);
		    }

    $priceItem = $this->settings->default_price_photos ?: $image->price;

    $itemPrice = $this->priceItem($this->request->license, $priceItem, $this->request->type);

  	$amount = in_array(config('settings.currency_code'), config('currencies.zero_decimal')) ? Helper::amountGross($itemPrice) : (Helper::amountGross($itemPrice)*100);
  	$currency_code = $this->settings->currency_code;
  	$description = trans('misc.stock_photo_purchase');

    $stripe = new \Stripe\StripeClient($payment->key_secret);

    $checkout = $stripe->checkout->sessions->create([
      'line_items' => [[
        'price_data' => [
          'currency' => $currency_code,
          'product_data' => [
            'name' => $description,
          ],
          'unit_amount' => $amount,
        ],
        'quantity' => 1,
      ]],
      'mode' => 'payment',

          'metadata' => [
            'userId' => auth()->id(),
            'token' => $this->request->token,
            'license' => $this->request->license,
            'type' => $this->request->type,
            'taxes' => auth()->user()->taxesPayable(),
            'mode' => 'sale'
          ],

      'payment_method_types' => ['card'],
      'customer_email' => auth()->user()->email,

      'success_url' => url('user/dashboard/purchases'),
      'cancel_url' => $this->request->urlCancel ?? url('/'),
    ]);

    return response()->json([
      'success' => true,
      'url' => $checkout->url,
    ]);

  }// End method buy

  public function subscription()
  {
    $plan = Plans::wherePlanId($this->request->plan)->whereStatus('1')->firstOrFail();

    // Check Subscription
    $currentSub = auth()->user()->getSubscription();
    if ($currentSub && $currentSub->stripe_price == $plan->plan_id && $currentSub->interval == $this->request->interval && $currentSub->cancelled == 'no') {
      return response()->json([
          'success' => false,
          'errors' => ['error' => trans('misc.subscription_exists')],
      ]);
    }

    $payment = PaymentGateways::whereName('Stripe')->whereEnabled(1)->firstOrFail();
    $stripe = new \Stripe\StripeClient($payment->key_secret);
    $interval = $this->request->interval == 'year' ? 'year' : 'month';
    $planPrice = $interval == 'month' ? $plan->price : $plan->price_year;
    $stripePlanId = $plan->plan_id . '_' . $interval;

    // Verify Plan Exists
    try {
      $planCurrent = $stripe->plans->retrieve($stripePlanId, []);
      $pricePlanOnStripe = in_array(config('settings.currency_code'), config('currencies.zero_decimal'))
        ? $planCurrent->amount
        : ($planCurrent->amount / 100);

      // If price on Stripe differs from current plan price, version the plan ID to avoid breaking existing subscribers
      if ($pricePlanOnStripe != $planPrice) {
        $stripePlanId = $plan->plan_id . '_' . $interval . '_' . (int)$planPrice;
        try {
          $stripe->plans->retrieve($stripePlanId, []);
        } catch (\Exception $e) {
          $this->createPlan($payment->key_secret, $plan, $interval, $stripePlanId, $planPrice);
        }
      }

    } catch (\Exception $exception) {
      // Create New Plan
      $this->createPlan($payment->key_secret, $plan, $interval, $stripePlanId, $planPrice);
    }

      try {
        // Create New subscription
        $metadata = [
          'interval' => $this->request->interval,
          'taxes' => auth()->user()->taxesPayable()
        ];

        $checkout = auth()->user()->newSubscription('main', $stripePlanId)
        ->withMetadata($metadata)
          ->checkout([
            'success_url' => route('success.subscription', ['alert' => 'payment']),
            'cancel_url' => url('pricing'),
        ]);

        if ($this->request->expectsJson()) {
          return response()->json([
            'success' => true,
            'url' => $checkout->url,
          ]);
        }

        return redirect()->away($checkout->url);

      } catch (\Exception $exception) {

        \Log::debug($exception);

        if ($this->request->expectsJson()) {
          return response()->json([
            'success' => false,
            'errors' => ['error' => $exception->getMessage()]
          ]);
        }

        return redirect('pricing')->withError($exception->getMessage());
    }
  }

  private function createPlan($keySecret, $plan, $interval, $planId = null, $price = null)
  {
    $stripe = new \Stripe\StripeClient($keySecret);

    $planId = $planId ?: ($plan->plan_id . '_' . $interval);
    if ($price === null) {
      $price = $interval == 'year' ? $plan->price_year : $plan->price;
    }

    $interval_count = 1;

    // If it does not exist we create the plan
    $stripe->plans->create([
        'currency' => $this->settings->currency_code,
        'interval' => $interval,
        'interval_count' => $interval_count,
        "product" => [
            "name" => trans('misc.subscription_plan', ['name' => $plan->name]) . ' (' . ucfirst($interval) . ')',
        ],
        'nickname' => $plan->name . ' - ' . ucfirst($interval),
        'id' => $planId,
        'amount' => in_array(config('settings.currency_code'), config('currencies.zero_decimal')) ? $price : ($price * 100),
    ]);
  }

}
