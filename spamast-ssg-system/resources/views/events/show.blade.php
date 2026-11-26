
@extends('attendance.layout')

@section('title', 'Event Details')

@section('content')
    <div class="head">
        <h1>Event Details</h1>

        <div class="actions">
            <a href="{{ route('events.edit', $event->id) }}" class="btn">
                Edit Event
            </a>

            <a href="{{ route('events.index') }}" class="btn ghost">
                &larr; Back
            </a>
        </div>
    </div>

    <div class="card">
        <div style="margin-bottom: 24px;">
            <span class="badge
                {{ $event->status === 'ongoing' ? 'present' : ($event->status === 'upcoming' ? 'late' : 'absent') }}">
                {{ ucfirst($event->status) }}
            </span>

            <h2 style="color: #1e2a5e; margin-top: 12px;">
                {{ $event->event_name }}
            </h2>

            <p style="color: #64748b; margin-top: 8px;">
                {{ $event->description ?: 'No description provided.' }}
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <small style="color: #64748b;">EVENT DATE</small>
                <p style="font-weight: 600; margin-top: 6px;">
                    {{ $event->event_date->format('F d, Y') }}
                </p>
            </div>

            <div>
                <small style="color: #64748b;">START TIME</small>
                <p style="font-weight: 600; margin-top: 6px;">
                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('h:i A') : 'Not specified' }}
                </p>
            </div>

            <div>
                <small style="color: #64748b;">END TIME</small>
                <p style="font-weight: 600; margin-top: 6px;">
                    {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('h:i A') : 'Not specified' }}
                </p>
            </div>

            <div>
                <small style="color: #64748b;">VENUE</small>
                <p style="font-weight: 600; margin-top: 6px;">
                    {{ $event->venue ?: 'Not specified' }}
                </p>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 24px 0;">

        <div style="color: #64748b; font-size: 13px;">
            <p>Created: {{ $event->created_at->format('M d, Y h:i A') }}</p>
            <p style="margin-top: 6px;">
                Last Updated: {{ $event->updated_at->format('M d, Y h:i A') }}
            </p>
        </div>
    </div>
@endsection
