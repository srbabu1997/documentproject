<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Order;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Mail;
use App\Mail\DocumentMail;


class PaymentController extends Controller
{


public function createOrder(Request $request)
{
    try {

        $document = Document::findOrFail($request->document_id);

        $api = new \Razorpay\Api\Api(
             env('RAZORPAY_KEY'),
    env('RAZORPAY_SECRET')
        );

        $razorpayOrder = $api->order->create([
            'receipt' => uniqid(),
            'amount' => $document->price * 100,
            'currency' => 'INR'
        ]);

        return response()->json([
            'order_id' => $razorpayOrder['id'],
            'amount' => $document->price * 100,
            'document_id' => $document->id,
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'price' => $document->price
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}


public function verifyPayment(Request $request)
{
    try {

        $api = new \Razorpay\Api\Api(
               env('RAZORPAY_KEY'),
    env('RAZORPAY_SECRET')

        );

        $api->utility->verifyPaymentSignature([
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature
        ]);

        // SAVE ORDER NOW
        $order = Order::create([
            'document_id' => $request->document_id,
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'amount' => $request->amount,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'status' => 'paid'
        ]);

        Mail::raw('Test Mail Working', function ($message) {
    $message->to('srbabu.hibroker@gmail.com')
            ->subject('Test Mail');
});

        Mail::to($order->email)->send(new DocumentMail($order));


        return response()->json([
            'status' => 'success',
            'order_id' => $order->id
        ]);

    } catch (\Exception $e) {
        dd($e);

        return response()->json([
            'status' => 'failed',
            'error' => $e->getMessage()
        ]);
    }
}


public function successPage($id)
{
    $order = Order::with('document')->findOrFail($id);
    return view('payment.success', compact('order'));
}


public function failurePage()
{
    return view('payment.failure');
}

}
