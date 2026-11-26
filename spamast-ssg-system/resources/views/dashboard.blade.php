@extends('layouts.app')

@section('title', 'SPAMAST SSG | Dashboard')

@section('content')

<style>
    :root {
        --dash-forest: #003B20;
        --dash-orange: #FF6B00;
        --dash-gold: #FFD34E;
        --dash-cream: #FFF9EF;
        --dash-black: #111111;
        --dash-light-orange: #FFC078;
    }

    .dashboard-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 32px;
        flex-wrap: wrap;
    }

    .dashboard-topbar h1 {
        color: var(--dash-forest);
        font-size: 28px;
        font-weight: 800;
    }

    .dashboard-topbar p {
        color: #77736B;
        font-size: 13px;
        margin-top: 7px;
    }

    .admin-label {
        background: var(--dash-forest);
        padding: 11px 18px;
        border-radius: 30px;
        color: var(--dash-gold);
        font-size: 13px;
        font-weight: bold;
        border: 1px solid var(--dash-gold);
        box-shadow: 0 4px 12px rgba(0,59,32,.12);
    }

    .section-heading {
        margin-bottom: 18px;
        font-size: 18px;
        font-weight: 700;
        color: var(--dash-forest);
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        position: relative;
        background: white;
        padding: 24px;
        border-radius: 13px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid var(--dash-orange);
        box-shadow: 0 5px 16px rgba(0,59,32,.06);
        transition: transform .2s, box-shadow .2s;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 9px 22px rgba(0,59,32,.11);
    }

    .stat-card h3 {
        color: #77736B;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .stat-card .number {
        font-size: 32px;
        font-weight: 800;
        color: var(--dash-forest);
    }

    .stat-card .description {
        color: #999187;
        font-size: 12px;
        margin-top: 9px;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 75px;
        height: 75px;
        right: -22px;
        bottom: -25px;
        border-radius: 50%;
        background: rgba(255,192,120,.20);
    }

    .content-card {
        background: white;
        border-radius: 13px;
        padding: 24px;
        margin-bottom: 25px;
        border: 1px solid #F0D8B9;
        border-top: 4px solid var(--dash-forest);
        box-shadow: 0 5px 16px rgba(0,59,32,.05);
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .content-card table {
        width: 100%;
        min-width: 500px;
        border-collapse: collapse;
    }

    .content-card th,
    .content-card td {
        padding: 14px 15px;
        text-align: left;
        border-bottom: 1px solid #F0E5D7;
    }

    .content-card th {
        background: var(--dash-forest);
        color: var(--dash-gold);
        font-size: 12px;
        font-weight: 700;
    }

    .content-card td {
        color: var(--dash-black);
        font-size: 13px;
    }

    .content-card tbody tr {
        transition: background .2s;
    }

    .content-card tbody tr:hover {
        background: #FFF3E3;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        background: #FFF0D9;
        color: var(--dash-forest);
        border: 1px solid var(--dash-light-orange);
    }

    .dashboard-footer {
        text-align: center;
        color: #999187;
        font-size: 12px;
        padding: 20px 0;
    }

    @media (max-width: 900px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 650px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .dashboard-topbar h1 {
            font-size: 23px;
        }

        .content-card {
            padding: 16px;
        }
    }
</style>

<div class="dashboard-topbar">
    <div>
        <h1>Dashboard Overview</h1>
        <p>Welcome! Here's your SSG management summary.</p>
    </div>

    <div class="admin-label">
        {{ $roleName ?? 'Administrator' }}
    </div>
</div>

<h2 class="section-heading">System Statistics</h2>

<section class="stats">

    <div class="stat-card">
        <h3>Total Students</h3>
        <div class="number">{{ $totalStudents }}</div>
        <p class="description">Registered student profiles</p>
    </div>

    <div class="stat-card">
        <h3>Total Events</h3>
        <div class="number">{{ $totalEvents }}</div>
        <p class="description">All registered events</p>
    </div>

    <div class="stat-card">
        <h3>Attendance Records</h3>
        <div class="number">{{ $totalAttendance }}</div>
        <p class="description">Recorded attendance entries</p>
    </div>

    <div class="stat-card">
        <h3>Attendance Rate</h3>
        <div class="number">{{ $attendanceRate }}%</div>
        <p class="description">Present and late attendance</p>
    </div>

    <div class="stat-card">
        <h3>Total Sanctions</h3>
        <div class="number">{{ $totalSanctions }}</div>
        <p class="description">Recorded sanction entries</p>
    </div>

</section>

<section class="content-card">

    <h2 class="section-heading">Upcoming Events</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Event Date</th>
                    <th>Venue</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($upcomingEvents as $event)
                    <tr>
                        <td>{{ $event->event_name }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                        </td>

                        <td>{{ $event->venue ?? 'Not specified' }}</td>

                        <td>
                            <span class="status">
                                {{ $event->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No upcoming events available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

<section class="content-card">

    <h2 class="section-heading">Recent Attendance</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Event</th>
                    <th>Status</th>
                    <th>Date Recorded</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentAttendance as $attendance)
                    <tr>
                        <td>
                            {{ $attendance->student_name ?? 'Unknown Student' }}
                        </td>

                        <td>
                            {{ $attendance->event_name ?? 'Event no longer available' }}
                        </td>

                        <td>
                            <span class="status">
                                {{ $attendance->status }}
                            </span>
                        </td>

                        <td>
                            {{ $attendance->created_at ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No attendance records available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

<section class="content-card">

    <h2 class="section-heading">Recent Sanctions</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Sanction Type</th>
                    <th>Event</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentSanctions as $sanction)
                    <tr>
                        <td>{{ $sanction->student_name ?? 'N/A' }}</td>

                        <td>{{ $sanction->sanction_type ?? 'N/A' }}</td>

                        <td>{{ $sanction->event_name ?? 'N/A' }}</td>

                        <td>
                            <span class="status">
                                {{ $sanction->status ?? 'N/A' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            No sanction records available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

<footer class="dashboard-footer">
    SPAMAST Supreme Student Government | Event Management System
</footer>

@endsection
