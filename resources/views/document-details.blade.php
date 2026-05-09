@extends('layouts.website')

@section('title','Document Details')

@section('content')

<div class="container py-5">

    <div class="row g-5">

        <!-- LEFT SIDE - Document Info -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-lg rounded-4 p-4">

                <div class="text-center mb-4">
                    <div class="bg-light rounded-4 p-4 d-inline-block">
                        <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" width="130">
                    </div>
                </div>

                <h2 class="fw-bold mb-3">{{ $document->title }}</h2>

                <h3 class="text-success fw-bold mb-3">
                    ₹{{ $document->price }}
                </h3>

                <hr>

                <p class="text-muted fs-5">
                    {{ $document->description }}
                </p>

                <div class="mt-4">
                    <span class="badge bg-success px-3 py-2">
                        Instant Email Delivery
                    </span>

                    <span class="badge bg-primary px-3 py-2">
                        Secure Payment
                    </span>
                </div>

            </div>

        </div>


        <!-- RIGHT SIDE - BUY CARD -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top" style="top: 100px;">

                <h4 class="fw-bold text-center mb-3">Buy This Document</h4>

                <div class="alert alert-warning small rounded-3">
                    After successful payment, the soft copy will be sent to your email instantly.
                </div>

                <form id="paymentForm">
                    @csrf

                    <input type="hidden" id="document_id" value="{{ $document->id }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" id="name" class="form-control rounded-3 py-2" placeholder="Enter your full name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" id="email" class="form-control rounded-3 py-2" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mobile Number</label>
                        <input type="text" id="mobile" class="form-control rounded-3 py-2" placeholder="Enter your mobile number" required>
                    </div>

                    <button type="button" id="payBtn"
                        class="btn btn-success w-100 py-3 rounded-3 fw-bold fs-5 shadow-sm">
                        Pay ₹{{ $document->price }}
                    </button>

                </form>

                <hr class="my-4">

                <div class="text-center small text-muted">
                    🔒 100% Secure Payment via Razorpay  
                    <br>
                    📩 Delivered instantly to your email
                </div>

            </div>

        </div>

    </div>

</div>


<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('payBtn').onclick = function () {

    let name = document.getElementById('name').value;
    let email = document.getElementById('email').value;
    let mobile = document.getElementById('mobile').value;
    let document_id = document.getElementById('document_id').value;

    if(!name || !email || !mobile){
        alert("Fill all details");
        return;
    }

    fetch("{{ route('payment.create') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            document_id: document_id,
            name: name,
            email: email,
            mobile: mobile
        })
    })
    .then(res => res.json())
    .then(order => {

        var options = {
            "key": "{{ env('RAZORPAY_KEY') }}",
            "amount": order.amount,
            "currency": "INR",
            "order_id": order.order_id,
            "handler": function (response){

                fetch("{{ route('payment.verify') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature,
                        document_id: order.document_id,
                        name: order.name,
                        email: order.email,
                        mobile: order.mobile,
                        amount: order.price
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === "success"){
                        window.location.href = "/payment-success/" + data.order_id;
                    }else{
                        window.location.href = "/payment-failure";
                    }
                });
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    });

};
</script>

@endsection
