@extends('dashboard.layouts.app')

@section('content')
    <div class="dashboard-header">
        <div class="dashboard-title">
            <h1>Update Payment Status</h1>
            <p>Mark members as paid or unpaid for today, or correct payment errors.</p>
        </div>
    </div>

    <div class="form-container">
        @if ($errors->any())
            <div class="error-message">{{ $errors->first() }}</div>
        @endif
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        
        <form method="POST" action="{{ route('members.update') }}">
            @csrf
            <div class="form-group">
                <label>Select Member:</label>
                <select name="member_id" required>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}">
                            {{ $member->name }} 
                            (Current: {{ $member->is_paid_today ? 'Paid' : 'Unpaid' }})
                            (Total: ₱{{ number_format($member->total_paid, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>Deduction Amount (if needed):</label>
                <input type="number" name="deduction_amount" step="0.01" min="0" placeholder="Enter amount to deduct">
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="paid" class="btn paid-btn">Mark as Paid</button>
                <button type="submit" name="action" value="unpaid" class="btn unpaid-btn">Mark as Unpaid</button>
                <button type="submit" name="action" value="deduct" class="btn" style="background-color: #dc3545;">Deduct Payment</button>
                <button type="submit" name="action" value="delete" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this member?');">Delete Member</button>
            </div>
        </form>
    </div>
@endsection