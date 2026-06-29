<?php

namespace App\Http\Controllers;

use App\Models\WorkLog;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkLogController extends Controller
{





    public function index(Request $request)
{
    $query = \App\Models\WorkLog::with('user');

    if ($request->filled('name')) {

        $query->whereHas('user', function ($q) use ($request) {

            $q->where(
                'name',
                'like',
                '%' . $request->name . '%'
            );

        });

    }

    $worklogs = $query
        ->latest()
        ->get();

    return view(
        'worklogs.index',
        compact('worklogs')
    );
}


    public function store(
        Request $request
    )
    {

        WorkLog::create([

            'intern_id'=>

                Auth::id(),




            'date'=>

                $request->date,




            'hours'=>

                $request->hours,




            'work_done'=>

                $request->work_done,




            'status'=>

                'Pending'

        ]);








        return back();

    }














    public function edit(
        WorkLog $worklog
    )
    {

        return view(

            'worklogs.edit',

            compact(

                'worklog'

            )

        );

    }














    public function update(
        Request $request,
        WorkLog $worklog
    )
    {

        $worklog->update([

            'date'=>

                $request->date,




            'hours'=>

                $request->hours,




            'work_done'=>

                $request->work_done

        ]);








        return redirect()->route(

            'worklogs.index'

        );

    }














    public function approve(
        WorkLog $worklog
    )
    {

        $worklog->update([

            'status'=>'Approved'

        ]);








        return back();

    }














    public function reject(
        WorkLog $worklog
    )
    {

        $worklog->update([

            'status'=>'Rejected'

        ]);








        return back();

    }


}