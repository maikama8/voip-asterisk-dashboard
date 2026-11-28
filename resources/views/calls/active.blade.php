@extends('layouts.app')

@section('page-title', 'Active Calls')
@section('page-description', 'Monitor and manage active calls in real-time')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="micro-label">Channel</span>
            <h2>Active Calls List</h2>
        </div>
        <button type="button" onclick="refreshCalls()" class="btn btn--key btn--tiny">Refresh</button>
    </div>
    <div class="panel-body">
        <div id="calls-table" class="log-wrap">
            <p class="muted wait">Loading calls...</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function refreshCalls() {
        try {
            const response = await fetch('/api/dashboard/active-calls', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch calls');
            
            const calls = await response.json();
            
            const table = document.getElementById('calls-table');
            if (calls.length === 0) {
                table.innerHTML = '<div class="idle-plate"><span class="lamp lamp--off" aria-hidden="true"></span><div><span class="idle-title">No active calls</span></div></div>';
                return;
            }

            table.innerHTML = `
                <table class="log">
                    <thead>
                        <tr>
                            <th>Caller ID</th>
                            <th>Destination</th>
                            <th>Agent</th>
                            <th>Queue</th>
                            <th>Status</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${calls.map(call => {
                            const duration = call.answer_time ? Math.floor((new Date() - new Date(call.answer_time)) / 1000) : 0;
                            const minutes = Math.floor(duration / 60);
                            const seconds = duration % 60;
                            const answered = call.status === 'answered';
                            
                            return `
                            <tr>
                                <td class="mono is-strong">${call.caller_id}</td>
                                <td class="mono">${call.destination}</td>
                                <td>${call.agent?.user?.name || 'Unassigned'}</td>
                                <td>${call.queue?.name || 'N/A'}</td>
                                <td>
                                    <span class="status-tag ${answered ? 'tone-ok' : 'tone-wait'}">
                                        <span class="lamp ${answered ? 'lamp--green' : 'lamp--amber'}" aria-hidden="true"></span>
                                        ${call.status}
                                    </span>
                                </td>
                                <td class="mono">${minutes}:${seconds.toString().padStart(2, '0')}</td>
                                <td>
                                    <div class="actions-cell">
                                    ${answered ? `
                                    <button type="button" onclick="hangupCall('${call.unique_id}')" class="btn btn--danger btn--tiny">Hangup</button>
                                    <button type="button" onclick="transferCall('${call.unique_id}')" class="btn btn--ghost btn--tiny">Transfer</button>
                                    ` : ''}
                                    </div>
                                </td>
                            </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            `;
        } catch (error) {
            console.error('Error fetching calls:', error);
            document.getElementById('calls-table').innerHTML = '<p class="danger-text">Error loading calls</p>';
        }
    }

    async function hangupCall(uniqueId) {
        if (!confirm('Are you sure you want to hangup this call?')) return;
        
        try {
            const response = await fetch('/api/calls/hangup', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin',
                body: JSON.stringify({ unique_id: uniqueId })
            });
            
            if (response.ok) {
                refreshCalls();
            } else {
                alert('Failed to hangup call');
            }
        } catch (error) {
            console.error('Error hanging up call:', error);
            alert('Error hanging up call');
        }
    }

    function transferCall(uniqueId) {
        const extension = prompt('Enter extension to transfer to:');
        if (!extension) return;
        
        // Transfer call logic here
        alert('Transfer functionality will be implemented');
    }

    // Initial load
    refreshCalls();

    // Auto-refresh every 3 seconds
    setInterval(refreshCalls, 3000);
</script>
@endpush
