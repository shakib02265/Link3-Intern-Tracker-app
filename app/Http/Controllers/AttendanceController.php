<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();

        // Intern only sees own attendance
        if ($user->role->name == 'Intern') {

            $attendances = Attendance::with('user')
                ->where('intern_id', $user->id)
                ->latest()
                ->get();
        }

        // Admin / Supervisor / HR
        else {

            $query = Attendance::with('user');

            if ($request->filled('name')) {

                $query->whereHas('user', function ($q) use ($request) {

                    $q->where(
                        'name',
                        'like',
                        '%' . $request->name . '%'
                    );
                });
            }

            if ($request->filled('date')) {

                $query->whereDate(
                    'date',
                    $request->date
                );
            }

            $attendances = $query
                ->latest()
                ->get();
        }

        return view(
            'attendance.index',
            compact('attendances')
        );
    }









    public function checkIn()
    {

        // Prevent multiple check-ins same day
        $alreadyCheckedIn = Attendance::where(
            'intern_id',
            Auth::id()
        )
            ->whereDate(
                'date',
                now()->toDateString()
            )
            ->exists();

        if ($alreadyCheckedIn) {

            return back()->with(
                'error',
                'You already checked in today.'
            );
        }

        Attendance::create([

            'intern_id' => Auth::id(),

            'date' => now()->toDateString(),

            'check_in' => now()->format('H:i:s'),

            'status' => 'Present'
        ]);

        return back()->with(
            'success',
            'Checked in successfully.'
        );
    }









    public function checkOut()
    {

        $attendance = Attendance::where(
            'intern_id',
            Auth::id()
        )
            ->whereDate(
                'date',
                now()->toDateString()
            )
            ->latest()
            ->first();

        if ($attendance) {

            $attendance->update([

                'check_out' => now()->format('H:i:s')

            ]);

            return back()->with(
                'success',
                'Checked out successfully.'
            );
        }

        return back()->with(
            'error',
            'No check-in found for today.'
        );
    }
}