@extends('layouts.app')

@section('title', 'Attendance Records')

@section('content')

<style>
    .attendance-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .attendance-heading h1 {
        color: #003B20;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .attendance-heading p {
        color: #77736B;
        font-size: 13px;
    }

    .attendance-card {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid #FF6B00;
        box-shadow: 0 5px 16px rgba(0,59,32,.06);
    }

    .attendance-card h2 {
        color: #003B20;
        font-size: 19px;
        margin-bottom: 20px;
    }

    .attendance-filters {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .attendance-filters select {
        width: auto;
        min-width: 170px;
        background: #FFF9EF;
        border: 1px solid #F0D8B9;
        border-radius: 8px;
        padding: 11px 13px;
    }

    .attendance-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    #attendanceTable {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    #attendanceTable th {
        background: #003B20;
        color: #FFD34E;
        padding: 15px 13px;
        text-align: left;
        font-size: 12px;
    }

    #attendanceTable td {
        padding: 14px 13px;
        border-bottom: 1px solid #F0E5D7;
        color: #111111;
        font-size: 13px;
    }

    #attendanceTable tbody tr:hover {
        background: #FFF3E3;
    }

    #attendanceTable td small {
        display: block;
        color: #888176;
        margin-top: 5px;
        font-size: 11px;
    }

    .attendance-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
        background: #FFF0D9;
        color: #003B20;
        border: 1px solid #FFC078;
    }

    .attendance-status.present {
        background: #D9F2DF;
        border-color: #A7D9B3;
        color: #166534;
    }

    .attendance-status.absent {
        background: #FEE2E2;
        border-color: #FECACA;
        color: #991B1B;
    }

    .attendance-status.late {
        background: #FFF0D9;
        border-color: #FFC078;
        color: #854D0E;
    }

    .attendance-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .attendance-actions form {
        margin: 0;
    }

    .attendance-empty {
        text-align: center;
        padding: 30px !important;
        color: #77736B !important;
    }

    .attendance-pagination {
        margin-top: 22px;
    }

    @media (max-width: 650px) {
        .attendance-heading h1 {
            font-size: 23px;
        }

        .attendance-card {
            padding: 17px;
        }

        .attendance-filters {
            flex-direction: column;
            align-items: stretch;
        }

        .attendance-filters select {
            width: 100%;
        }
    }
</style>

<div class="attendance-heading">
    <div>
        <h1>Attendance Records</h1>
        <p>Monitor and manage student event attendance.</p>
    </div>

    <a class="btn" href="{{ route('attendance.create') }}">
        + Record Attendance
    </a>
</div>

<div class="attendance-card">

    <h2>Attendance Records</h2>

    <form method="GET"
          action="{{ route('attendance.index') }}"
          class="attendance-filters">

        <select name="event_id">
            <option value="">All events</option>

            @foreach ($events as $event)
                <option value="{{ $event->id }}"
                    @selected(request('event_id') == $event->id)>
                    {{ $event->label }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">All statuses</option>

            @foreach ($statuses as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="btn" type="submit">
            Filter
        </button>

        <a class="btn ghost" href="{{ route('attendance.index') }}">
            Reset
        </a>

    </form>

    <div class="attendance-table-wrapper">
        <table id="attendanceTable">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Event</th>
                    <th>Status</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <td>
                            {{ $record->student_name }}
                            <small>{{ $record->student_email }}</small>
                        </td>

                        <td>
                            {{ $record->event_label ?? ('Event #' . $record->event_id) }}
                        </td>

                        <td>
                            <span class="attendance-status {{ strtolower($record->status) }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $record->time_in ? substr($record->time_in, 0, 5) : '—' }}
                        </td>

                        <td>
                            {{ $record->time_out ? substr($record->time_out, 0, 5) : '—' }}
                        </td>

                        <td>
                            <div class="attendance-actions">

                                <a class="btn small ghost"
                                   href="{{ route('attendance.edit', $record->id) }}">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('attendance.destroy', $record->id) }}"
                                      onsubmit="return confirm('Delete this attendance record?');">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn small danger" type="submit">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="attendance-empty">
                            No attendance records yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="attendance-pagination">
        {{ $records->links('pagination::bootstrap-4') }}
    </div>

</div>

@endsection
