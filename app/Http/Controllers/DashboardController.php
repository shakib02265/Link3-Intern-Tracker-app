<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\WorkLog;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // INTERN DASHBOARD
        if ($user->role->name == 'Intern')
        {
            $taskCount = Task::where(
                'intern_id',
                $user->id
            )->count();

            $completedTasks = Task::where(
                'intern_id',
                $user->id
            )
            ->where('status', 'Approved')
            ->count();

            $pendingTasks = Task::where(
                'intern_id',
                $user->id
            )
            ->where('status', 'Pending')
            ->count();

            $rejectedTasks = Task::where(
                'intern_id',
                $user->id
            )
            ->where('status', 'Rejected')
            ->count();

            $attendanceCount = Attendance::where(
                'intern_id',
                $user->id
            )->count();

            $worklogCount = WorkLog::where(
                'intern_id',
                $user->id
            )->count();

            $recentWorklogs = WorkLog::latest()
                ->take(5)
                ->get();
                

            return view(
                'dashboard',
                compact(
                    'attendanceCount',
                    'worklogCount',
                    'taskCount',
                    'pendingTasks',
                    'completedTasks',
                    'rejectedTasks',
                    'recentWorklogs'
                )
            );
        }

        // ADMIN / SUPERVISOR DASHBOARD

        $taskCount = Task::count();

        $completedTasks = Task::where(
            'status',
            'Approved'
        )->count();

        $pendingTasks = Task::where(
            'status',
            'Pending'
        )->count();

        $rejectedTasks = Task::where(
            'status',
            'Rejected'
        )->count();

        $attendanceCount = Attendance::count();

        $worklogCount = WorkLog::count();

        $recentWorklogs = WorkLog::with('user')
    ->latest()
    ->take(5)
    ->get();

$activities = collect();



// Attendance
foreach(
    Attendance::with('user')
    ->latest()
    ->take(5)
    ->get()
as $attendance)
{
    $activities->push([

        'icon' => '🟢',

        'message' =>
            ($attendance->user?->name ?? 'Unknown')
            .' checked in',

        'time' => $attendance->created_at

    ]);
}



// Worklogs
foreach(
    WorkLog::with('user')
    ->latest()
    ->take(5)
    ->get()
as $worklog)
{
    $activities->push([

        'icon' => '📝',

        'message' =>
            ($worklog->user?->name ?? 'Unknown')
            .' submitted worklog',

        'time' => $worklog->created_at

    ]);
}



// Tasks
foreach(
    Task::with('intern')
    ->latest()
    ->take(5)
    ->get()
as $task)
{
    $activities->push([

        'icon' => '📋',

        'message' =>
            ($task->intern?->name ?? 'Unknown')
            .' received task: '
            .$task->title,

        'time' => $task->created_at

    ]);
}



$activities = $activities
    ->sortByDesc('time')
    ->take(10);
        $recentInterns = User::whereHas(
            'role',
            fn($q) => $q->where('name', 'Intern')
        )
        ->latest()
        ->take(5)
        ->get();

        return view(
            'dashboard',
            compact(
                'attendanceCount',
                'worklogCount',
                'taskCount',
                'pendingTasks',
                'completedTasks',
                'rejectedTasks',
                'recentWorklogs',
                'recentInterns',
                'activities'
            )
        );
    }
}