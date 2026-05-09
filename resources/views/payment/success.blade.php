@extends('layouts.website')

@section('content')
<div class="text-center mt-5">
    <h2 class="text-success">Payment Successful 🎉</h2>
    <p>Order ID: #{{ $order->id }}</p>
    <p>Amount: ₹{{ $order->amount }}</p>
    <p>Document: {{ $order->document->title }}</p>
</div>
@endsection
