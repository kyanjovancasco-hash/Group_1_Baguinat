<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->roleRelation?->name ?? $user->role;

        // STUDENT DASHBOARD
        if ($role === 'student') {

            $student = DB::table('students')
                ->where('email', $user->email)
                ->first();

            $events = DB::table('events')
                ->whereIn('status', ['upcoming', 'ongoing'])
                ->orderBy('event_date')
                ->get();

            $attendanceRecords = DB::table('attendances')
                ->leftJoin('events', 'events.id', '=', 'attendances.event_id')
                ->where('attendances.student_id', $user->id)
                ->select('attendances.*', 'events.event_name')
                ->orderByDesc('attendances.created_at')
                ->get();

            $sanctions = $student
                ? DB::table('sanctions')
                    ->where('student_id', $student->student_id)
                    ->orderByDesc('created_at')
                    ->get()
                : collect();

            return view('student-dashboard', compact(
                'student',
                'events',
                'attendanceRecords',
                'sanctions'
            ));
        }

        // ADMIN, OFFICER AND ADVISER DASHBOARD

        $totalStudents = DB::table('students')->count();

        $totalEvents = DB::table('events')->count();

        $totalAttendance = DB::table('attendances')->count();

        $totalSanctions = DB::table('sanctions')->count();

        // Attendance rate: Present + Late / Total records
        $attendedCount = DB::table('attendances')
            ->whereIn('status', ['present', 'late'])
            ->count();

        $attendanceRate = $totalAttendance > 0
            ? round(($attendedCount / $totalAttendance) * 100, 1)
            : 0;

        // Upcoming events
        $upcomingEvents = DB::table('events')
            ->where('status', 'upcoming')
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->limit(5)
            ->get();

        // Recent attendance with actual event name
        $recentAttendance = DB::table('attendances')
            ->leftJoin('users', 'attendances.student_id', '=', 'users.id')
            ->leftJoin('events', 'attendances.event_id', '=', 'events.id')
            ->select(
                'attendances.*',
                'users.name as student_name',
                'events.event_name'
            )
            ->orderByDesc('attendances.created_at')
            ->limit(5)
            ->get();

        $recentSanctions = DB::table('sanctions')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $roleName = ucfirst($role);

        return view('dashboard', compact(
            'totalStudents',
            'totalEvents',
            'totalAttendance',
            'attendanceRate',
            'totalSanctions',
            'upcomingEvents',
            'recentAttendance',
            'recentSanctions',
            'role',
            'roleName'
        ));
    }
}
