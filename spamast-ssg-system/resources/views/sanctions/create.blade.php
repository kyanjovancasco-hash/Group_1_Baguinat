
@extends('layouts.app')

@section('title', 'Add Sanction')

@section('content')
    <div class="head">
        <div>
            <h1>Add Sanction Record</h1>
            <p>Enter the student, event, and applicable sanction details.</p>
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

        <form action="{{ route('sanctions.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="student_id">Student ID *</label>
                <input
                    type="text"
                    id="student_id"
                    name="student_id"
                    value="{{ old('student_id') }}"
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
                    value="{{ old('student_name') }}"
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
                    value="{{ old('event_name') }}"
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
                    <option value="">Select a sanction</option>

                    <option value="Warning" @selected(old('sanction_type') === 'Warning')>
                        Warning
                    </option>

                    <option value="Community Service" @selected(old('sanction_type') === 'Community Service')>
                        Community Service
                    </option>

                    <option value="Written Explanation" @selected(old('sanction_type') === 'Written Explanation')>
                        Written Explanation
                    </option>

                    <option value="Other" @selected(old('sanction_type') === 'Other')>
                        Other
                    </option>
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
                >{{ old('reason') }}</textarea>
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
                    value="{{ old('sanction_date') }}"
                >
                @error('sanction_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="pending" @selected(old('status', 'pending') === 'pending')>
                        Pending
                    </option>

                    <option value="in_progress" @selected(old('status') === 'in_progress')>
                        In Progress
                    </option>

                    <option value="completed" @selected(old('status') === 'completed')>
                        Completed
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <button type="submit" class="btn">
                    Save Sanction
                </button>

                <a href="{{ route('sanctions.index') }}" class="btn ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
