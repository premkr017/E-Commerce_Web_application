<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RazorpayController extends Controller
{
    <?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorpayController extends Controller
{
    public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $amount = $request->amount; // amount paise me aayega
        if($amount < 100){
            return response()->json(['error'=>'Minimum amount 1 INR'], 400);
        }

        try {
            $order = $api->order->create([
                'amount' => $amount,
                'currency' => 'INR',
                'receipt' => 'receipt_'.time(),
                'payment_capture' => 1
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency']
            ]);

        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            // yaha DB me order ko 'paid' mark kar sakte ho
            // Order::where('razorpay_order_id', $request->razorpay_order_id)->update(['status'=>'paid']);

            return response()->json(['success'=>true, 'message'=>'Payment Verified']);

        } catch(SignatureVerificationError $e){
            return response()->json(['success'=>false, 'error'=>'Invalid Signature'], 400);
        } catch(\Exception $e){
            return response()->json(['success'=>false, 'error'=>$e->getMessage()], 400);
        }
    }
}
}
