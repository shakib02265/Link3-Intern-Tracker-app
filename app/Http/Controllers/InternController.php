<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Task;
use App\Models\WorkLog;
use App\Models\Attendance;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Barryvdh\DomPDF\Facade\Pdf;

class InternController extends Controller
{








    public function index()
    {

        $interns =
            User::with('role')
            ->whereHas(
                'role',
                fn($q) =>
                $q->where(
                    'name',
                    'Intern'
                )
            )
            ->latest()
            ->get();





        return view(
            'interns.index',
            compact(
                'interns'
            )
        );
    }









    public function create()
    {

        return view(
            'interns.create'
        );
    }









    public function store(
        Request $request
    )
    {

        $role =
            Role::where(
                'name',
                'Intern'
            )->first();





        User::create([

            'name' =>
            $request->name,

            'email' =>
            $request->email,

            'password' =>
            Hash::make(
                $request->password
            ),

            'role_id' =>
            $role->id

        ]);





        return redirect()
            ->route(
                'interns.index'
            );
    }









    public function show(
        User $intern
    )
    {

        return view(
            'interns.show',
            compact(
                'intern'
            )
        );
    }









    public function edit(
        User $intern
    )
    {

        return view(
            'interns.edit',
            compact(
                'intern'
            )
        );
    }









    public function update(
        Request $request,
        User $intern
    )
    {

        $intern->update([

            'name' =>
            $request->name,

            'email' =>
            $request->email

        ]);





        return redirect()
            ->route(
                'interns.index'
            );
    }









    public function destroy(
        User $intern
    )
    {

        $intern->delete();





        return back();
    }









 public function dashboard()
{

    $user = auth()->user();









    /*
    |--------------------------------------------------------------------------
    | INTERN DASHBOARD
    |--------------------------------------------------------------------------
    */

    if($user->role->name == 'Intern')
    {

        $taskCount = \App\Models\Task::where(


            'intern_id',

            $user->id

        )->count();







        $completedTasks = \App\Models\Task::where(

            'intern_id',

            $user->id

        )->where(

            'status',

            'Approved'

        )->count();







        $pendingTasks = \App\Models\Task::where(

            'intern_id',

            $user->id

        )->where(

            'status',

            'Pending'

        )->count();







        $rejectedTasks = \App\Models\Task::where(

            'intern_id',

            $user->id

        )->where(

            'status',

            'Rejected'

        )->count();







        $worklogCount = \App\Models\WorkLog::where(

            'intern_id',

            $user->id

        )->count();







        $recentWorklogs = \App\Models\WorkLog::with('user')

            ->where(

                'intern_id',

                $user->id

            )

            ->latest()

            ->take(5)

            ->get();







        $recentInterns = collect();



$activities = collect();



// Assigned Tasks
foreach(
    \App\Models\Task::where(
        'intern_id',
        $user->id
    )
    ->latest()
    ->take(5)
    ->get()
as $task)
{
    $activities->push([

        'icon' => '📋',

        'message' =>
            'New Task Assigned: '
            .$task->title,

        'time' => $task->created_at

    ]);
}



// Submitted Tasks
foreach(
    \App\Models\Task::where(
        'intern_id',
        $user->id
    )
    ->whereNotNull(
        'work_description'
    )
    ->latest()
    ->take(5)
    ->get()
as $task)
{
    $activities->push([

        'icon' => '📤',

        'message' =>
            'Task Submitted: '
            .$task->title,

        'time' =>
            $task->updated_at

    ]);
}



// Approved Tasks
foreach(
    \App\Models\Task::where(
        'intern_id',
        $user->id
    )
    ->where(
        'status',
        'Approved'
    )
    ->latest()
    ->take(5)
    ->get()
as $task)
{
    $activities->push([

        'icon' => '✅',

        'message' =>
            'Task Approved: '
            .$task->title,

        'time' =>
            $task->updated_at

    ]);
}



// Rejected Tasks
foreach(
    \App\Models\Task::where(
        'intern_id',
        $user->id
    )
    ->where(
        'status',
        'Rejected'
    )
    ->latest()
    ->take(5)
    ->get()
as $task)
{
    $activities->push([

        'icon' => '❌',

        'message' =>
            'Task Rejected: '
            .$task->title,

        'time' =>
            $task->updated_at

    ]);
}



// Worklogs
foreach(
    $recentWorklogs
as $worklog)
{
    $activities->push([

        'icon' => '📝',

        'message' =>
            'Worklog Submitted',

        'time' =>
            $worklog->created_at

    ]);
}



$activities = $activities
    ->sortByDesc('time')
    ->take(10);



        return view(

            'dashboard',

            compact(

                'taskCount',

                'completedTasks',

                'pendingTasks',

                'rejectedTasks',

                'worklogCount',

                'recentWorklogs',

                'recentInterns',

                'activities'

            )

        );

    }














    /*
    |--------------------------------------------------------------------------
    | ADMIN + SUPERVISOR DASHBOARD
    |--------------------------------------------------------------------------
    */

    $internCount = \App\Models\User::whereHas(

        'role',

        function($q){

            $q->where(

                'name',

                'Intern'

            );

        }

    )->count();







    $attendanceCount = \App\Models\Attendance::count();







    $worklogCount = \App\Models\WorkLog::count();







    $taskCount = \App\Models\Task::count();







    $completedTasks = \App\Models\Task::where(

        'status',

        'Approved'

    )->count();







    $pendingTasks = \App\Models\Task::where(

        'status',

        'Pending'

    )->count();







    $rejectedTasks = \App\Models\Task::where(

        'status',

        'Rejected'

    )->count();







    $recentInterns = \App\Models\User::whereHas(

        'role',

        function($q){

            $q->where(

                'name',

                'Intern'

            );

        }

    )

    ->latest()

    ->take(5)

    ->get();







    $recentWorklogs = \App\Models\WorkLog::with('user')

        ->latest()

        ->take(5)

        ->get();


$activities = collect();



// Attendance
foreach(
    \App\Models\Attendance::with('user')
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
    \App\Models\WorkLog::with('user')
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
    \App\Models\Task::with('intern')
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






    return view(

        'dashboard',

        compact(

            'internCount',

            'attendanceCount',

            'worklogCount',

            'taskCount',

            'completedTasks',

            'pendingTasks',

            'rejectedTasks',

            'recentInterns',

            'recentWorklogs',

            'activities'

        )

    );

}

   public function certificate()
{

    $user = auth()->user();








    $approvedTasks = \App\Models\Task::where(

        'intern_id',

        $user->id

    )

    ->where(

        'status',

        'Approved'

    )

    ->count();








    $startDate = $user->created_at;








    $endDate = now();








    $duration = $startDate->diffInMonths($endDate);








    return view(

        'certificate',

        compact(

            'approvedTasks',

            'startDate',

            'endDate',

            'duration',

            'user'

        )

    );

}

public function certificateRequests()
{

    $users = User::where(

        'certificate_requested',

        true

    )->get();




    return view(

        'certificate-requests',

        compact('users')

    );

}









public function approveCertificate(User $user)
{

    $user->update([

        'certificate_approved' => true

    ]);




    return back()->with(

        'success',

        'Certificate approved.'

    );

}

public function downloadCertificate()
{

    $user = auth()->user();








    if(!$user->certificate_approved)
    {

        return back()->with(

            'error',

            'Certificate not approved yet.'

        );

    }








    $pdf = Pdf::loadView(

        'certificate-pdf',

        [

            'user' => $user

        ]

    );








    return $pdf->download(

        'certificate.pdf'

    );

}
}