<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect('/')->with('error', 'Cart is empty');
        }

        $addresses = Auth::user()->addresses;
        $subtotal = array_sum(array_map(fn($i) => $i['offer_price'] * $i['qty'], $cart));
        $shipping = $subtotal > 499 ? 0 : 40;
        $gst = $subtotal * 0.18;
        $total = $subtotal + $shipping + $gst;

        return view('checkout.index', compact('cart', 'addresses', 'subtotal', 'shipping', 'gst', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'billing_address'  => 'required',
            'shipping_address' => 'required',
            'payment_method'   => 'required',
        ]);

        $cart = session()->get('cart');
        $subtotal = array_sum(array_map(fn($i) => $i['offer_price'] * $i['qty'], $cart));
        $shipping = $subtotal > 499 ? 0 : 40;
        $gst = $subtotal * 0.18;
        $total = $subtotal + $shipping + $gst;

        // COUPON APPLY
        if (session('coupon')) {
            $total = $total - session('coupon')['discount'];
        }

        // 1. ORDER CREATE
        $order = Order::create([
            'user_id'          => Auth::id(),
            'order_id'         => 'ORD' . Str::upper(Str::random(8)),
            'address_id'       => $request->shipping_address,
            'total'            => $total,
            'status'           => 'pending',
            'payment_method'   => $request->payment_method,
            'delivery_option'  => $request->delivery_option,
        ]);

        // 2. ORDER ITEMS SAVE
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'qty'        => $item['qty'],
                'price'      => $item['offer_price'],
            ]);
        }

        // 3. CART CLEAR
        session()->forget('cart');
        session()->forget('coupon');

        return redirect()->route('orders.success', $order->order_id)->with('success', 'Order Placed!');
    }

    public function applyCoupon(Request $request)
    {
        // Dummy coupon: SAVE100 = 100rs off
        if ($request->code == 'SAVE100') {
            session(['coupon' => ['code' => 'SAVE100', 'discount' => 100]]);
            return back()->with('success', 'Coupon Applied');
        }
        return back()->with('error', 'Invalid Coupon');
    }

    public function success($order_id)
    {
        $order = Order::where('order_id', $order_id)->with('items')->first();
        return view('checkout.success', compact('order'));
    }

    /**
     * Razorpay: Create an order (API)
     */
    public function createOrder(Request $request)
    {
        $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $amount = $request->amount; // amount in paise
        if ($amount < 100) {
            return response()->json(['error' => 'Minimum amount 1 INR'], 400);
        }

        try {
            $order = $api->order->create([
                'amount'          => $amount,
                'currency'        => 'INR',
                'receipt'         => 'receipt_' . time(),
                'payment_capture' => 1,
            ]);

            return response()->json([
                'order_id'  => $order['id'],
                'amount'    => $order['amount'],
                'currency'  => $order['currency'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Razorpay: Verify payment signature (API)
     */
    public function verifyPayment(Request $request)
    {
        $api = new \Razorpay\Api\Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $attributes = [
            'razorpay_order_id'   => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature'  => $request->razorpay_signature,
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            // Optionally: Mark order as paid in DB
            // Order::where('razorpay_order_id', $request->razorpay_order_id)->update(['status' => 'paid']);

            return response()->json(['success' => true, 'message' => 'Payment Verified']);
        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            return response()->json(['success' => false, 'error' => 'Invalid Signature'], 400);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}

