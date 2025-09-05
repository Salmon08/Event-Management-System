<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Razorpay\Api\Api;
use Illuminate\Routing\Controller;
// use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    public function getPayuHash(Request $request)
{
    $MERCHANT_KEY = env('PAYU_KEY');
    $SALT = env('PAYU_SALT');

    $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    $amount = $request->amount;
    $productinfo = $request->productinfo;
    $firstname = $request->firstname;
    $email = $request->email;

    $hashString = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|||||||||||' . $SALT;
    $hash = strtolower(hash('sha512', $hashString));

    return response()->json([
        'key' => $MERCHANT_KEY,
        'txnid' => $txnid,
        'amount' => $amount,
        'productinfo' => $productinfo,
        'firstname' => $firstname,
        'email' => $email,
        'phone' => $request->phone,
        'hash' => $hash,
        'surl' => route('payu.success', $request->event_id),
        'furl' => route('payu.failure'),
    ]);
}

public function initiatePayment()
{
    $key = env('PAYU_KEY');
    $salt = env('PAYU_SALT');

    $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    $amount = 100; // test amount
    $productinfo = 'Event Registration';
    $firstname = 'TestUser';
    $email = 'test@example.com';
    $phone = '9999999999';

    $hashString = $key . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|||||||||||' . $salt;
    $hash = strtolower(hash('sha512', $hashString));

    $payuBaseUrl = env('PAYU_BASE_URL'); // https://test.payu.in/_payment

    // Render a form that auto-submits to PayU
    return response()->view('payu_redirect', [
        'url' => $payuBaseUrl,
        'key' => $key,
        'txnid' => $txnid,
        'amount' => $amount,
        'firstname' => $firstname,
        'email' => $email,
        'phone' => $phone,
        'productinfo' => $productinfo,
        'surl' => url('/payment-success'),
        'furl' => url('/payment-failure'),
        'hash' => $hash,
    ]);
}



}
