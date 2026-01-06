@extends('dashboard.layouts.app')

@section('content')
    <div class="dashboard-header">
        <div class="dashboard-title">
            <h1>Add New Member</h1>
            <p>Add a new team member to the payment tracking system.</p>
        </div>
    </div>

    <div class="form-container">
        @if ($errors->any())
            <div class="error-message">{{ $errors->first() }}</div>
        @endif
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Member Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter member name">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">Add Member</button>
            </div>
        </form>
    </div>
@endsection