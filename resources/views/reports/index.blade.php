@extends('layouts.app')

@section('page-title', 'Reports')
@section('page-description', 'Call center analytics and reports')

@section('content')
<div class="stack">
    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Totals</span>
                <h2>Daily Statistics</h2>
            </div>
        </div>
        <div class="panel-body">
            <div id="daily-stats">
                <p class="muted wait">Loading statistics...</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Log</span>
                <h2>Call History</h2>
            </div>
        </div>
        <div class="panel-body">
            <div id="call-history" class="log-wrap">
                <p class="muted wait">Loading call history...</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    async function loadDailyStats() {
        try {
            const response = await fetch('/api/reports/daily-stats', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            const stats = await response.json();
            
            document.getElementById('daily-stats').innerHTML = `
                <div class="summary">
                    ${stats.map(stat => `
                    <div class="meter">
                        <span class="lamp lamp--brass" aria-hidden="true"></span>
                        <span class="meter-value">${stat.total_calls}</span>
                        <span class="meter-label">${stat.date} <small>total calls</small></span>
                    </div>
                    `).join('')}
                </div>
            `;
        } catch (error) {
            console.error('Error loading daily stats:', error);
        }
    }

    function reportTone(status) {
        if (status === 'answered') return { tone: 'tone-ok', lamp: 'lamp--green' };
        if (status === 'missed') return { tone: 'tone-live', lamp: 'lamp--red' };
        return { tone: 'tone-mute', lamp: 'lamp--off' };
    }

    async function loadCallHistory() {
        try {
            const response = await fetch('/api/reports/call-history', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            const calls = await response.json();
            
            document.getElementById('call-history').innerHTML = `
                <table class="log">
                    <thead>
                        <tr>
                            <th>Date/Time</th>
                            <th>Caller ID</th>
                            <th>Destination</th>
                            <th>Agent</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${calls.map(call => {
                            const mark = reportTone(call.status);
                            return `
                        <tr>
                            <td class="mono">${new Date(call.start_time).toLocaleString()}</td>
                            <td class="mono is-strong">${call.caller_id}</td>
                            <td class="mono">${call.destination}</td>
                            <td>${call.agent?.user?.name || 'N/A'}</td>
                            <td class="mono">${call.duration || 0}s</td>
                            <td>
                                <span class="status-tag ${mark.tone}">
                                    <span class="lamp ${mark.lamp}" aria-hidden="true"></span>
                                    ${call.status}
                                </span>
                            </td>
                        </tr>
                        `;
                        }).join('')}
                    </tbody>
                </table>
            `;
        } catch (error) {
            console.error('Error loading call history:', error);
        }
    }

    loadDailyStats();
    loadCallHistory();
</script>
@endpush
