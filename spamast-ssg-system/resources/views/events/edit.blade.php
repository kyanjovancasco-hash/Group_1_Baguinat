
@extends('attendance.layout')

@section('title', 'Edit Event')

@section('content')
    <div class="head">
        <h1>Edit Event</h1>
        <a href="{{ route('events.index') }}" class="btn ghost">
            &larr; Back to Events
        </a>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('events.update', $event->id) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="event_name">Event Name *</label>
                <input
                    type="text"
                    id="event_name"
                    name="event_name"
                    value="{{ old('event_name', $event->event_name) }}"
                    required
                >
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                >{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="field">
                <label for="event_date">Event Date *</label>
                <input
                    type="date"
                    id="event_date"
                    name="event_date"
                    value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}"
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
                        value="{{ old('start_time', $event->start_time ? substr($event->start_time, 0, 5) : '') }}"
                    >
                </div>

                <div class="field">
                    <label for="end_time">End Time</label>
                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time', $event->end_time ? substr($event->end_time, 0, 5) : '') }}"
                    >
                </div>
            </div>

            <div class="field">
                <label for="venue">Venue</label>
                <input
                    type="text"
                    id="venue"
                    name="venue"
                    value="{{ old('venue', $event->venue) }}"
                >
            </div>

            <div class="field">
                <label for="status">Event Status *</label>
                <select id="status" name="status" required>
                    <option value="upcoming" {{ old('status', $event->status) == 'upcoming' ? 'selected' : '' }}>
                        Upcoming
                    </option>
                    <option value="ongoing" {{ old('status', $event->status) == 'ongoing' ? 'selected' : '' }}>
                        Ongoing
                    </option>
                    <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                    <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn">
                    Update Event
                </button>

                <a href="{{ route('events.index') }}" class="btn ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
