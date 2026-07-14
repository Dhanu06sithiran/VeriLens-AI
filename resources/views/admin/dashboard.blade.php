@extends('layouts.admin')

@section('header_title', 'Dashboard Overview')

@section('content')
<style>
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .metric-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid var(--admin-border);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .metric-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
    }

    .metric-card.users::after { background: var(--admin-primary); }
    .metric-card.analyses::after { background: #0ea5e9; }
    .metric-card.real::after { background: #22c55e; }
    .metric-card.fake::after { background: #ef4444; }

    .metric-title {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .metric-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--admin-dark);
    }
    
    .dashboard-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }
    
    @media (max-width: 1024px) {
        .dashboard-layout { grid-template-columns: 1fr; }
    }
</style>

<div class="animate-fade-in">
    <!-- Top Metrics -->
    <div class="metric-grid">
        <div class="metric-card users">
            <div class="metric-title">Total Users</div>
            <div class="metric-value">{{ $usersCount ?? 0 }}</div>
        </div>
        <div class="metric-card analyses">
            <div class="metric-title">Total Analyses</div>
            <div class="metric-value">{{ $analysesCount ?? 0 }}</div>
        </div>
        <div class="metric-card real">
            <div class="metric-title">Real News Verified</div>
            <div class="metric-value" style="color: #16a34a;">{{ $realCount ?? 0 }}</div>
        </div>
        <div class="metric-card fake">
            <div class="metric-title">Fake News Detected</div>
            <div class="metric-value" style="color: #dc2626;">{{ $fakeCount ?? 0 }}</div>
        </div>
    </div>

    <!-- Layout Grid -->
    <div class="dashboard-layout">
        <!-- Recent User Activity -->
        <div class="admin-card">
            <div style="padding: 24px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.1rem; color: var(--admin-dark);">Recent User Activity</h3>
                <a href="/admin/analyses" style="color: var(--admin-primary); text-decoration: none; font-size: 0.9rem; font-weight: 600;">View All</a>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($recentActivities) && count($recentActivities) > 0)
                        @foreach($recentActivities as $activity)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $activity->user_name }}</div>
                                    <div style="font-size: 0.8rem; color: #64748b;">{{ $activity->user_email }}</div>
                                </td>
                                <td style="text-transform: capitalize;">{{ $activity->input_type }}</td>
                                <td>
                                    @if($activity->result_status === 'real')
                                        <span class="badge badge-success">Real</span>
                                    @elseif($activity->result_status === 'fake')
                                        <span class="badge badge-danger">Fake</span>
                                    @else
                                        <span class="badge badge-warning">Uncertain</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.85rem; color: #64748b;">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="4" style="text-align: center; color: #94a3b8;">No recent activity found.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Analytics Chart -->
        <div class="admin-card" style="padding: 24px;">
            <h3 style="margin: 0 0 24px 0; font-size: 1.1rem; color: var(--admin-dark);">Analysis Distribution</h3>
            <div style="position: relative; height: 260px;">
                <canvas id="adminPieChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('adminPieChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Real', 'Fake', 'Uncertain'],
                datasets: [{
                    data: [{{ $realCount ?? 0 }}, {{ $fakeCount ?? 0 }}, {{ $uncertainCount ?? 0 }}],
                    backgroundColor: ['#22c55e', '#ef4444', '#eab308'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: 'Inter', size: 13 }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
