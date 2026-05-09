<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Document Copy</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2 style="color: green;">Payment Successful ✅</h2>

    <p>Hi {{ $order->name }},</p>

    <p>Your payment has been successfully received.</p>

    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
    <p><strong>Amount Paid:</strong> ₹{{ $order->amount }}</p>

    <hr>

    <p>Please find your purchased document attached with this email.</p>

    <p>Thank you for your purchase!</p>

</body>
</html>
