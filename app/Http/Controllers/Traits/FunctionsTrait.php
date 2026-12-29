<?php

namespace App\Http\Controllers\Traits;

use App\Models\User;
use App\Models\Deposits;
use App\Models\Invoices;
use App\Models\TaxRates;
use App\Models\Downloads;
use App\Models\Purchases;
use App\Models\Referrals;
use App\Models\AdminSettings;
use App\Models\Notifications;
use App\Models\TwoFactorCodes;
use App\Notifications\NewSale;
use App\Models\PaymentGateways;
use App\Models\ReferralTransactions;
use App\Notifications\SendTwoFactorCode;
use App\Services\TaxService;
use App\Helper;

trait FunctionsTrait
{
	// Admin and user earnings calculation
	protected function earningsAdminUser($authorExclusive, $amount, $paymentFee, $paymentFeeCents)
	{
		$settings = AdminSettings::first();

		$feeCommission = $authorExclusive == 'yes' ? $settings->fee_commission : $settings->fee_commission_non_exclusive;

		if (isset($paymentFee)) {
			$processorFees = $amount - ($amount * $paymentFee / 100) - $paymentFeeCents;

			// Earnings Net User
			$earningNetUser = $processorFees - ($processorFees * $feeCommission / 100);
			// Earnings Net Admin
			$earningNetAdmin = $processorFees - $earningNetUser;
		} else {
			// Earnings Net User
			$earningNetUser = $amount - ($amount * $feeCommission / 100);

			// Earnings Net Admin
			$earningNetAdmin = ($amount - $earningNetUser);
		}

		if (isset($paymentFee)) {
			$paymentFees =  $paymentFeeCents == 0.00 ? $paymentFee . '% + ' : $paymentFee . '%' . ' + ' . $paymentFeeCents . ' + ';
		} else {
			$paymentFees = null;
		}

		// Percentage applied
		$percentageApplied = $paymentFees . $feeCommission . '%';


		if (in_array(config('settings.currency_code'), config('currencies.zero_decimal'))) {
			$userEarning = floor($earningNetUser);
			$adminEarning = floor($earningNetAdmin);
		} else {
			$userEarning = number_format($earningNetUser, 2, '.', '');
			$adminEarning = number_format($earningNetAdmin, 2, '.', '');
		}

		return [
			'user' => $userEarning,
			'admin' => $adminEarning,
			'percentageApplied' => $percentageApplied
		];
	}

	// Insert Purchase
	protected function purchase(
		$txnId,
		$image,
		$userId,
		$priceItem,
		$userEarning,
		$adminEarning,
		$type,
		$license,
		$percentageApplied,
		$paymentGateway,
		$taxes,
		$directPayment = false,
		$approved = '1'
	) {
		// Referred
		$earningAdminReferred = $approved == '1' ? $this->referred($userId, $adminEarning, 'photo') : null;

		// Insert Purchase
		$purchase                      = new Purchases();
		$purchase->txn_id              = $txnId;
		$purchase->images_id           = $image->id;
		$purchase->user_id             = $userId;
		$purchase->price               = $priceItem;
		$purchase->earning_net_seller  = $userEarning;
		$purchase->earning_net_admin   = $earningAdminReferred ?: $adminEarning;
		$purchase->payment_gateway     = $paymentGateway;
		$purchase->type                = $type;
		$purchase->license             = $license;
		$purchase->order_id	           = substr(strtolower(md5(microtime() . mt_rand(1000, 9999))), 0, 15);
		$purchase->purchase_code       = implode('-', str_split(substr(strtolower(md5(time() . mt_rand(1000, 9999))), 0, 27), 5));
		$purchase->percentage_applied  = $percentageApplied;
		$purchase->referred_commission = $earningAdminReferred ? true : false;
		$purchase->taxes               = $taxes;
		$purchase->approved            = $approved;
		$purchase->direct_payment      = $directPayment;
		$purchase->save();

		// Create invoice
		$this->invoice($userId, $purchase->id, $priceItem, $percentageApplied, $taxes, $approved);

		if ($approved == '1') {
			// Add Balance And Notify to User
			$amountUserEarning = $directPayment ? 0 : $userEarning;

			$this->AddBalanceAndNotify($image, $userId, $amountUserEarning);

			// Insert Download
			$this->downloads($image->id, $userId);

			// Send Email to seller
			try {
				$purchase->images()->author()->notify(new NewSale($purchase));
			} catch (\Exception $e) {
			}
		}

		return $purchase;
	}

	protected function invoice($userId, $purchaseId, $amount, $percentageApplied, $taxes, $approved, $currency = null)
	{
		$user = User::find($userId);
		$currencyCode = $currency ?: (Helper::isIndia() ? 'INR' : 'USD');
		$gst = TaxService::calculateGst((float)$amount, $user, $currencyCode, true);

		$invoice = new Invoices();
		$invoice->user_id = $userId;
		$invoice->purchases_id = $purchaseId;
		$invoice->amount = $amount;
		$invoice->status = $approved ? 'paid' : 'pending';
		$invoice->percentage_applied = $percentageApplied;
		$invoice->taxes = $taxes;
		$invoice->currency = $currencyCode;
		$invoice->taxable_amount = $gst['taxable_amount'];
		$invoice->gst_rate = $gst['gst_rate'];
		$invoice->cgst_rate = $gst['cgst_rate'];
		$invoice->cgst_amount = $gst['cgst_amount'];
		$invoice->sgst_rate = $gst['sgst_rate'];
		$invoice->sgst_amount = $gst['sgst_amount'];
		$invoice->igst_rate = $gst['igst_rate'];
		$invoice->igst_amount = $gst['igst_amount'];
		$invoice->total_tax_amount = $gst['total_tax_amount'];
		$invoice->total_amount = $gst['total_amount'];
		$invoice->tax_type = $gst['tax_type'];
		$invoice->tax_details = $gst['tax_details'];
		$invoice->save();
	}

	protected function downloads($imageId, $userId)
	{
		$download            = new Downloads();
		$download->images_id = $imageId;
		$download->user_id   = $userId;
		$download->ip        = request()->ip();
		$download->type      = 'sale';
		$download->save();
	}

	protected function referred($userId, $adminEarning, $type)
	{
		$settings = AdminSettings::first();

		// Check Referred
		if ($settings->referral_system == 'on') {
			// Check for referred
			$referred = Referrals::whereUserId($userId)->first();

			if ($referred) {
				// Check if the user who referred exists
				$referredBy = User::find($referred->referred_by);

				if ($referredBy) {

					// Check numbers of transactions
					$transactions = ReferralTransactions::whereUserId($userId)->count();

					if (
						$settings->referral_transaction_limit == 'unlimited'
						|| $transactions < $settings->referral_transaction_limit
					) {

						$adminEarningFinal = $adminEarning - ($adminEarning * $settings->percentage_referred / 100);

						$earningNetUser = ($adminEarning - $adminEarningFinal);
						$adminEarning   = ($adminEarning - $earningNetUser);

						if (in_array(config('settings.currency_code'), config('currencies.zero_decimal'))) {
							$earningNetUser = floor($earningNetUser);
							$adminEarning   = floor($adminEarning);
						} else {
							$earningNetUser = round($earningNetUser, 2, PHP_ROUND_HALF_DOWN);
							$adminEarning   = round($adminEarning, 2, PHP_ROUND_HALF_DOWN);
						}

						if ($earningNetUser != 0) {
							// Insert User Earning
							$newTransaction = new ReferralTransactions();
							$newTransaction->referrals_id = $referred->id;
							$newTransaction->user_id = $referred->user_id;
							$newTransaction->referred_by = $referred->referred_by;
							$newTransaction->earnings = $earningNetUser;
							$newTransaction->type = $type;
							$newTransaction->save();

							// Add Earnings to User
							$referred->referredBy()->increment('balance', $earningNetUser);

							// Notify to user - destination, author, type, target
							Notifications::send($referred->referred_by, $referred->referred_by, 6, $referred->referred_by);

							return $adminEarning;
						}
					}
				} //=== $referredBy
			} // $referred
		} // referral_system On

		return false;
	}

	// Insert Deposit (Add funds user wallet)
	protected function deposit($userId, $txnId, $amount, $paymentGateway, $taxes, $status = 'active')
	{
		$payment = PaymentGateways::whereName($paymentGateway)->firstOrFail();
		$paymentFee = $payment->fee;
		$paymentFeeCents = $payment->fee_cents;

		// Percentage applied
		$percentageApplied =  $paymentFeeCents == 0.00 ? $paymentFee . '%' : $paymentFee . '%' . ' + ' . $paymentFeeCents;

		// Percentage applied amount
		$transactionFeeAmount = number_format($amount + ($amount * $paymentFee / 100) + $paymentFeeCents, 2, '.', '');
		$transactionFee = ($transactionFeeAmount - $amount);

		$sql = new Deposits();
		$sql->user_id = $userId;
		$sql->txn_id = $txnId;
		$sql->amount = $amount;
		$sql->payment_gateway = $paymentGateway;
		$sql->status = $status;
		$sql->save();

		$this->invoiceDeposits($userId, $sql->id, $amount, $percentageApplied, $transactionFee, $taxes, $status);

		return $sql;
	}

	protected function invoiceDeposits($userId, $depositId, $amount, $percentageApplied, $transactionFee, $taxes, $status, $currency = null, $paymentGateway = null, $gatewayTxnId = null)
	{
		$user = User::find($userId);
		$deposit = $depositId ? Deposits::find($depositId) : null;
		$paymentGateway = $paymentGateway ?: ($deposit->payment_gateway ?? null);
		$gatewayTxnId = $gatewayTxnId ?: ($deposit->txn_id ?? null);
		$currencyCode = $currency ?: (Helper::isIndia() ? 'INR' : 'USD');
		$gst = TaxService::calculateGst((float)$amount, $user, $currencyCode, true);

		$taxDetails = $gst['tax_details'];
		if ($paymentGateway) {
			$taxDetails['payment_gateway'] = $paymentGateway;
		}
		if ($gatewayTxnId) {
			$taxDetails['gateway_txn_id'] = $gatewayTxnId;
		}

		$invoice = new Invoices();
		$invoice->user_id = $userId;
		$invoice->deposits_id = $depositId;
		$invoice->amount = $amount;
		$invoice->status = $status == 'active' ? 'paid' : 'pending';
		$invoice->percentage_applied = $percentageApplied;
		$invoice->transaction_fee = $transactionFee;
		$invoice->taxes = $taxes;
		$invoice->currency = $currencyCode;
		$invoice->taxable_amount = $gst['taxable_amount'];
		$invoice->gst_rate = $gst['gst_rate'];
		$invoice->cgst_rate = $gst['cgst_rate'];
		$invoice->cgst_amount = $gst['cgst_amount'];
		$invoice->sgst_rate = $gst['sgst_rate'];
		$invoice->sgst_amount = $gst['sgst_amount'];
		$invoice->igst_rate = $gst['igst_rate'];
		$invoice->igst_amount = $gst['igst_amount'];
		$invoice->total_tax_amount = $gst['total_tax_amount'];
		$invoice->total_amount = round($gst['total_amount'] + (float)$transactionFee, 2);
		$invoice->tax_type = $gst['tax_type'];
		$invoice->tax_details = $taxDetails;
		if (\Illuminate\Support\Facades\Schema::hasColumn('invoices', 'payment_gateway')) {
			$invoice->payment_gateway = $paymentGateway;
			$invoice->gateway_txn_id = $gatewayTxnId;
		}
		$invoice->save();
	}

	protected function invoiceSubscription($userId, $subscriptionId, $amount, $taxes, $approved, $currency = null, $paymentGateway = null, $gatewayTxnId = null)
	{
		$user = User::find($userId);
		$subscription = $subscriptionId ? \App\Models\Subscriptions::find($subscriptionId) : null;
		$paymentGateway = $paymentGateway ?: ($subscription->payment_gateway ?? null);
		$gatewayTxnId = $gatewayTxnId ?: ($subscription ? ($subscription->last_payment ?: $subscription->stripe_id) : null);
		$currencyCode = $currency ?: (Helper::isIndia() ? 'INR' : 'USD');
		$gst = TaxService::calculateGst((float)$amount, $user, $currencyCode, true);

		$taxDetails = $gst['tax_details'];
		if ($paymentGateway) {
			$taxDetails['payment_gateway'] = $paymentGateway;
		}
		if ($gatewayTxnId) {
			$taxDetails['gateway_txn_id'] = $gatewayTxnId;
		}

		$invoice = new Invoices();
		$invoice->user_id = $userId;
		$invoice->subscriptions_id = $subscriptionId;
		$invoice->amount = $amount;
		$invoice->status = $approved ? 'paid' : 'pending';
		$invoice->taxes = $taxes;
		$invoice->currency = $currencyCode;
		$invoice->taxable_amount = $gst['taxable_amount'];
		$invoice->gst_rate = $gst['gst_rate'];
		$invoice->cgst_rate = $gst['cgst_rate'];
		$invoice->cgst_amount = $gst['cgst_amount'];
		$invoice->sgst_rate = $gst['sgst_rate'];
		$invoice->sgst_amount = $gst['sgst_amount'];
		$invoice->igst_rate = $gst['igst_rate'];
		$invoice->igst_amount = $gst['igst_amount'];
		$invoice->total_tax_amount = $gst['total_tax_amount'];
		$invoice->total_amount = $gst['total_amount'];
		$invoice->tax_type = $gst['tax_type'];
		$invoice->tax_details = $taxDetails;
		if (\Illuminate\Support\Facades\Schema::hasColumn('invoices', 'payment_gateway')) {
			$invoice->payment_gateway = $paymentGateway;
			$invoice->gateway_txn_id = $gatewayTxnId;
		}
		$invoice->save();
	}

	protected function AddBalanceAndNotify($data, $userId, $userEarning)
	{
		// Add user balance
		if ($userEarning > 0 && $data->user) {
			$data->user->increment('balance', $userEarning);
		}

		// Send Notification - destination, author, type, target
		$authorId = $data->user_id ?? ($data->user ? $data->user->id : null);
		if ($authorId) {
			Notifications::send($authorId, $userId, 5, $data->id);
		}
	}

	protected function generateTwofaCode($user)
	{
		$code = random_int(100000, 999999);

		// Delete old session user id
		session()->forget('user:id');

		// Create session user
		session()->put('user:id', $user->id);

		TwoFactorCodes::updateOrCreate(
			['user_id' => $user->id],
			[
				'code' => $code,
				'expires_at' => now()->addMinutes(10),
				'attempts' => 0
			]
		);

		try {
			$data = ['code' => $code];

			$user->notify(new SendTwoFactorCode($data));
		} catch (Exception $e) {
			\Log::info("Error: " . $e->getMessage());
		}
	}

	protected function createTaxStripe($id, $name, $country, $stateCode, $percentage)
	{
		$payment = PaymentGateways::whereName('Stripe')
			->whereEnabled('1')
			->where('key_secret', '<>', '')
			->first();

		if ($payment) {
			try {
				$stripe = new \Stripe\StripeClient($payment->key_secret);

				if ($stateCode) {
					$tax = $stripe->taxRates->create([
						'display_name' => $name,
						'description' => $name . ' - ' . $country->country_name,
						'country' => $country->country_code,
						'jurisdiction' => $country->country_code,
						'state' => $stateCode,
						'percentage' => $percentage,
						'inclusive' => false,
					]);
				} else {
					$tax = $stripe->taxRates->create([
						'display_name' => $name,
						'description' => $name . ' - ' . $country->country_name,
						'country' => $country->country_code,
						'jurisdiction' => $country->country_code,
						'percentage' => $percentage,
						'inclusive' => false,
					]);
				}

				// Insert ID to tax_rates table
				TaxRates::whereId($id)->update([
					'stripe_id' => $tax->id
				]);
			} catch (\Exception $e) {
				\Log::debug($e->getMessage());
			}
		}
	}

	protected function updateTaxStripe($stripe_id, $name, $status)
	{
		$payment = PaymentGateways::whereName('Stripe')
			->whereEnabled('1')
			->where('key_secret', '<>', '')
			->first();

		if ($payment) {
			try {
				$stripe = new \Stripe\StripeClient($payment->key_secret);

				$stripe->taxRates->update(
					$stripe_id,
					[
						'active' => $status ? 'true' : 'false',
						'display_name' => $name
					]
				);
			} catch (\Exception $e) {
				\Log::debug($e->getMessage());
			}
		}
	}

	protected function priceItem($license, $price, $type)
	{
		if ($license == 'extended') {
			$price = ($price * config('settings.extended_license_price'));
		}

		switch ($type) {
			case 'small':
				$priceItem = $price;
				break;
			case 'medium':
				$priceItem = ($price * 2);
				break;
			case 'large':
				$priceItem = ($price * 3);
				break;
			case 'vector':
				$priceItem = ($price * 4);
				break;
		}

		return $priceItem;
	}
}
