<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{





    public function index()
    {

        $user =
            Auth::user();








        if(
            $user->role->name=='Intern'
        )
        {

            $tasks =

                Task::with(

                    'intern'

                )

                ->where(

                    'intern_id',

                    $user->id

                )

                ->latest()

                ->get();

        }
        else
        {

            $tasks =

                Task::with(

                    'intern'

                )

                ->latest()

                ->get();

        }









        $interns =

            User::whereHas(

                'role',

                fn($q)=>$q->where(

                    'name',

                    'Intern'

                )

            )->get();










        return view(

            'tasks.index',

            compact(

                'tasks',

                'interns'

            )

        );

    }














    public function store(
        Request $request
    )
    {

        $request->validate([

            'title'=>'required',

            'intern_id'=>'required',

            'deadline'=>'required'

        ]);










        $intern = User::find(

            $request->intern_id

        );










        if(!$intern)
        {

            return back()->with(

                'error',

                'Intern not found.'

            );

        }












        Task::create([

            'title'=>

                $request->title,




            'intern_id'=>

                $intern->id,




            /*
            old database compatibility
            */

            'due_date'=>

                $request->deadline,




            /*
            new field
            */

            'deadline'=>

                $request->deadline,




            /*
            old database compatibility
            */

            'priority'=>

                'Medium',




            'status'=>

                'Pending'

        ]);












        return back()->with(

            'success',

            'Task assigned successfully.'

        );

    }















    public function submit(
        Request $request,
        Task $task
    )
    {

        $file =
            $task->submission_file;









        if(
            $request->hasFile(
                'file'
            )
        )
        {

            $file =

                $request->file(
                    'file'
                )

                ->store(

                    'task_files',

                    'public'

                );

        }












        $task->update([

            'work_description'=>

                $request->work_description,




            'problem_report'=>

                $request->problem_report,




            'submission_file'=>

                $file,




            'status'=>

                'Submitted'

        ]);











        return back();

    }














    public function approve(
        Task $task
    )
    {

        $task->update([

            'status'=>'Approved'

        ]);


        return back();

    }














    public function reject(
        Task $task
    )
    {

        $task->update([

            'status'=>'Rejected'

        ]);


        return back();

    }














    public function feedback(
        Request $request,
        Task $task
    )
    {

        $task->update([

            'feedback'=>

                $request->feedback

        ]);


        return back();

    }


}