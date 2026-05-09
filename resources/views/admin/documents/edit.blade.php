@extends('layouts.app')

@section('title', 'Edit Document')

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
}

.submit-btn:disabled {
    opacity: 0.7;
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

    <h3>Edit Document</h3>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form id="editForm"
          action="{{ route('documents.update',$document->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title',$document->title) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number"
                   step="0.01"
                   name="price"
                   value="{{ old('price',$document->price) }}">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description',$document->description) }}</textarea>
        </div>

       <div class="form-group">
    <label>Replace File (Optional)</label>
    <input type="file" name="file">

    @if($document->file_path)
        <div style="margin-top:10px; font-size:13px;">
            Current File:
            <a href="{{ asset('storage/'.$document->file_path) }}"
               target="_blank"
               style="color:#3b82f6; text-decoration:underline;">
                View Document
            </a>
        </div>
    @endif
</div>


        <div class="checkbox-group">
            <input type="checkbox"
                   name="is_paid"
                   value="1"
                   {{ $document->is_paid ? 'checked' : '' }}>
            <label>Paid Document</label>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
            <span id="btnText">Update Document</span>
            <span class="spinner" id="loader"></span>
        </button>

    </form>

</div>

<script>
document.getElementById("editForm").addEventListener("submit", function() {

    let btn = document.getElementById("submitBtn");
    let text = document.getElementById("btnText");
    let loader = document.getElementById("loader");

    btn.disabled = true;
    text.innerText = "Updating...";
    loader.style.display = "inline-block";
});
</script>
<script>
document.getElementById("editForm").addEventListener("submit", function(e) {

    e.preventDefault(); // stop redirect

    let form = this;
    let btn = document.getElementById("submitBtn");
    let text = document.getElementById("btnText");
    let loader = document.getElementById("loader");

    btn.disabled = true;
    text.innerText = "Updating...";
    loader.style.display = "inline-block";

    let formData = new FormData(form);

    fetch(form.action, {
        method: "POST", // still POST because Laravel handles PUT via _method
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {

        btn.disabled = false;
        text.innerText = "Update Document";
        loader.style.display = "none";

        if (data.status) {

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
        text.innerText = "Update Document";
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
