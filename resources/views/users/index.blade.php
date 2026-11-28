@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="micro-label">Access</span>
            <h2>All Users</h2>
        </div>
        <button type="button" class="btn btn--key btn--tiny">+ Add User</button>
    </div>

    <div class="log-wrap">
        <table class="log">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\User::all() as $user)
                <tr>
                    <td class="is-strong">{{ $user->name }}</td>
                    <td class="mono">{{ $user->email }}</td>
                    <td>
                        <span class="status-tag {{ $user->role === 'admin' ? 'tone-brass' : ($user->role === 'supervisor' ? 'tone-wait' : 'tone-ok') }}">
                            <span class="lamp {{ $user->role === 'admin' ? 'lamp--brass' : ($user->role === 'supervisor' ? 'lamp--amber' : 'lamp--green') }}" aria-hidden="true"></span>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="mono">{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="actions-cell">
                            <button type="button" class="btn btn--ghost btn--tiny">Edit</button>
                            @if($user->id !== auth()->id())
                            <button type="button" class="btn btn--danger btn--tiny">Delete</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
