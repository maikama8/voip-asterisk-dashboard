@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stack">
    <div class="summary" aria-label="Floor summary">
        <div class="meter">
            <span class="lamp lamp--red lamp--pulse" aria-hidden="true"></span>
            <p class="meter-value wait" id="active-calls">...</p>
            <span class="meter-label">Active calls <small>live</small></span>
        </div>
        <div class="meter">
            <span class="lamp lamp--amber lamp--pulse" aria-hidden="true"></span>
            <p class="meter-value wait" id="waiting-calls">...</p>
            <span class="meter-label">Waiting calls <small>queue</small></span>
        </div>
        <div class="meter">
            <span class="lamp lamp--green" aria-hidden="true"></span>
            <p class="meter-value wait" id="online-agents">...</p>
            <span class="meter-label">Online agents <small>ready</small></span>
        </div>
        <div class="meter">
            <span class="lamp lamp--brass" aria-hidden="true"></span>
            <p class="meter-value wait" id="total-calls">...</p>
            <span class="meter-label">Total today <small>calls</small></span>
        </div>
    </div>

    <div class="floor-grid">
        <section class="panel" aria-labelledby="agents-heading">
            <div class="panel-head">
                <div>
                    <span class="micro-label">Live state</span>
                    <h2 id="agents-heading">Agents Status</h2>
                </div>
            </div>
            <div id="agents-list" class="agent-grid" role="list">
                <p class="muted wait">Loading agents...</p>
            </div>
        </section>

        <section class="panel" aria-labelledby="calls-heading">
            <div class="panel-head">
                <div>
                    <span class="micro-label">Channel</span>
                    <h2 id="calls-heading">Active Calls</h2>
                </div>
            </div>
            <div id="calls-list" class="roster">
                <p class="muted wait">Loading calls...</p>
            </div>
        </section>
    </div>

    <div class="tick">
        <span id="last-update">Last updated: <span class="tick-time">Never</span></span>
        <span>Auto-refresh <strong>Every 5s</strong></span>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let lastUpdateTime = null;

    function updateLastUpdateTime() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString();
        document.getElementById('last-update').innerHTML = `Last updated: <span class="tick-time">${timeStr}</span>`;
    }

    function agentSeatStatus(status) {
        if (status === 'online') return 'available';
        if (status === 'busy') return 'on-call';
        if (status === 'paused') return 'break';
        return 'offline';
    }

    function agentLamp(status) {
        if (status === 'online') return 'lamp--green';
        if (status === 'busy') return 'lamp--red lamp--pulse';
        if (status === 'paused') return 'lamp--amber';
        return 'lamp--off';
    }

    async function fetchStats() {
        try {
            const response = await fetch('/api/dashboard/stats', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch stats');
            
            const data = await response.json();
            
            document.getElementById('active-calls').textContent = data.active_calls;
            document.getElementById('waiting-calls').textContent = data.waiting_calls;
            document.getElementById('online-agents').textContent = data.online_agents;
            document.getElementById('total-calls').textContent = data.total_calls_today;
            document.getElementById('active-calls').classList.remove('wait');
            document.getElementById('waiting-calls').classList.remove('wait');
            document.getElementById('online-agents').classList.remove('wait');
            document.getElementById('total-calls').classList.remove('wait');
            
            updateLastUpdateTime();
        } catch (error) {
            console.error('Error fetching stats:', error);
        }
    }

    async function fetchActiveCalls() {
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
            
            const callsList = document.getElementById('calls-list');
            callsList.innerHTML = calls.length > 0 ? calls.map(call => `
                <div class="waiter ${call.status === 'answered' ? 'waiter--live' : 'waiter--wait'}">
                    <span class="lamp ${call.status === 'answered' ? 'lamp--green' : 'lamp--amber'}" aria-hidden="true"></span>
                    <span class="waiter-num">${call.caller_id} → ${call.destination}</span>
                    <span class="waiter-time">${call.status} · ${call.agent?.user?.name || 'Unassigned'}</span>
                </div>
            `).join('') : '<div class="idle-plate"><span class="lamp lamp--off" aria-hidden="true"></span><div><span class="idle-title">No active calls</span></div></div>';
        } catch (error) {
            console.error('Error fetching calls:', error);
        }
    }

    async function fetchAgents() {
        try {
            const response = await fetch('/api/dashboard/agents', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch agents');
            
            const agents = await response.json();
            
            const agentsList = document.getElementById('agents-list');
            agentsList.innerHTML = agents.length > 0 ? agents.map(agent => `
                <article class="seat" role="listitem" data-status="${agentSeatStatus(agent.status)}">
                    <span class="lamp ${agentLamp(agent.status)}" aria-hidden="true"></span>
                    <span class="seat-name">${agent.user.name}</span>
                    <span class="seat-ext">${agent.extension}</span>
                    <span class="seat-state">${agent.status}</span>
                </article>
            `).join('') : '<div class="idle-plate"><span class="lamp lamp--off" aria-hidden="true"></span><div><span class="idle-title">No agents</span></div></div>';
        } catch (error) {
            console.error('Error fetching agents:', error);
        }
    }

    // Initial fetch
    fetchStats();
    fetchActiveCalls();
    fetchAgents();

    // Auto-refresh every 5 seconds
    setInterval(() => {
        fetchStats();
        fetchActiveCalls();
        fetchAgents();
    }, 5000);
</script>
@endpush
