@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<div class="stack">
    <section class="panel">
        <div class="panel-head">
            <div>
                <span class="micro-label">Link</span>
                <h2>Asterisk AMI Connection Status</h2>
            </div>
            <button type="button" onclick="checkConnection()" class="btn btn--key btn--tiny">Check Connection</button>
        </div>
        <div class="panel-body">
            <div id="connection-status" class="notice notice--wait">
                <div class="notice-row">
                    <span class="spin" aria-hidden="true"></span>
                    <span>Checking connection...</span>
                </div>
            </div>
        </div>
    </section>

    <div class="split">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <span class="micro-label">AMI</span>
                    <h2>Asterisk AMI Configuration</h2>
                </div>
            </div>
            <div class="panel-body">
                <form id="ami-config-form" class="form-stack">
                    <div class="field">
                        <label class="field-label" for="ami-host">AMI Host</label>
                        <input type="text" id="ami-host" name="host" value="{{ config('asterisk.ami.host') }}"
                               class="control"
                               placeholder="127.0.0.1">
                        <p class="hint">IP address or hostname of your Asterisk server</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="ami-port">AMI Port</label>
                        <input type="number" id="ami-port" name="port" value="{{ config('asterisk.ami.port') }}"
                               class="control"
                               placeholder="5038">
                        <p class="hint">Default AMI port is 5038</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="ami-username">AMI Username</label>
                        <input type="text" id="ami-username" name="username" value="{{ config('asterisk.ami.username') }}"
                               class="control"
                               placeholder="admin">
                        <p class="hint">Username configured in manager.conf</p>
                    </div>

                    <div class="field">
                        <label class="field-label" for="ami-secret">AMI Secret</label>
                        <input type="password" id="ami-secret" name="secret" value="{{ config('asterisk.ami.secret') }}"
                               class="control"
                               placeholder="secret">
                        <p class="hint">Password configured in manager.conf</p>
                    </div>

                    <div class="row-actions">
                        <button type="button" onclick="testConnection()" class="btn btn--go">
                            Test Connection
                        </button>
                        <button type="submit" class="btn btn--key">
                            Save Settings
                        </button>
                    </div>
                </form>

                <div id="test-result" class="notice is-hidden mt"></div>
            </div>
        </section>

        <div class="stack">
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <span class="micro-label">Host</span>
                        <h2>System Information</h2>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="sys-list">
                        <div class="sys-row">
                            <span>Laravel</span>
                            <strong>{{ app()->version() }}</strong>
                        </div>
                        <div class="sys-row">
                            <span>PHP</span>
                            <strong>{{ PHP_VERSION }}</strong>
                        </div>
                        <div class="sys-row">
                            <span>Database</span>
                            <strong>{{ config('database.default') }}</strong>
                        </div>
                        <div class="sys-row">
                            <span>Environment</span>
                            <strong>{{ app()->environment() }}</strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div>
                        <span class="micro-label">Tools</span>
                        <h2>Quick Actions</h2>
                    </div>
                </div>
                <div class="panel-body form-stack">
                    <button type="button" onclick="clearCache()" class="btn btn--ghost btn--full">Clear Cache</button>
                    <button type="button" onclick="window.location.reload()" class="btn btn--ghost btn--full">Reload Page</button>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Check connection status on page load
    window.addEventListener('load', checkConnection);

    async function checkConnection() {
        const statusDiv = document.getElementById('connection-status');
        statusDiv.className = 'notice notice--wait';
        statusDiv.innerHTML = `
            <div class="notice-row">
                <span class="spin" aria-hidden="true"></span>
                <span>Checking connection...</span>
            </div>
        `;

        try {
            const response = await fetch('/api/settings/connection-status', {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (data.connected) {
                statusDiv.className = 'notice notice--ok';
                statusDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--green lamp--pulse" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">Connected to Asterisk</span>
                            <p class="mono">${data.host}:${data.port}</p>
                            ${data.info ? `
                                <p>Version: ${data.info.version || 'Unknown'}</p>
                                ${data.info.uptime ? `<p>Uptime: ${data.info.uptime}</p>` : ''}
                            ` : ''}
                        </div>
                    </div>
                `;
            } else {
                statusDiv.className = 'notice notice--bad';
                statusDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--red" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">Not Connected</span>
                            <p class="mono">${data.host}:${data.port}</p>
                            <p>${data.message || 'Unable to connect to Asterisk AMI'}</p>
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error checking connection:', error);
            statusDiv.className = 'notice notice--bad';
            statusDiv.innerHTML = `
                <div class="notice-row">
                    <span class="lamp lamp--red" aria-hidden="true"></span>
                    <div>
                        <span class="notice-title">Error</span>
                        <p>Failed to check connection status</p>
                    </div>
                </div>
            `;
        }
    }

    async function testConnection() {
        const resultDiv = document.getElementById('test-result');
        const formData = new FormData(document.getElementById('ami-config-form'));
        
        resultDiv.className = 'notice notice--wait mt';
        resultDiv.innerHTML = `
            <div class="notice-row">
                <span class="spin" aria-hidden="true"></span>
                <span>Testing connection...</span>
            </div>
        `;

        try {
            const response = await fetch('/api/settings/test-connection', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                resultDiv.className = 'notice notice--ok mt';
                                resultDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--green" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">${data.message}</span>
                            ${data.info ? `
                                <p>Asterisk Version: ${data.info.version || 'Unknown'}</p>
                                ${data.info.uptime ? `<p>Uptime: ${data.info.uptime}</p>` : ''}
                            ` : ''}
                        </div>
                    </div>
                `;
                checkConnection();
            } else {
                resultDiv.className = 'notice notice--bad mt';
                                resultDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--red" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">Connection Failed</span>
                            <p>${data.message}</p>
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error testing connection:', error);
            resultDiv.className = 'notice notice--bad mt';
                        resultDiv.innerHTML = `
                <div class="notice-row">
                    <span class="lamp lamp--red" aria-hidden="true"></span>
                    <div>
                        <span class="notice-title">Error</span>
                        <p>Failed to test connection</p>
                    </div>
                </div>
            `;
        }
    }

    document.getElementById('ami-config-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const resultDiv = document.getElementById('test-result');
        const formData = new FormData(this);
        
        resultDiv.className = 'notice notice--wait mt';
        resultDiv.innerHTML = `
            <div class="notice-row">
                <span class="spin" aria-hidden="true"></span>
                <span>Saving settings...</span>
            </div>
        `;

        try {
            const response = await fetch('/api/settings/save-connection', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                resultDiv.className = 'notice notice--ok mt';
                                resultDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--green" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">${data.message}</span>
                            <p>Page will reload in 2 seconds...</p>
                        </div>
                    </div>
                `;
                setTimeout(() => window.location.reload(), 2000);
            } else {
                resultDiv.className = 'notice notice--bad mt';
                                resultDiv.innerHTML = `
                    <div class="notice-row">
                        <span class="lamp lamp--red" aria-hidden="true"></span>
                        <div>
                            <span class="notice-title">Save Failed</span>
                            <p>${data.message}</p>
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error saving settings:', error);
            resultDiv.className = 'notice notice--bad mt';
                        resultDiv.innerHTML = `
                <div class="notice-row">
                    <span class="lamp lamp--red" aria-hidden="true"></span>
                    <div>
                        <span class="notice-title">Error</span>
                        <p>Failed to save settings</p>
                    </div>
                </div>
            `;
        }
    });

    function clearCache() {
        alert('Cache clearing requires server-side action. Please run: php artisan cache:clear');
    }
</script>
@endpush
