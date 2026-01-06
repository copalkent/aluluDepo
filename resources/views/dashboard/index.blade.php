@extends('dashboard.layouts.app')

@section('content')
    @php
        $is_admin = Session::get('admin_logged_in', false);
    @endphp
    
    <div class="dashboard-header">
        <div class="dashboard-title">
            <h1>Payment Rankings</h1>
            <p>Top paying members on the team.</p>
        </div>
        <div class="balance-summary">
            <div class="balance-item">
                <span style="font-weight:bold">Total Collected:</span>
                <span class="balance-amount">₱{{ number_format($total_balance, 2) }}</span>
            </div>
            <div class="balance-item">
                <span>Daily Amount:</span>
                <span class="balance-amount">₱{{ number_format($daily_amount, 2) }}</span>
            </div>
            <div class="balance-item">
                <span>Total Expected:</span>
                <span class="balance-amount">₱{{ number_format($total_expected, 2) }}</span>
            </div>
            <div class="balance-item">
                <span>Members:</span>
                <span class="balance-amount">{{ $members->count() }}</span>
            </div>
        </div>
    </div>
    
    <!-- Add this after the dashboard-header div -->
    @if(session('success'))
        <div class="success-message" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-content">
        <!-- Desktop Table View -->
        <div class="table-container desktop-view">
            <div class="table-header">
                <div class="table-cell rank">RANK</div>
                <div class="table-cell member">MEMBER</div>
                <div class="table-cell status">STATUS</div>
                <div class="table-cell date">LATEST PAYMENT</div>
                <div class="table-cell amount">TOTAL PAID</div>
            </div>
            
            @foreach ($members as $index => $member)
                <div class="table-row {{ $index % 2 === 0 ? 'even' : 'odd' }}">
                    <div class="table-cell rank">
                        <span class="rank-number">#{{ $index + 1 }}</span>
                    </div>
                    <div class="table-cell member">
                        <div class="member-name">{{ $member->name }}</div>
                        <div class="member-badge">Member</div>
                    </div>
                    <div class="table-cell status">
                    <span class="status-badge {{ $member->is_paid_today ? 'paid' : 'unpaid' }}">
                        {{ $member->is_paid_today ? '✓ Paid Today' : '✗ Unpaid Today' }}
                    </span>
                    </div>
                    <div class="table-cell date">
                        @if ($member->latest_payment_date)
                            {{ date('M d, Y', strtotime($member->latest_payment_date)) }}
                        @else
                            Never
                        @endif
                    </div>
                    <div class="table-cell amount">
                        ₱{{ number_format($member->total_paid, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Mobile Card View -->
        <div class="rankings-grid mobile-view">
            @foreach ($members as $index => $member)
                <div class="ranking-card {{ $index % 2 === 0 ? 'even' : 'odd' }}">
                    <div class="card-header">
                        <div class="rank-badge">
                            <span class="rank-number">#{{ $index + 1 }}</span>
                        </div>
                        <div class="member-info">
                            <div class="member-name">{{ $member->name }}</div>
                            <div class="member-badge">Member</div>
                        </div>
                    </div>
                    
                    <div class="card-content">
                        <div class="status-section">
                            <div class="status-label">Status</div>
                            <div class="status-badge {{ $member->is_paid_today ? 'paid' : 'unpaid' }}">
                                {{ $member->is_paid_today ? '✓ Paid Today' : '✗ Unpaid Today' }}
                            </div>
                        </div>
                        
                        <div class="date-section">
                            <div class="date-label">Latest Payment</div>
                            <div class="date-value">
                                @if ($member->latest_payment_date)
                                    {{ date('M d, Y', strtotime($member->latest_payment_date)) }}
                                @else
                                    Never
                                @endif
                            </div>
                        </div>
                        
                        <div class="amount-section">
                            <div class="amount-label">Total Tinigom</div>
                            <div class="amount-value">₱{{ number_format($member->total_paid, 2) }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection