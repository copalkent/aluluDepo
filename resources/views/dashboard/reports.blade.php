@extends('dashboard.layouts.app')

@section('content')
    <div class="dashboard-header" style="display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 30px; gap: 15px;">
        <div class="dashboard-title" style="width: 100%;">
            <h1 style="font-size: 2rem; margin-bottom: 8px; background: linear-gradient(135deg, var(--text-bright), var(--stardust)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 900; letter-spacing: -1px;">Reports & Analytics</h1>
            <p style="color: var(--text-muted); font-size: 0.95rem; opacity: 0.9; font-weight: 400;">Detailed insights and payment statistics</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px;">
        @foreach (range(1, 6) as $i)
            <div class="stat-card" style="background: rgba(26, 11, 46, 0.5); backdrop-filter: blur(10px); border-radius: 16px; padding: 18px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
                <div class="stat-icon" style="font-size: 1.8rem; margin-bottom: 10px; color: var(--neon-purple);">💰</div>
                <div class="stat-content">
                    <div class="stat-label" style="font-size: 0.7rem; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                        @switch($i)
                            @case(1)
                                Total Collected
                                @break
                            @case(2)
                                Total Members
                                @break
                            @case(3)
                                Paid Today
                                @break
                            @case(4)
                                Unpaid Today
                                @break
                            @case(5)
                                Expected Today
                                @break
                            @default
                                Daily Amount
                        @endswitch
                    </div>
                    <div class="stat-value" style="font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        @switch($i)
                            @case(1)
                                ₱{{ number_format($total_collected, 2) }}
                                @break
                            @case(2)
                                {{ $total_members }}
                                @break
                            @case(3)
                                {{ $paid_today }}
                                @break
                            @case(4)
                                {{ $unpaid_today }}
                                @break
                            @case(5)
                                ₱{{ number_format($total_expected, 2) }}
                                @break
                            @default
                                ₱{{ number_format($daily_amount, 2) }}
                        @endswitch
                    </div>
                    @if($i == 3)
                        <div class="stat-subtext" style="font-size: 0.8rem; color: var(--text-muted); margin-top: 3px;">{{ number_format($collection_rate, 1) }}% collection rate</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Top Contributors -->
    <div class="report-section" style="margin-top: 25px;">
        <h2 class="section-title" style="font-size: 1.6rem; margin-bottom: 15px; color: var(--neon-cyan); position: relative; display: inline-block;">🏆 Top 5 Contributors</h2>
        <div class="dashboard-content" style="background: rgba(26, 11, 46, 0.4); backdrop-filter: blur(15px); border-radius: 16px; padding: 20px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
            <div class="contributors-list" style="display: flex; flex-direction: column; gap: 15px;">
                @foreach ($top_contributors as $index => $member)
                    <div class="contributor-item" style="background: rgba(26, 11, 46, 0.5); backdrop-filter: blur(10px); border-radius: 14px; padding: 16px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
                        <div class="contributor-rank" style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--glass-border);">
                            <div class="rank-badge" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 800; border: 2px solid var(--glass-border);">
                                <span class="rank-number" style="background: linear-gradient(135deg, {{ $index === 0 ? '#ffd700' : ($index === 1 ? '#c0c0c0' : ($index === 2 ? '#cd7f32' : 'var(--text-muted)') ) }}, {{ $index === 0 ? '#ffed4e' : ($index === 1 ? '#e8e8e8' : ($index === 2 ? '#ff9e00' : 'var(--text-muted)') ) }}); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; filter: drop-shadow(0 0 8px rgba({{ $index === 0 ? '255, 215, 0' : ($index === 1 ? '192, 192, 192' : ($index === 2 ? '205, 127, 50' : '131, 56, 236') ) }}, 0.6));">#{{ $index + 1 }}</span>
                            </div>
                            <div class="member-info" style="flex: 1;">
                                <div class="member-name" style="font-size: 1rem; font-weight: 600; color: var(--text-bright); letter-spacing: -0.3px;">{{ $member->name }}</div>
                                <div class="member-badge" style="font-size: 0.7rem; color: var(--text-muted); margin-top: 2px; text-transform: uppercase; letter-spacing: 1px;">{{ $member->is_paid_today ? '✓ Paid' : '○ Not Paid' }}</div>
                            </div>
                        </div>
                        <div class="contributor-amount" style="font-size: 1.1rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">₱{{ number_format($member->total_paid, 2) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Unpaid Members -->
    @if ($unpaid_members->count() > 0)
        <div class="report-section" style="margin-top: 25px;">
            <h2 class="section-title" style="font-size: 1.6rem; margin-bottom: 15px; color: var(--neon-cyan); position: relative; display: inline-block;">⚠️ Members Not Paid Today ({{ $unpaid_members->count() }})</h2>
            <div class="dashboard-content" style="background: rgba(26, 11, 46, 0.4); backdrop-filter: blur(15px); border-radius: 16px; padding: 20px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
                <div class="unpaid-grid" style="display: flex; flex-direction: column; gap: 15px;">
                    @foreach ($unpaid_members as $member)
                        <div class="unpaid-card" style="background: rgba(26, 11, 46, 0.5); backdrop-filter: blur(10px); border-radius: 14px; padding: 16px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
                            <div class="unpaid-name" style="font-size: 1rem; font-weight: 600; color: var(--text-bright); letter-spacing: -0.3px; margin-bottom: 8px;">{{ $member->name }}</div>
                            <div class="unpaid-info" style="display: flex; flex-direction: column; gap: 6px;">
                                <span style="font-size: 0.95rem; font-weight: 700; color: var(--text-bright);">Total: ₱{{ number_format($member->total_paid, 2) }}</span>
                                @if ($member->latest_payment_date)
                                    <span style="font-size: 0.85rem; color: var(--text-muted);">Last: {{ date('M d', strtotime($member->latest_payment_date)) }}</span>
                                @else
                                    <span style="font-size: 0.85rem; color: var(--text-muted);">Never paid</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Summary Statistics -->
    <div class="report-section" style="margin-top: 25px;">
        <h2 class="section-title" style="font-size: 1.6rem; margin-bottom: 15px; color: var(--neon-cyan); position: relative; display: inline-block;">📊 Summary Statistics</h2>
        <div class="dashboard-content" style="background: rgba(26, 11, 46, 0.4); backdrop-filter: blur(15px); border-radius: 16px; padding: 20px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border);">
            <div class="summary-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                <div class="summary-item" style="background: rgba(13, 2, 33, 0.5); padding: 15px; border-radius: 12px; text-align: center; border: 1px solid var(--glass-border);">
                    <div class="summary-label" style="font-size: 0.7rem; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Average Per Member</div>
                    <div class="summary-value" style="font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">₱{{ $total_members > 0 ? number_format($total_collected / $total_members, 2) : '0.00' }}</div>
                </div>
                <div class="summary-item" style="background: rgba(13, 2, 33, 0.5); padding: 15px; border-radius: 12px; text-align: center; border: 1px solid var(--glass-border);">
                    <div class="summary-label" style="font-size: 0.7rem; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Collection Rate</div>
                    <div class="summary-value" style="font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ number_format($collection_rate, 1) }}%</div>
                </div>
                <div class="summary-item" style="background: rgba(13, 2, 33, 0.5); padding: 15px; border-radius: 12px; text-align: center; border: 1px solid var(--glass-border);">
                    <div class="summary-label" style="font-size: 0.7rem; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Outstanding Today</div>
                    <div class="summary-value" style="font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">₱{{ number_format($unpaid_today * $daily_amount, 2) }}</div>
                </div>
                <div class="summary-item" style="background: rgba(13, 2, 33, 0.5); padding: 15px; border-radius: 12px; text-align: center; border: 1px solid var(--glass-border);">
                    <div class="summary-label" style="font-size: 0.7rem; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Today's Collection</div>
                    <div class="summary-value" style="font-size: 1.4rem; font-weight: 800; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">₱{{ number_format($paid_today * $daily_amount, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection