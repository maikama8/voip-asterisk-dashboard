@extends('layouts.app')

@section('title', 'Call History')
@section('page-title', 'Call History')

@section('content')
<div class="stack">
    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Search</span>
                <h2>Filter Calls</h2>
            </div>
            <button type="button" onclick="loadCalls()" class="btn btn--key btn--tiny">Refresh</button>
        </div>
        <div class="panel-body">
            <div class="filters">
                <div class="field">
                    <label class="field-label" for="date-from">Date From</label>
                    <input type="date" id="date-from" class="control">
                </div>
                <div class="field">
                    <label class="field-label" for="date-to">Date To</label>
                    <input type="date" id="date-to" class="control">
                </div>
                <div class="field">
                    <label class="field-label" for="status-filter">Status</label>
                    <select id="status-filter" class="control">
                        <option value="">All</option>
                        <option value="answered">Answered</option>
                        <option value="ringing">Ringing</option>
                        <option value="missed">Missed</option>
                    </select>
                </div>
                <div class="field">
                    <label class="field-label" for="agent-filter">Agent</label>
                    <select id="agent-filter" class="control">
                        <option value="">All Agents</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Log</span>
                <h2>Call Records</h2>
            </div>
        </div>
        <div class="log-wrap">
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
                <tbody id="calls-table">
                    <tr>
                        <td colspan="6" class="muted">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function historyTone(status) {
        if (status === 'answered') return { tone: 'tone-ok', lamp: 'lamp--green' };
        if (status === 'ringing') return { tone: 'tone-wait', lamp: 'lamp--amber' };
        return { tone: 'tone-live', lamp: 'lamp--red' };
    }

    async function loadCalls() {
        try {
            const response = await fetch('/api/reports/call-history', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch');
            
            const calls = await response.json();
            
            document.getElementById('calls-table').innerHTML = calls.length > 0 ? calls.map(call => {
                const duration = call.duration ? `${Math.floor(call.duration / 60)}:${String(call.duration % 60).padStart(2, '0')}` : '-';
                const startTime = new Date(call.start_time).toLocaleString();
                const mark = historyTone(call.status);
                
                return `
                    <tr>
                        <td class="mono">${startTime}</td>
                        <td class="mono is-strong">${call.caller_id}</td>
                        <td class="mono">${call.destination}</td>
                        <td>${call.agent?.user?.name || 'Unassigned'}</td>
                        <td class="mono">${duration}</td>
                        <td>
                            <span class="status-tag ${mark.tone}">
                                <span class="lamp ${mark.lamp}" aria-hidden="true"></span>
                                ${call.status}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('') : '<tr><td colspan="6" class="muted">No calls found</td></tr>';
        } catch (error) {
            console.error('Error loading calls:', error);
            document.getElementById('calls-table').innerHTML = '<tr><td colspan="6" class="danger-text">Error loading calls</td></tr>';
        }
    }

    async function loadAgents() {
        try {
            const response = await fetch('/api/dashboard/agents', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch');
            
            const agents = await response.json();
            const select = document.getElementById('agent-filter');
            
            agents.forEach(agent => {
                const option = document.createElement('option');
                option.value = agent.id;
                option.textContent = agent.user.name;
                select.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading agents:', error);
        }
    }

    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    document.getElementById('date-from').value = weekAgo;
    document.getElementById('date-to').value = today;

    loadCalls();
    loadAgents();
</script>
@endpush
