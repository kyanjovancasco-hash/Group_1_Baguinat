@extends('layouts.app')

@section('title', 'Add New User')

@section('content')
<div class="head">
    <div>
        <h1>Add New User</h1>
        <p>Create an account and assign its system role.</p>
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

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter full name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter email address"
                required
            >
        </div>

        <div class="form-group">
            <label for="role_id">User Role</label>
            <select name="role_id" id="role_id" required>
                <option value="">Select a role</option>

                @foreach($roles as $role)
                    <option
                        value="{{ $role->id }}"
                        {{ old('role_id') == $role->id ? 'selected' : '' }}
                    >
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimum 8 characters"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Re-enter password"
                required
            >
        </div>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn">
                Create Account
            </button>

            <a href="{{ route('users.index') }}" class="btn ghost">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
