@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="stats-grid">

    <div class="card fade-up">
        <span class="card-label">Total Documents</span>
        <h3>{{ $totalDocuments }}</h3>
    </div>

    <div class="card fade-up">
        <span class="card-label">Paid Documents</span>
        <h3 class="success">{{ $paidDocuments }}</h3>
    </div>

    <div class="card fade-up">
        <span class="card-label">Free Documents</span>
        <h3 class="warning">{{ $freeDocuments }}</h3>
    </div>

    <div class="card fade-up">
        <span class="card-label">Total Revenue</span>
        <h3>₹{{ number_format($totalRevenue,2) }}</h3>
    </div>

</div>

<div class="card large fade-up mt-30">
    <span class="card-label">Recent Orders</span>

    <table style="width:100%; margin-top:15px;">
        <thead>
            <tr style="text-align:left; font-size:13px; color:#94a3b8;">
                <th>#</th>
                <th>Customer</th>
                <th>Document</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
        @forelse($recentOrders as $order)
            <tr style="border-top:1px solid #1e293b;">
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->document->title ?? '-' }}</td>
                <td>₹{{ $order->amount }}</td>
                <td>
                    @if($order->status == 'paid')
                        <span style="color:#16a34a;">Paid</span>
                    @else
                        <span style="color:#dc2626;">Failed</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="padding:20px;">No recent orders</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
