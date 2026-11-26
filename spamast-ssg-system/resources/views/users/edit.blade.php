@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="head">
    <div>
        <h1>Edit User Account</h1>
        <p>Update account information and assigned role.</p>
    </div>

    <a href="{{ route('users.index') }}" class="btn ghost">
        &larr; Back to Users
    </a>
</div>

<div class="card form-card">
    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="role_id">User Role</label>
            <select name="role_id" id="role_id" required>
                @foreach($roles as $role)
                    <option
                        value="{{ $role->id }}"
                        {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}
                    >
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <p style="margin-top:12px; color:#64748b;">
            Note: This form updates the user's name, email, and role.
            The existing password will remain unchanged.
        </p>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn">
                Save Changes
            </button>

            <a href="{{ route('users.index') }}" class="btn ghost">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
