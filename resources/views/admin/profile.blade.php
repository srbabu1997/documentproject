@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
<style>
/* Container */
.profile-container {
    max-width: 700px;
    margin: 2rem auto;
    padding: 0 1rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Heading */
.profile-container h2 {
    text-align: center;
    font-size: 2rem;
    color: #4f46e5;
    margin-bottom: 2rem;
}

/* Card */
.profile-card {
    background: #ffffff;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    margin-bottom: 2rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

.profile-card h3 {
    margin-bottom: 1.5rem;
    color: #1f2937;
    font-size: 1.5rem;
}

/* Labels & Inputs */
label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #374151;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 0.6rem 1rem;
    margin-bottom: 1rem;
    border-radius: 12px;
    border: 1px solid #d1d5db;
    outline: none;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
}

/* Error Messages */
.error-msg {
    display: block;
    margin-top: -0.5rem;
    margin-bottom: 1rem;
    color: #dc2626;
    font-size: 0.875rem;
}

/* Submit Button */
.btn-submit {
    display: inline-block;
    background: #4f46e5;
    color: #ffffff;
    padding: 0.7rem 1.8rem;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-submit:hover {
    background: #4338ca;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 600px) {
    .profile-card {
        padding: 1.5rem;
    }

    .btn-submit {
        width: 100%;
        text-align: center;
    }
}
</style>
<div class="profile-container">

    <h2>Profile Settings</h2>
    @if (session('status'))
    <div class="success-msg">{{ session('status') }}</div>
@endif


    <!-- Profile Update Form -->
    <div class="profile-card">
        <h3>Update Profile</h3>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <label for="name">Name</label>
            <input type="text" id="name" name="name" 
                   value="{{ old('name', auth()->user()->name) }}" required>
            @error('name')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label for="email">Email</label>
            <input type="email" id="email" name="email" 
                   value="{{ old('email', auth()->user()->email) }}" required>
            @error('email')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <button type="submit" class="btn-submit">Update Profile</button>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="profile-card">
        <h3>Change Password</h3>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" required>
            @error('current_password')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label for="password">New Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <span class="error-msg">{{ $message }}</span>
            @enderror

            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <button type="submit" class="btn-submit">Change Password</button>
        </form>
    </div>

</div>
@endsection

@section('styles')

@endsection
