@extends('dashboard.layouts.app')

@section('content')
    <style>
        .settings-section {
            margin-bottom: 40px;
            background: rgba(26, 11, 46, 0.6);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 24px;
            color: #00f5ff;
            position: relative;
            display: inline-block;
            font-weight: 800;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #00f5ff, #ff006e);
            border-radius: 3px;
        }

        .setting-description p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #f8f9fa;
            margin-bottom: 15px;
        }

        .current-setting {
            font-size: 1.2rem;
            color: #ff006e;
            font-weight: 600;
            display: block;
            margin-top: 10px;
        }

        .warning-text {
            color: #ff9e00;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 15px;
            padding: 12px 20px;
            background: rgba(255, 158, 0, 0.1);
            border-radius: 12px;
            border: 1px solid rgba(255, 158, 0, 0.3);
        }

        .danger-text {
            color: #ff0055;
            font-weight: 700;
            font-size: 1.2rem;
            margin-top: 15px;
            padding: 15px 20px;
            background: rgba(255, 0, 85, 0.1);
            border-radius: 12px;
            border: 2px solid #ff0055;
            box-shadow: 0 0 20px rgba(255, 0, 85, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 700;
            color: #f8f9fa;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(13, 2, 33, 0.8);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            color: #f8f9fa;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00f5ff;
            box-shadow: 0 0 0 4px rgba(0, 245, 255, 0.2);
            background: rgba(13, 2, 33, 0.95);
        }

        .form-group input:invalid {
            border-color: #ff0055;
            box-shadow: 0 0 0 4px rgba(255, 0, 85, 0.2);
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #8338ec, #ff006e);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(131, 56, 236, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(131, 56, 236, 0.6);
        }

        .unpaid-btn {
            background: linear-gradient(135deg, #06ffa5, #00d4aa);
            box-shadow: 0 4px 15px rgba(6, 255, 165, 0.4);
        }

        .delete-btn {
            background: linear-gradient(135deg, #ff0055, #d00054);
            box-shadow: 0 4px 15px rgba(255, 0, 85, 0.4);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        .info-item {
            background: rgba(13, 2, 33, 0.5);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateY(-5px);
            border-color: #00f5ff;
            box-shadow: 0 10px 25px rgba(0, 245, 255, 0.2);
        }

        .info-label {
            font-size: 0.85rem;
            color: #a8b2d1;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00f5ff, #8338ec);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .danger-actions {
            margin-top: 30px;
            padding: 25px;
            background: rgba(13, 2, 33, 0.5);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .danger-actions h3 {
            font-size: 1.4rem;
            color: #ff0055;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .danger-actions p {
            font-size: 1.05rem;
            color: #f8f9fa;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .danger-actions .form-group {
            margin-bottom: 24px;
        }

        .danger-actions .form-group label {
            color: #ff0055;
            font-weight: 700;
        }

        .danger-actions .form-group input {
            border-color: #ff0055;
        }

        .danger-actions .form-group input:focus {
            border-color: #ff0055;
            box-shadow: 0 0 0 4px rgba(255, 0, 85, 0.2);
        }

        .success-message {
            background: rgba(6, 255, 165, 0.15);
            color: #06ffa5;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 28px;
            border: 2px solid #06ffa5;
            box-shadow: 0 0 20px rgba(6, 255, 165, 0.2);
            font-weight: 600;
            font-size: 1rem;
        }

        .error-message {
            background: rgba(255, 0, 85, 0.15);
            color: #ff0055;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 28px;
            border: 2px solid #ff0055;
            box-shadow: 0 0 20px rgba(255, 0, 85, 0.2);
            font-weight: 600;
            font-size: 1rem;
        }

        .required-field::after {
            content: " *";
            color: #ff0055;
            font-weight: 700;
        }
    </style>

    <div class="dashboard-header">
        <div class="dashboard-title">
            <h1>System Settings</h1>
            <p>Manage system configuration and preferences</p>
        </div>
    </div>

    @if (session('success'))
        <div class="success-message" style="margin-bottom: 30px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->has('daily_amount'))
        <div class="error-message" style="margin-bottom: 30px;">
            {{ $errors->first('daily_amount') }}
        </div>
    @endif

    <!-- Daily Amount Setting -->
    <div class="settings-section">
        <h2 class="section-title">💵 Daily Payment Amount</h2>
        <div class="dashboard-content">
            <div class="setting-description">
                <p>Set the daily payment amount that each member is expected to contribute.</p>
                <p class="current-setting">Current amount: <strong>₱{{ number_format($daily_amount, 2) }}</strong></p>
            </div>
            
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                <div class="form-group">
                    <label for="daily_amount" class="required-field">New Daily Amount (₱)</label>
                    <input type="number" 
                           id="daily_amount" 
                           name="daily_amount" 
                           step="0.01" 
                           min="0.01" 
                           value="{{ old('daily_amount', $daily_amount) }}" 
                           required 
                           placeholder="Enter amount"
                           autocomplete="off">
                </div>
                <button type="submit" name="update_daily_amount" class="btn">
                    Update Daily Amount
                </button>
            </form>
        </div>
    </div>

    <!-- Manual Reset -->
    <div class="settings-section">
        <h2 class="section-title">🔄 Manual Daily Reset</h2>
        <div class="dashboard-content">
            <div class="setting-description">
                <p>Manually trigger the daily reset to clear all payment statuses. This will mark all members as "Unpaid Today".</p>
                <p class="warning-text">⚠️ This action will reset payment statuses for all {{ $total_members }} members.</p>
            </div>
            
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                <button type="submit" name="manual_reset" class="btn unpaid-btn" onclick="return confirm('Are you sure you want to reset all payment statuses? This cannot be undone.');">
                    Perform Daily Reset
                </button>
            </form>
        </div>
    </div>

    <!-- System Information -->
    <div class="settings-section">
        <h2 class="section-title">ℹ️ System Information</h2>
        <div class="dashboard-content">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Total Members</div>
                    <div class="info-value">{{ $total_members }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Daily Amount</div>
                    <div class="info-value">₱{{ number_format($daily_amount, 2) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">System Date</div>
                    <div class="info-value">{{ date('F j, Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Expected Daily Total</div>
                    <div class="info-value">₱{{ number_format($total_members * $daily_amount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="settings-section danger-zone">
        <h2 class="section-title">⚠️ Danger Zone</h2>
        <div class="dashboard-content">
            <div class="setting-description">
                <p class="danger-text">⛔ WARNING: The actions below are destructive and cannot be undone!</p>
            </div>
            
            <div class="danger-actions">
                <h3>Delete All Members</h3>
                <p>This will permanently delete all {{ $total_members }} members and their payment history.</p>
                
                <form method="POST" action="{{ route('settings.update') }}" onsubmit="return confirm('This will permanently delete ALL members and their data. Are you absolutely sure?');">
                    @csrf
                    <div class="form-group">
                        <label for="confirm_delete" class="required-field">Type "DELETE ALL" to confirm</label>
                        <input type="text" 
                               id="confirm_delete" 
                               name="confirm_delete" 
                               required 
                               placeholder="Type DELETE ALL">
                    </div>
                    <button type="submit" name="delete_all_members" class="btn delete-btn">
                        Delete All Members
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection