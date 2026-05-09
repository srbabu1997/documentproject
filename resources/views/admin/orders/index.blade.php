@extends('layouts.app')

@section('title','Orders')

@section('content')

<style>
.page-container {
    max-width: 1100px;
    margin: 40px auto;
    color: #fff;
}

.card-box {
    background: #0f172a;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #1e293b;
}

.flex-between {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-custom {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.table-custom thead {
    background: #1e293b;
}

.table-custom th,
.table-custom td {
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

.table-custom th {
    color: #94a3b8;
}

.table-custom tbody tr {
    border-bottom: 1px solid #1e293b;
    transition: 0.2s;
}

.table-custom tbody tr:hover {
    background: #1e293b;
}

.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.badge-success {
    background: #16a34a;
}

.badge-failed {
    background: #dc2626;
}

.pagination {
    margin-top: 20px;
}
</style>

<div class="page-container">
    <div class="card-box">

        <div class="flex-between">
            <h3>All Orders</h3>
        </div>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Document</th>
                    <th>Amount</th>
                    <th>Payment ID</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->name }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->document->title ?? '-' }}</td>
                    <td>₹{{ $order->amount }}</td>
                    <td>{{ $order->razorpay_payment_id }}</td>
                    <td>
                        @if($order->status == 'paid')
                            <span class="badge badge-success">Paid</span>
                        @else
                            <span class="badge badge-failed">Failed</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:20px;">
                        No orders found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $orders->links() }}
        </div>

    </div>
</div>

@endsection
