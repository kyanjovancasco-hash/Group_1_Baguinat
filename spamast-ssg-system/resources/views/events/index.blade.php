@extends('layouts.app')

@section('title', 'Events Management')

@section('content')

<style>
    .events-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .events-heading h1 {
        color: #003B20;
        font-size: 27px;
        margin-bottom: 7px;
    }

    .events-heading p {
        color: #77736B;
        font-size: 13px;
    }

    .events-card {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid #FF6B00;
        box-shadow: 0 5px 16px rgba(0,59,32,.06);
        overflow-x: auto;
    }

    .events-card h2 {
        color: #003B20;
        font-size: 19px;
        margin-bottom: 20px;
    }

    .events-alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
        background: #E5F3E8;
        color: #003B20;
        border-left: 4px solid #003B20;
    }

    .events-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    #eventsTable {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    #eventsTable th {
        background: #003B20;
        color: #FFD34E;
        padding: 15px 13px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
    }

    #eventsTable td {
        padding: 14px 13px;
        border-bottom: 1px solid #F0E5D7;
        color: #111111;
        font-size: 13px;
    }

    #eventsTable tbody tr:hover {
        background: #FFF3E3;
    }

    .event-name {
        color: #003B20;
        font-weight: 700;
    }

    .event-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #FFF0D9;
        border: 1px solid #FFC078;
        color: #003B20;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .event-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .event-actions form {
        margin: 0;
    }

    .event-empty {
        text-align: center;
        padding: 30px !important;
        color: #77736B !important;
    }

    .events-pagination {
        margin-top: 22px;
    }

    @media (max-width: 650px) {
        .events-heading h1 {
            font-size: 23px;
        }

        .events-card {
            padding: 17px;
        }
    }
</style>

<div class="events-heading">
    <div>
        <h1>Events Management</h1>
        <p>Organize, monitor, and manage SSG activities.</p>
    </div>

    <a href="{{ route('events.create') }}" class="btn">
        + Add New Event
    </a>
</div>

<div class="events-card">

    <h2>Event Records</h2>

    @if(session('success'))
        <div class="events-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="events-table-wrapper">
        <table id="eventsTable">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Event Date</th>
                    <th>Venue</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td>
                            <strong class="event-name">
                                {{ $event->event_name }}
                            </strong>
                        </td>

                        <td>
                            {{ $event->event_date->format('M d, Y') }}
                        </td>

                        <td>
                            {{ $event->venue ?? 'Not specified' }}
                        </td>

                        <td>
                            <span class="event-status">
                                {{ ucfirst($event->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="event-actions">

                                <a class="btn small ghost"
                                   href="{{ route('events.show', $event->id) }}">
                                    View
                                </a>

                                <a class="btn small ghost"
                                   href="{{ route('events.edit', $event->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('events.destroy', $event->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this event?');">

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
                        <td colspan="5" class="event-empty">
                            No events available yet. Click Add New Event to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="events-pagination">
        {{ $events->links() }}
    </div>

</div>

@endsection
