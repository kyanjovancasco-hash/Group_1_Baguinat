@extends('layouts.app')

@section('title', 'Users Management')

@section('content')

<style>
    .users-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .users-heading h1 {
        color: #003B20;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .users-heading p {
        color: #77736B;
        font-size: 13px;
    }

    .users-card {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid #FF6B00;
        box-shadow: 0 5px 16px rgba(0,59,32,.06);
        overflow-x: auto;
    }

    .users-card h2 {
        color: #003B20;
        font-size: 19px;
        margin-bottom: 20px;
    }

    .users-alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
        border-left: 4px solid #FF6B00;
        background: #FFF0D9;
        color: #684000;
    }

    .users-alert.success {
        background: #E5F3E8;
        border-left-color: #003B20;
        color: #003B20;
    }

    .users-filters {
        margin-bottom: 20px;
    }

    .users-filters input {
        max-width: 350px;
        background: #FFF9EF;
        border: 1px solid #F0D8B9;
        border-radius: 8px;
        padding: 12px 14px;
    }

    .users-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    #usersTable {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    #usersTable th {
        background: #003B20;
        color: #FFD34E;
        padding: 15px 13px;
        text-align: left;
        font-size: 12px;
    }

    #usersTable td {
        padding: 14px 13px;
        border-bottom: 1px solid #F0E5D7;
        color: #111111;
        font-size: 13px;
    }

    #usersTable tbody tr:hover {
        background: #FFF3E3;
    }

    .user-name {
        color: #003B20;
        font-weight: 700;
    }

    .user-role {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #FFF0D9;
        border: 1px solid #FFC078;
        color: #003B20;
        font-size: 11px;
        font-weight: bold;
    }

    .user-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-actions form {
        margin: 0;
    }

    .user-empty {
        text-align: center;
        padding: 30px !important;
        color: #77736B !important;
    }

    .users-pagination {
        margin-top: 22px;
    }

    .users-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .users-pagination a,
    .users-pagination span[aria-current="page"] span {
        color: #003B20;
    }

    @media (max-width: 650px) {
        .users-heading h1 {
            font-size: 23px;
        }

        .users-card {
            padding: 17px;
        }

        .users-filters input {
            max-width: 100%;
        }
    }
</style>

<div class="users-heading">
    <div>
        <h1>Users Management</h1>
        <p>Manage system accounts and assigned roles.</p>
    </div>

    <a href="{{ route('users.create') }}" class="btn">
        + Add New User
    </a>
</div>

<div class="users-card">

    <h2>User Records</h2>

    @if(session('success'))
        <div class="users-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="users-alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="users-filters">
        <input
            type="text"
            id="userSearch"
            placeholder="Search name, email, or role..."
        >
    </div>

    <div class="users-table-wrapper">
        <table id="usersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>

                        <td>
                            <strong class="user-name">
                                {{ $user->name }}
                            </strong>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="user-role">
                                {{ ucfirst($user->roleRelation?->name ?? $user->role ?? 'Unassigned') }}
                            </span>
                        </td>

                        <td>
                            <div class="user-actions">

                                <a
                                    href="{{ route('users.edit', $user->id) }}"
                                    class="btn small ghost"
                                >
                                    Edit
                                </a>

                                @if($user->id !== auth()->id())
                                    <form
                                        action="{{ route('users.destroy', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this user?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn small danger"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="user-empty">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="users-pagination">
        {{ $users->links() }}
    </div>

</div>

<script>
    document.getElementById('userSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();

        document.querySelectorAll('#usersTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(search)
                ? ''
                : 'none';
        });
    });
</script>

@endsection
