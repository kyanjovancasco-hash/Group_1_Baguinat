<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SPAMAST SSG')</title>

    <style>
        :root {
            --forest: #003B20;
            --forest-light: #075C35;
            --forest-dark: #002B17;
            --orange: #FF6B00;
            --gold: #FFD34E;
            --cream: #FFF9EF;
            --black: #111111;
            --light-orange: #FFC078;
            --white: #FFFFFF;
            --muted: #6B665D;
            --border: #F0D8B9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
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
            width: 250px;
            background: linear-gradient(
                180deg,
                var(--forest),
                var(--forest-dark)
            );
            color: var(--white);
            padding: 28px 18px;
            flex-shrink: 0;
            box-shadow: 4px 0 15px rgba(0, 59, 32, .12);
        }

        .brand {
            padding: 5px 12px 30px;
            border-bottom: 2px solid rgba(255, 211, 78, .35);
        }

        .brand h2 {
            color: var(--gold);
            font-size: 19px;
            margin-bottom: 7px;
        }

        .brand p {
            color: #E7F0E8;
            font-size: 12px;
        }

        .nav-title {
            color: var(--light-orange);
            font-size: 11px;
            text-transform: uppercase;
            margin: 30px 12px 12px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #F4F8F3;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 8px;
            font-size: 14px;
            border-left: 3px solid transparent;
            transition: .2s;
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--forest-light);
            color: var(--gold);
            border-left-color: var(--orange);
        }

        .sidebar-bottom {
            margin-top: 40px;
            border-top: 1px solid rgba(255, 211, 78, .3);
            padding-top: 20px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--orange);
            border-radius: 8px;
            background: var(--orange);
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: .2s;
        }

        .logout-button:hover {
            background: #E65F00;
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
            background: var(--cream);
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .head h1 {
            color: var(--forest);
            font-size: 25px;
        }

        /* CARDS */

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--border);
            border-top: 4px solid var(--orange);
            box-shadow: 0 4px 14px rgba(0, 59, 32, .06);
            overflow-x: auto;
        }

        /* BUTTONS */

        .btn {
            display: inline-block;
            background: var(--forest);
            color: var(--gold);
            padding: 10px 16px;
            border: 1px solid var(--forest);
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn:hover {
            background: var(--orange);
            border-color: var(--orange);
            color: white;
        }

        .btn.ghost {
            background: var(--light-orange);
            border-color: var(--light-orange);
            color: var(--forest);
        }

        .btn.ghost:hover {
            background: var(--gold);
        }

        .btn.danger {
            background: #B42318;
            border-color: #B42318;
            color: white;
        }

        .btn.small {
            padding: 7px 11px;
        }

        /* FILTERS AND FORMS */

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        select,
        input,
        textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--white);
            font-size: 14px;
            color: var(--black);
            outline: none;
            transition: .2s;
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, .12);
        }

        .filters select {
            width: auto;
            min-width: 160px;
        }

        /* TABLES */

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #F0E5D7;
            font-size: 13px;
        }

        th {
            background: var(--forest);
            color: var(--gold);
            font-weight: bold;
        }

        td {
            color: var(--black);
        }

        tbody tr:hover {
            background: #FFF3E3;
        }

        td small {
            display: block;
            color: var(--muted);
            margin-top: 5px;
        }

        /* STATUS BADGES */

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--light-orange);
            color: var(--forest);
            font-size: 12px;
            font-weight: bold;
        }

        .badge.present {
            background: #D9F2DF;
            color: #166534;
        }

        .badge.absent {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* ACTIONS */

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: var(--muted);
        }

        /* FORMS */

        .form-card {
            max-width: 800px;
        }

        .field {
            margin-bottom: 20px;
            flex: 1;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: var(--forest);
        }

        .row {
            display: flex;
            gap: 18px;
        }

        textarea {
            resize: vertical;
        }

        /* ALERTS */

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid var(--orange);
        }

        .alert.warn {
            background: #FFF0D5;
            color: #805000;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px 15px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }

            .filters {
                flex-direction: column;
            }

            .filters select {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $currentRole = auth()->user()->roleRelation?->name ?? auth()->user()->role;
@endphp

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <h2>🏫 SPAMAST SSG</h2>
            <p>Event Management System</p>
        </div>

        <p class="nav-title">Main Menu</p>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span>
            <span>Dashboard</span>
        </a>

        {{-- ADMIN AND OFFICER --}}
        @if(in_array($currentRole, ['admin', 'officer']))
            <a href="{{ route('events.index') }}"
               class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <span class="nav-icon">📅</span>
                <span>Events</span>
            </a>

            <a href="{{ route('attendance.index') }}"
               class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span>
                <span>Attendance</span>
            </a>
        @endif

        {{-- ADMIN ONLY --}}
        @if($currentRole === 'admin')
            <a href="{{ route('sanctions.index') }}"
               class="nav-link {{ request()->routeIs('sanctions.*') ? 'active' : '' }}">
                <span class="nav-icon">⚠️</span>
                <span>Sanctions</span>
            </a>
        @endif

        {{-- ADVISER MONITORING --}}
        @if($currentRole === 'adviser')
            <a href="{{ route('monitoring.events') }}"
               class="nav-link {{ request()->routeIs('monitoring.events') ? 'active' : '' }}">
                <span class="nav-icon">📅</span>
                <span>Monitor Events</span>
            </a>

            <a href="{{ route('monitoring.attendance') }}"
               class="nav-link {{ request()->routeIs('monitoring.attendance') ? 'active' : '' }}">
                <span class="nav-icon">📋</span>
                <span>Monitor Attendance</span>
            </a>

            <a href="{{ route('monitoring.sanctions') }}"
               class="nav-link {{ request()->routeIs('monitoring.sanctions') ? 'active' : '' }}">
                <span class="nav-icon">⚠️</span>
                <span>Monitor Sanctions</span>
            </a>
        @endif

        {{-- STUDENT --}}
        @if($currentRole === 'student')
            <a href="{{ route('dashboard') }}"
               class="nav-link">
                <span class="nav-icon">📚</span>
                <span>My Records</span>
            </a>
        @endif

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="main">
        @yield('content')
    </main>

</div>

</body>
</html>
