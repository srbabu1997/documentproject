@extends('layouts.app')

@section('title', 'Create Document')

@section('content')

<style>
    .form-container {
        max-width: 600px;
        margin: 40px auto;
        background: #0f172a;
        padding: 30px;
        border-radius: 12px;
        border: 1px solid #1e293b;
        color: #fff;
    }

    .form-container h3 {
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        color: #cbd5e1;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #334155;
        background: #1e293b;
        color: #fff;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #3b82f6;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        color: #cbd5e1;
    }

    .submit-btn {
        padding: 10px 18px;
        background: #2563eb;
        border: none;
        border-radius: 6px;
        color: white;
        cursor: pointer;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .submit-btn:hover {
        background: #1d4ed8;
    }

    .spinner {
        display: none;
        width: 14px;
        height: 14px;
        border: 2px solid #fff;
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
        margin-left: 8px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .error-box {
        background: #7f1d1d;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }
</style>

<div class="form-container">

    <h3>Create New Document</h3>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" id="documentForm">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required value="{{ old('title') }}">
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Upload File</label>
            <input type="file" name="file" required>
        </div>

        <div class="checkbox-group">
            <input type="checkbox" name="is_paid" value="1">
            <label>Paid Document</label>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
            <span id="btnText">Save Document</span>
            <span class="spinner" id="loader"></span>
        </button>

    </form>

</div>

{{-- Loader Script --}}
<script>
document.getElementById("documentForm").addEventListener("submit", function() {

    let btn = document.getElementById("submitBtn");
    let text = document.getElementById("btnText");
    let loader = document.getElementById("loader");

    btn.disabled = true;
    text.innerText = "Processing...";
    loader.style.display = "inline-block";
});
</script>
<script>
document.getElementById("documentForm").addEventListener("submit", function(e) {

    e.preventDefault();

    let form = this;
    let btn = document.getElementById("submitBtn");
    let text = document.getElementById("btnText");
    let loader = document.getElementById("loader");

    btn.disabled = true;
    text.innerText = "Processing...";
    loader.style.display = "inline-block";

    let formData = new FormData(form);

    fetch(form.action, {
        method: "POST",
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {

        btn.disabled = false;
        text.innerText = "Save Document";
        loader.style.display = "none";

        if (data.status) {

            form.reset();

            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                confirmButtonColor: '#2563eb',
                timer: 2000,
                showConfirmButton: false
            });

        }
    })
    .catch(error => {

        btn.disabled = false;
        text.innerText = "Save Document";
        loader.style.display = "none";

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong!',
            confirmButtonColor: '#dc2626'
        });

    });

});
</script>



@endsection
