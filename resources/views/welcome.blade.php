<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>VoIP Call Center</title>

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
                            <span class="micro-label">Station</span>
                            <h2>Operator entrance</h2>
                        </div>
                        <span class="lamp lamp--green" aria-hidden="true"></span>
                    </div>
                    <div class="panel-body">
                        <p class="gate-copy">Live floor for calls, agents, and queues.</p>

                        @if (Route::has('login'))
                            <div class="gate-links">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn--key">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn--key">Log in</a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn--ghost">Register</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>
