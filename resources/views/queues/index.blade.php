@extends('layouts.app')

@section('title', 'Queues')
@section('page-title', 'Queue Management')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="micro-label">Inbound</span>
            <h2>Call Queues</h2>
        </div>
        <button type="button" class="btn btn--key btn--tiny">+ Add Queue</button>
    </div>
    <div class="panel-body">
        <div class="queue-stack" id="queues-list">
            <p class="muted wait">Loading queues...</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function loadQueues() {
        try {
            const response = await fetch('/api/dashboard/queues', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            
            if (!response.ok) throw new Error('Failed to fetch');
            
            const queues = await response.json();
            
            document.getElementById('queues-list').innerHTML = queues.map(queue => {
                const waiting = Number(queue.waiting_calls || 0);
                const current = Number(queue.current_calls || 0);
                const lamp = waiting > 0 ? 'lamp--amber lamp--pulse' : (current > 0 ? 'lamp--red' : 'lamp--green');
                return `
                <section class="panel">
                    <div class="panel-head">
                        <div class="queue-name-block">
                            <span class="micro-label">Asterisk Queue: ${queue.asterisk_queue_name}</span>
                            <h3>${queue.name}</h3>
                        </div>
                        <span class="lamp ${lamp}" aria-hidden="true"></span>
                    </div>
                    <div class="panel-body">
                        <div class="stat-row">
                            <div>
                                <span class="micro-label">Current Calls</span>
                                <strong class="${current > 0 ? 'is-live' : ''}">${queue.current_calls || 0}</strong>
                            </div>
                            <div>
                                <span class="micro-label">Waiting Calls</span>
                                <strong class="${waiting > 0 ? 'is-wait' : ''}">${queue.waiting_calls || 0}</strong>
                            </div>
                            <div>
                                <span class="micro-label">Max Wait Time</span>
                                <strong>${queue.max_wait_time}s</strong>
                            </div>
                        </div>
                        <div class="row-actions mt">
                            <button type="button" class="btn btn--ghost btn--tiny">Edit</button>
                            <button type="button" class="btn btn--danger btn--tiny">Delete</button>
                        </div>
                    </div>
                </section>
            `;
            }).join('');
        } catch (error) {
            console.error('Error loading queues:', error);
        }
    }

    loadQueues();
    setInterval(loadQueues, 10000); // Refresh every 10 seconds
</script>
@endpush
