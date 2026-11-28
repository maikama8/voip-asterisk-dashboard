<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VoIP Dashboard</title>
    @include('partials.switchboard-styles')
</head>
<body>
    <div class="gate">
        <div class="gate-card">
            <div class="brand">
                <div class="brand-jack" aria-hidden="true"><span></span></div>
                <div>
                    <span class="brand-kicker">Asterisk PBX</span>
                    <h1 class="brand-title">VoIP Call Center</h1>
                </div>
            </div>

            <section class="panel">
                <div class="panel-head">
                    <div>
                        <span class="micro-label">Operator</span>
                        <h2>VoIP Dashboard Login</h2>
                    </div>
                    <span class="lamp lamp--brass" aria-hidden="true"></span>
                </div>
                <div class="panel-body">
                    @if($errors->any())
                        <div class="notice notice--bad mb">
                            <span class="notice-title">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="form-stack">
                        @csrf
                        <div class="field">
                            <label class="field-label" for="email">Email</label>
                            <input id="email" type="email" name="email" required
                                   class="control"
                                   value="{{ old('email') }}">
                        </div>

                        <div class="field">
                            <label class="field-label" for="password">Password</label>
                            <input id="password" type="password" name="password" required
                                   class="control">
                        </div>

                        <button type="submit" class="btn btn--key btn--full">
                            Login
                        </button>
                    </form>

                    <div class="demo-plate">
                        <strong>Demo Credentials</strong>
                        <div>Admin: admin@voip.local / password</div>
                        <div>Agent: john@voip.local / password</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
