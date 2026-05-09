@extends('layouts.website')

@section('title','Home')

@section('content')

<style>
    .page-title {
        font-weight: 700;
        font-size: 28px;
        margin-bottom: 30px;
        color: #1f2937;
    }

    .doc-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: 0.3s;
        background: #ffffff;
    }

    .doc-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    .doc-icon {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        padding: 25px;
        border-bottom: 1px solid #f1f1f1;
    }

    .doc-price {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .badge-type {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 20px;
    }

    .badge-free {
        background: #16a34a;
        color: #fff;
    }

    .badge-paid {
        background: #f59e0b;
        color: #fff;
    }
</style>

<h2 class="page-title text-center">Available Documents</h2>

<div class="row justify-content-center">

@foreach($documents as $doc)
    <div class="col-md-4 col-lg-3 mb-4">
        <div class="card doc-card position-relative">

           

            <div class="doc-icon text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" width="70">
            </div>

            <div class="card-body text-center">
                <h5 class="mt-2">{{ $doc->title }}</h5>

                <div class="doc-price text-success">
                    ₹{{ number_format($doc->price,2) }}
                </div>

                <a href="{{ route('document.show',$doc->id) }}"
                   class="btn btn-primary w-100">
                    View Details
                </a>
            </div>

        </div>
    </div>
@endforeach

</div>

@endsection
