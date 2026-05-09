@extends('layouts.website')

@section('title','Payment Failed')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">

    <div class="card shadow-lg border-0 text-center p-5 rounded-4" style="max-width: 500px;">

        <div class="mb-4">
            <div style="font-size: 60px;">❌</div>
        </div>

        <h2 class="text-danger fw-bold mb-3">
            Payment Failed
        </h2>

        <p class="text-muted mb-4">
            Oops! Something went wrong while processing your payment.
            <br>
            Please try again.
        </p>

        <div class="d-grid gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-primary rounded-3">
                Try Again
            </a>

            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-3">
                Back to Home
            </a>
        </div>

    </div>

</div>

@endsection
