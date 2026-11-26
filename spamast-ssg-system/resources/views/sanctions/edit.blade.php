
@extends('layouts.app')

@section('title', 'Edit Sanction')

@section('content')
    <div class="head">
        <div>
            <h1>Edit Sanction Record</h1>
            <p>Update the student, event, and applicable sanction details.</p>
        </div>

        <a class="btn ghost" href="{{ route('sanctions.index') }}">
            &larr; Back to Sanctions
        </a>
    </div>

    <div class="card form-card">

        @if ($errors->any())
            <div class="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sanctions.update', $sanction) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="student_id">Student ID *</label>
                <input
                    type="text"
                    id="student_id"
                    name="student_id"
                    value="{{ old('student_id', $sanction->student_id) }}"
                    required
                    maxlength="50"
                >
                @error('student_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="student_name">Student Name *</label>
                <input
                    type="text"
                    id="student_name"
                    name="student_name"
                    value="{{ old('student_name', $sanction->student_name) }}"
                    required
                    maxlength="255"
                >
                @error('student_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="event_name">Event Name *</label>
                <input
                    type="text"
                    id="event_name"
                    name="event_name"
                    value="{{ old('event_name', $sanction->event_name) }}"
                    required
                    maxlength="255"
                >
                @error('event_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="sanction_type">Applicable Sanction *</label>
                <select id="sanction_type" name="sanction_type" required>
                    @foreach (['Warning', 'Community Service', 'Written Explanation', 'Other'] as $type)
                        <option
                            value="{{ $type }}"
                            @selected(old('sanction_type', $sanction->sanction_type) === $type)
                        >
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('sanction_type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="reason">Reason / Violation</label>
                <textarea
                    id="reason"
                    name="reason"
                    rows="4"
                >{{ old('reason', $sanction->reason) }}</textarea>
                @error('reason')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="sanction_date">Sanction Date</label>
                <input
                    type="date"
                    id="sanction_date"
                    name="sanction_date"
                    value="{{ old('sanction_date', $sanction->sanction_date?->format('Y-m-d')) }}"
                >
                @error('sanction_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="pending" @selected(old('status', $sanction->status) === 'pending')>
                        Pending
                    </option>

                    <option value="in_progress" @selected(old('status', $sanction->status) === 'in_progress')>
                        In Progress
                    </option>

                    <option value="completed" @selected(old('status', $sanction->status) === 'completed')>
                        Completed
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <button type="submit" class="btn">
                    Update Sanction
                </button>

                <a href="{{ route('sanctions.index') }}" class="btn ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
