<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPAMAST SSG | Student Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        :root {
            --forest: #003B20;
            --forest-light: #075C35;
            --orange: #FF6B00;
            --gold: #FFD34E;
            --cream: #FFF9EF;
            --black: #111111;
            --light-orange: #FFC078;
            --white: #FFFFFF;
            --muted: #777064;
            --border: #EFE3D2;
        }

        body {
            background: var(--cream);
            color: var(--black);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            background: linear-gradient(180deg, var(--forest), #002B17);
            color: var(--white);
            padding: 28px 18px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 5px 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand h2 {
            font-size: 21px;
            color: var(--gold);
            margin-bottom: 7px;
            font-weight: 800;
        }

        .brand p {
            color: rgba(255,249,239,.7);
            font-size: 11px;
            letter-spacing: .5px;
        }

        .nav-title {
            color: var(--light-orange);
            font-size: 10px;
            text-transform: uppercase;
            margin: 30px 12px 13px;
            letter-spacing: 1.8px;
            font-weight: 800;
        }

        .nav-link {
            display: block;
            color: rgba(255,255,255,.8);
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--forest-light);
            color: var(--gold);
            border-left: 3px solid var(--orange);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 20px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 9px;
            background: rgba(255,255,255,.08);
            color: var(--white);
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .logout-button:hover {
            background: var(--orange);
            border-color: var(--orange);
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
            color: var(--forest);
            font-weight: 800;
        }

        .topbar p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .student-label {
            background: #FFF0DD;
            border: 1px solid #F7D2A9;
            padding: 11px 17px;
            border-radius: 30px;
            color: var(--forest);
            font-size: 12px;
            font-weight: 800;
        }

        .welcome-line {
            width: 48px;
            height: 4px;
            background: var(--orange);
            border-radius: 10px;
            margin-top: 13px;
        }

        /* CARDS */

        .profile-card,
        .content-card {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid var(--border);
            box-shadow: 0 5px 18px rgba(0,59,32,.045);
        }

        .section-heading {
            margin-bottom: 21px;
            font-size: 18px;
            color: var(--forest);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-heading::before {
            content: "";
            width: 4px;
            height: 21px;
            background: var(--orange);
            border-radius: 5px;
        }

        /* PROFILE */

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .profile-item {
            padding: 16px;
            background: var(--cream);
            border: 1px solid #F1E7D8;
            border-radius: 11px;
            min-width: 0;
        }

        .profile-item small {
            display: block;
            color: var(--muted);
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .profile-item strong {
            color: var(--forest);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        /* TABLES */

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #F0E9DF;
            border-radius: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            text-align: left;
            background: #F8F4EC;
            color: var(--forest);
            font-size: 11px;
            font-weight: 800;
            padding: 15px;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #F0E9DF;
            font-size: 12px;
            color: #575348;
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FFFCF6;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
            background: #FFF0DD;
            color: #A84A00;
            border: 1px solid #F7D2A9;
        }

        .empty {
            text-align: center;
            color: #999184;
            padding: 27px;
            font-size: 13px;
        }

        footer {
            text-align: center;
            color: #999184;
            font-size: 11px;
            padding: 22px 0 5px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .profile-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 25px 20px;
            }
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 18px;
            }

            .nav-title {
                margin-top: 18px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main {
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-card,
            .content-card {
                padding: 19px;
            }
        }

        @media (max-width: 400px) {
            .topbar h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <h2>SPAMAST SSG</h2>
            <p>Event Management System</p>
        </div>

        <p class="nav-title">Student Menu</p>

        <a href="{{ route('dashboard') }}" class="nav-link active">
            🏠 Dashboard
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <div class="topbar">

            <div>
                <h1>Student Dashboard</h1>
                <p>Welcome back, {{ auth()->user()->name }}!</p>
                <div class="welcome-line"></div>
            </div>

            <div class="student-label">
                STUDENT ACCOUNT
            </div>

        </div>

        <!-- STUDENT PROFILE -->

        <section class="profile-card">

            <h2 class="section-heading">My Student Profile</h2>

            @if ($student)

                <div class="profile-grid">

                    <div class="profile-item">
                        <small>Student ID</small>
                        <strong>{{ $student->student_id }}</strong>
                    </div>

                    <div class="profile-item">
                        <small>Full Name</small>
                        <strong>{{ $student->name }}</strong>
                    </div>

                    <div class="profile-item">
                        <small>Email</small>
                        <strong>{{ $student->email }}</strong>
                    </div>

                    <div class="profile-item">
                        <small>Course</small>
                        <strong>{{ $student->course ?? 'Not provided' }}</strong>
                    </div>

                    <div class="profile-item">
                        <small>Year Level</small>
                        <strong>{{ $student->year_level ?? 'Not provided' }}</strong>
                    </div>

                    <div class="profile-item">
                        <small>Contact Number</small>
                        <strong>{{ $student->contact_number ?? 'Not provided' }}</strong>
                    </div>

                </div>

            @else

                <p class="empty">Student profile not found.</p>

            @endif

        </section>

        <!-- AVAILABLE EVENTS -->

        <section class="content-card">

            <h2 class="section-heading">Available Events</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($events as $event)

                            <tr>
                                <td>{{ $event->event_name }}</td>
                                <td>{{ $event->event_date }}</td>
                                <td>{{ $event->start_time ?? 'TBA' }}</td>
                                <td>{{ $event->venue ?? 'TBA' }}</td>
                                <td>
                                    <span class="status">
                                        {{ $event->status }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    No available events.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <!-- ATTENDANCE RECORDS -->

        <section class="content-card">

            <h2 class="section-heading">My Attendance Records</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Status</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Date Recorded</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($attendanceRecords as $record)

                            <tr>
                                <td>
                                    {{ $record->event_name ?? 'Unknown Event' }}
                                </td>

                                <td>
                                    <span class="status">
                                        {{ $record->status }}
                                    </span>
                                </td>

                                <td>{{ $record->time_in ?? 'N/A' }}</td>
                                <td>{{ $record->time_out ?? 'N/A' }}</td>
                                <td>{{ $record->created_at }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    No attendance records available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <!-- SANCTIONS -->

        <section class="content-card">

            <h2 class="section-heading">My Sanctions</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Sanction Type</th>
                            <th>Reason</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($sanctions as $sanction)

                            <tr>
                                <td>{{ $sanction->event_name }}</td>
                                <td>{{ $sanction->sanction_type }}</td>
                                <td>{{ $sanction->reason ?? 'N/A' }}</td>
                                <td>{{ $sanction->sanction_date ?? 'N/A' }}</td>

                                <td>
                                    <span class="status">
                                        {{ $sanction->status }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    No sanction records available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <footer>
            SPAMAST Supreme Student Government | Event Management System
        </footer>

    </main>

</div>

</body>
</html>
