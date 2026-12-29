<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\User;
use App\Models\Plans;
use App\Models\Subscriptions;
use App\Models\PaymentGateways;
use App\Models\AdminSettings;
use App\Helper;
use Illuminate\Http\Request;

class RazorpayController extends Controller
{
    use Traits\FunctionsTrait;

    public function showSubscription(Request $request)
    {
        $request->validate([
            'plan' => 'required|string',
            'interval' => 'required|in:month,year',
        ]);

        $payment = PaymentGateways::whereName('Razorpay')->firstOrFail();
        $plan = Plans::wherePlanId($request->plan)->whereStatus('1')->firstOrFail();

        $isIndia = Helper::isIndia();
        $currency = $isIndia ? 'INR' : 'USD';
        if ($isIndia) {
            $amount = $request->interval == 'month' ? ($plan->price_inr ?: 284.00) : ($plan->price_year_inr ?: 2550.00);
        } else {
            $amount = $request->interval == 'month' ? ($plan->price ?: 3.00) : ($plan->price_year ?: 27.00);
        }
        $totalAmount = (int) round($amount * 100); // in paise for INR, cents for USD

        try {
            $api = new Api($payment->key, $payment->key_secret);

            $orderData = [
                'receipt'         => 'sub_' . auth()->id() . '_' . time(),
                'amount'          => $totalAmount,
                'currency'        => $currency,
                'payment_capture' => 1,
                'notes'           => [
                    'user_id'         => (string) auth()->id(),
                    'plan_id'         => (string) $plan->plan_id,
                    'interval'        => (string) $request->interval,
                    'expected_amount' => (string) $totalAmount,
                    'currency'        => (string) $currency,
                ],
            ];

            $razorpayOrder = $api->order->create($orderData);
        } catch (\Exception $e) {
            \Log::error('Razorpay Order Error: ' . $e->getMessage());
            return redirect('pricing')->withError('Unable to initiate Razorpay payment. Please try again or contact support.');
        }

        return view('plans.razorpay-checkout', [
            'order' => $razorpayOrder,
            'plan' => $plan,
            'payment' => $payment,
            'interval' => $request->interval
        ]);
    }

    public function processSubscription(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'plan_id' => 'required|string',
            'interval' => 'required|in:month,year',
        ]);

        // Idempotency / replay guard
        if (Subscriptions::where('last_payment', $request->razorpay_payment_id)->exists()) {
            return redirect('account/subscription')->withSuccess(__('misc.subscription_success'));
        }

        $payment = PaymentGateways::whereName('Razorpay')->firstOrFail();
        $api = new Api($payment->key, $payment->key_secret);

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);
        } catch (\Exception $e) {
            \Log::warning('Razorpay signature verification failed', ['user_id' => auth()->id(), 'order_id' => $request->razorpay_order_id]);
            return redirect('account/subscription')->withError('Razorpay payment signature verification failed.');
        }

        // Fetch order & payment from Razorpay to verify ownership, status, amount, and currency
        try {
            $razorpayOrder = $api->order->fetch($request->razorpay_order_id);
            $razorpayPayment = $api->payment->fetch($request->razorpay_payment_id);
        } catch (\Exception $e) {
            \Log::error('Razorpay fetch failed: ' . $e->getMessage());
            return redirect('account/subscription')->withError('Unable to verify Razorpay payment details.');
        }

        $orderNotes = $razorpayOrder && isset($razorpayOrder->notes) ? (array) $razorpayOrder->notes : [];
        if (!empty($orderNotes['user_id']) && (int) $orderNotes['user_id'] !== (int) auth()->id()) {
            \Log::warning('Razorpay order user mismatch', ['expected' => $orderNotes['user_id'], 'actual' => auth()->id()]);
            return redirect('account/subscription')->withError('Payment order does not belong to your account.');
        }

        $verifiedPlanId = $orderNotes['plan_id'] ?? $request->plan_id;
        $verifiedInterval = in_array($orderNotes['interval'] ?? '', ['month', 'year'], true)
            ? $orderNotes['interval']
            : $request->interval;

        $plan = Plans::wherePlanId($verifiedPlanId)->firstOrFail();

        if (!$razorpayPayment || ($razorpayPayment->order_id ?? null) !== $request->razorpay_order_id) {
            return redirect('account/subscription')->withError('Razorpay payment/order mismatch.');
        }

        if (!in_array(strtolower((string) ($razorpayPayment->status ?? '')), ['captured', 'authorized'], true)) {
            return redirect('account/subscription')->withError('Razorpay payment was not captured.');
        }

        $paymentMethod = isset($razorpayPayment->method) ? strtolower($razorpayPayment->method) : 'card';
        $currency = isset($razorpayPayment->currency) ? strtoupper($razorpayPayment->currency) : (Helper::isIndia() ? 'INR' : 'USD');

        if ($currency === 'INR') {
            $planPrice = $verifiedInterval == 'month' ? ($plan->price_inr ?: 284.00) : ($plan->price_year_inr ?: 2550.00);
            $countryCode = 'IN';
        } else {
            $planPrice = $verifiedInterval == 'month' ? ($plan->price ?: 3.00) : ($plan->price_year ?: 27.00);
            $countryCode = auth()->user()->country() ? auth()->user()->country()->country_code : 'US';
        }

        $expectedPaise = (int) round($planPrice * 100);
        if ((int) ($razorpayPayment->amount ?? 0) < $expectedPaise) {
            \Log::warning('Razorpay amount mismatch', [
                'expected' => $expectedPaise,
                'paid' => $razorpayPayment->amount ?? 0,
                'user_id' => auth()->id(),
            ]);
            return redirect('account/subscription')->withError('Payment amount verification failed.');
        }

        $subscription = new Subscriptions();
        $subscription->user_id = auth()->id();
        $subscription->stripe_price = $plan->plan_id;
        $subscription->stripe_id = $request->razorpay_payment_id;
        $subscription->stripe_status = 'active';
        $subscription->last_payment = $request->razorpay_payment_id;
        $subscription->payment_gateway = 'Razorpay';
        $subscription->payment_method = $paymentMethod;
        $subscription->gateway_order_id = $request->razorpay_order_id;
        $subscription->amount = $planPrice;
        $subscription->currency = $currency;
        $subscription->country_code = $countryCode;
        $subscription->ends_at = Helper::planInterval($verifiedInterval);
        $subscription->interval = $verifiedInterval;
        $subscription->last_refilled_at = now();
        $subscription->save();

        // Create Invoice
        $this->invoiceSubscription($subscription->user_id, $subscription->id, $planPrice, auth()->user()->taxesPayable(), true, $currency);

        auth()->user()->update([
            'downloads' => $plan->downloads_per_month
        ]);

        \App\Services\AnalyticsService::logEvent('payment_success', request()->fullUrl(), null, [
            'subscription_id' => $subscription->id,
            'plan_id' => $subscription->stripe_price,
            'payment_gateway' => 'Razorpay',
            'amount' => (float)$planPrice,
            'currency' => $currency,
            'interval' => $verifiedInterval,
        ]);

        return redirect('account/subscription')->withSuccess(__('misc.subscription_success'));
    }
}
