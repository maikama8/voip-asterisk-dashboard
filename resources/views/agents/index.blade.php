@extends('layouts.app')

@section('title', 'Agents')
@section('page-title', 'Agent Management')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="micro-label">Seats</span>
            <h2>All Agents</h2>
        </div>
        <button type="button" class="btn btn--key btn--tiny">+ Add Agent</button>
    </div>
    <div class="panel-body">
        <div class="mgmt-grid" id="agents-grid">
            <p class="muted wait">Loading agents...</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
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
            
            document.getElementById('agents-grid').innerHTML = agents.map(agent => `
                <article class="agent-card" data-status="${agentSeatStatus(agent.status)}">
                    <span class="lamp ${agentLamp(agent.status)}" aria-hidden="true"></span>
                    <div class="row-between">
                        <span class="seat-name">${agent.user.name}</span>
                        <span class="seat-state">${agent.status}</span>
                    </div>
                    <p class="seat-mail">${agent.user.email}</p>
                    <dl class="seat-facts">
                        <div>
                            <dt>Extension</dt>
                            <dd>${agent.extension}</dd>
                        </div>
                        <div>
                            <dt>SIP Peer</dt>
                            <dd>${agent.sip_peer}</dd>
                        </div>
                    </dl>
                    <div class="row-actions">
                        <button type="button" class="btn btn--ghost btn--tiny">Edit</button>
                        <button type="button" class="btn btn--danger btn--tiny">Delete</button>
                    </div>
                </article>
            `).join('');
        } catch (error) {
            console.error('Error loading agents:', error);
        }
    }

    loadAgents();
</script>
@endpush
