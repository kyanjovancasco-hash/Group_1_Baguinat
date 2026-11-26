@extends('layouts.app')

@section('title', 'Sanctions Management')

@section('content')

<style>
    .sanctions-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .sanctions-heading h1 {
        color: #003B20;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .sanctions-heading p {
        color: #77736B;
        font-size: 13px;
    }

    .sanctions-card {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid #FF6B00;
        box-shadow: 0 5px 16px rgba(0,59,32,.06);
    }

    .sanctions-alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
        background: #FFF0D9;
        color: #684000;
        border-left: 4px solid #FF6B00;
    }

    .sanctions-alert.success {
        background: #E5F3E8;
        color: #003B20;
        border-left-color: #003B20;
    }

    .sanctions-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    #sanctionsTable {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    #sanctionsTable th {
        background: #003B20;
        color: #FFD34E;
        padding: 15px 13px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
    }

    #sanctionsTable td {
        padding: 14px 13px;
        border-bottom: 1px solid #F0E5D7;
        color: #111111;
        font-size: 13px;
    }

    #sanctionsTable tbody tr:hover {
        background: #FFF3E3;
    }

    .sanction-student {
        color: #003B20;
        font-weight: 700;
    }

    .sanction-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #FFF0D9;
        border: 1px solid #FFC078;
        color: #003B20;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .sanction-status.pending {
        background: #FFF0D9;
        color: #854D0E;
        border-color: #FFC078;
    }

    .sanction-status.in-progress {
        background: #E0F2FE;
        color: #075985;
        border-color: #BAE6FD;
    }

    .sanction-status.completed {
        background: #D9F2DF;
        color: #166534;
        border-color: #A7D9B3;
    }

    .sanction-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .sanction-actions form {
        margin: 0;
    }

    .sanction-delete {
        background: #B42318;
        border-color: #B42318;
        color: #FFFFFF;
    }

    .sanction-delete:hover {
        background: #8F1D14;
        border-color: #8F1D14;
    }

    .sanction-empty {
        text-align: center;
        padding: 30px !important;
        color: #77736B !important;
    }

    .sanctions-pagination {
        margin-top: 22px;
    }

    @media (max-width: 650px) {
        .sanctions-heading h1 {
            font-size: 23px;
        }

        .sanctions-card {
            padding: 17px;
        }
    }
</style>

<div class="sanctions-heading">
    <div>
        <h1>Sanctions Management</h1>
        <p>Manage student sanctions and records.</p>
    </div>

    <a class="btn" href="{{ route('sanctions.create') }}">
        + Add Sanction
    </a>
</div>

@if (session('success'))
    <div class="sanctions-alert success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="sanctions-alert">
        Please check the form for errors.
    </div>
@endif

<div class="sanctions-card">

    <div class="sanctions-table-wrapper">
        <table id="sanctionsTable">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Event</th>
                    <th>Sanction</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sanctions as $sanction)
                    <tr>
                        <td>{{ $sanction->student_id }}</td>

                        <td>
                            <strong class="sanction-student">
                                {{ $sanction->student_name }}
                            </strong>
                        </td>

                        <td>{{ $sanction->event_name }}</td>

                        <td>{{ $sanction->sanction_type }}</td>

                        <td>
                            {{ $sanction->sanction_date?->format('M d, Y') ?? '—' }}
                        </td>

                        <td>
                            <span class="sanction-status {{ str($sanction->status)->replace('_', '-')->lower() }}">
                                {{ str($sanction->status)->replace('_', ' ')->title() }}
                            </span>
                        </td>

                        <td>
                            <div class="sanction-actions">

                                <a class="btn small ghost"
                                   href="{{ route('sanctions.edit', $sanction) }}">
                                    Edit
                                </a>

                                <form action="{{ route('sanctions.destroy', $sanction) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this sanction record?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn small sanction-delete">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="sanction-empty">
                            No sanction records yet. Click "Add Sanction" to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="sanctions-pagination">
        {{ $sanctions->links() }}
    </div>

</div>

@endsection
