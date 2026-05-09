@extends('layouts.admin')

@section('content')

<div class="welcome-box">
    <h2>Welcome back, {{ auth()->user()->name }} ✨</h2>
    <p>Here is your system overview.</p>
</div>

<div class="stat-grid">

    <div class="stat-card">
        <div>Total Documents</div>
        <div class="stat-number">
            {{ \App\Models\Document::count() }}
        </div>
    </div>

    <div class="stat-card">
        <div>Paid Documents</div>
        <div class="stat-number">
            {{ \App\Models\Document::where('is_paid',1)->count() }}
        </div>
    </div>

    <div class="stat-card">
        <div>Free Documents</div>
        <div class="stat-number">
            {{ \App\Models\Document::where('is_paid',0)->count() }}
        </div>
    </div>

</div>

@endsection
