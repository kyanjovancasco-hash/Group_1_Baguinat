
@extends('attendance.layout')

@section('title', 'Create Event')

@section('content')
    <div class="head">
        <h1>Create New Event</h1>
        <a href="{{ route('events.index') }}" class="btn ghost">
            &larr; Back to Events
        </a>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('events.store') }}">
            @csrf

            <div class="field">
                <label for="event_name">Event Name *</label>
                <input
                    type="text"
                    id="event_name"
                    name="event_name"
                    value="{{ old('event_name') }}"
                    placeholder="Enter event name"
                    required
                >
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Enter event description"
                >{{ old('description') }}</textarea>
            </div>

            <div class="field">
                <label for="event_date">Event Date *</label>
                <input
                    type="date"
                    id="event_date"
                    name="event_date"
                    value="{{ old('event_date') }}"
                    required
                >
            </div>

            <div class="row">
                <div class="field">
                    <label for="start_time">Start Time</label>
                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                    >
                </div>

                <div class="field">
                    <label for="end_time">End Time</label>
                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                    >
                </div>
            </div>

            <div class="field">
                <label for="venue">Venue</label>
                <input
                    type="text"
                    id="venue"
                    name="venue"
                    value="{{ old('venue') }}"
                    placeholder="Enter event venue"
                >
            </div>

            <div class="field">
                <label for="status">Event Status *</label>
                <select id="status" name="status" required>
                    <option value="upcoming" {{ old('status', 'upcoming') == 'upcoming' ? 'selected' : '' }}>
                        Upcoming
                    </option>
                    <option value="ongoing" {{ old('status') == 'ongoing' ? 'selected' : '' }}>
                        Ongoing
                    </option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn">
                    Save Event
                </button>

                <a href="{{ route('events.index') }}" class="btn ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
