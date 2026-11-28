@extends('layouts.app')

@section('page-title', 'Settings')
@section('page-description', 'System configuration')

@section('content')
<div class="stack">
    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">AMI</span>
                <h2>Asterisk AMI Configuration</h2>
            </div>
        </div>
        <div class="panel-body">
            <div class="form-stack">
                <div class="field">
                    <label class="field-label">AMI Host</label>
                    <input type="text" value="{{ config('asterisk.ami.host') }}" class="control" readonly>
                </div>
                <div class="field">
                    <label class="field-label">AMI Port</label>
                    <input type="text" value="{{ config('asterisk.ami.port') }}" class="control" readonly>
                </div>
                <div class="field">
                    <label class="field-label">AMI Username</label>
                    <input type="text" value="{{ config('asterisk.ami.username') }}" class="control" readonly>
                </div>
                <p class="hint">Edit .env file to change these settings</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Station</span>
                <h2>General Settings</h2>
            </div>
        </div>
        <div class="panel-body">
            <p class="muted">Additional settings - Coming soon</p>
        </div>
    </section>
</div>
@endsection
