<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VoIP Dashboard')</title>
    @include('partials.switchboard-styles')
</head>
<body>
    <div class="app">
        <header class="topbar">
            <div class="brand">
                <div class="brand-jack" aria-hidden="true"><span></span></div>
                <div>
                    <span class="brand-kicker">Asterisk PBX</span>
                    <h1 class="brand-title">VoIP Call Center</h1>
                </div>
            </div>
            <div class="topbar-meta">
                <div class="topbar-block">
                    <span class="micro-label">Shift date</span>
                    <span class="topbar-value" id="date-label">—</span>
                </div>
                <div class="topbar-block">
                    <span class="micro-label">Local time</span>
                    <span class="clock" id="current-time">00:00:00</span>
                </div>
                <div class="link-status">
                    <span class="lamp lamp--brass" aria-hidden="true"></span>
                    <span class="link-copy">
                        <span class="micro-label">{{ ucfirst(auth()->user()->role) }}</span>
                        <strong class="name">{{ auth()->user()->name }}</strong>
                    </span>
                </div>
            </div>
        </header>

        <nav class="station-nav" aria-label="Station">
            <a href="{{ route('dashboard') }}" class="station-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'supervisor')
            <a href="{{ route('reports.index') }}" class="station-link {{ request()->routeIs('reports.*') ? 'is-active' : '' }}">
                Reports
            </a>

            <a href="{{ route('calls.index') }}" class="station-link {{ request()->routeIs('calls.*') ? 'is-active' : '' }}">
                Call History
            </a>
            @endif

            @if(auth()->user()->role === 'admin')
            <a href="{{ route('agents.index') }}" class="station-link {{ request()->routeIs('agents.*') ? 'is-active' : '' }}">
                Agents
            </a>

            <a href="{{ route('queues.index') }}" class="station-link {{ request()->routeIs('queues.*') ? 'is-active' : '' }}">
                Queues
            </a>

            <a href="{{ route('users.index') }}" class="station-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                Users
            </a>
            @endif

            <span class="nav-spacer"></span>

            <a href="{{ route('settings') }}" class="station-link {{ request()->routeIs('settings') ? 'is-active' : '' }}">
                Settings
            </a>

            <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                @csrf
                <button type="submit" class="station-link">
                    Logout
                </button>
            </form>
        </nav>

        <div class="page-head">
            <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
            @hasSection('page-description')
                <p class="page-desc">@yield('page-description')</p>
            @endif
        </div>

        <main class="page">
            @yield('content')
        </main>

        <footer class="app-footer">
            <div class="legend" aria-label="Lamp legend">
                <span class="legend-item"><span class="lamp lamp--amber" aria-hidden="true"></span>Waiting / paused</span>
                <span class="legend-item"><span class="lamp lamp--red" aria-hidden="true"></span>Busy / alert</span>
                <span class="legend-item"><span class="lamp lamp--green" aria-hidden="true"></span>Online / answered</span>
                <span class="legend-item"><span class="lamp lamp--off" aria-hidden="true"></span>Offline</span>
            </div>
        </footer>
    </div>

    <script>
        function pad2(value) {
            return value < 10 ? '0' + value : String(value);
        }

        function updateTime() {
            const now = new Date();
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const dateEl = document.getElementById('date-label');
            const clockEl = document.getElementById('current-time');
            if (dateEl) {
                dateEl.textContent = days[now.getDay()] + ' ' + pad2(now.getDate()) + ' ' + months[now.getMonth()];
            }
            if (clockEl) {
                clockEl.textContent = pad2(now.getHours()) + ':' + pad2(now.getMinutes()) + ':' + pad2(now.getSeconds());
            }
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>

    @stack('scripts')
</body>
</html>
