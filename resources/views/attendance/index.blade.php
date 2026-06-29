@extends('layouts.app')

@section('content')

<div class="p-12">

    <h1 class="text-6xl font-bold text-white mb-10">

        Attendance

    </h1>






    @if(auth()->user()->role->name=='Intern')

    <div class="flex gap-5 mb-10">

        <form
            action="{{ route('attendance.checkin') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="bg-green-600 px-8 py-4 rounded-xl text-white"
                onclick="return confirm('Check in now?')">

                Check In

            </button>

        </form>






        <form
            action="{{ route('attendance.checkout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="bg-red-600 px-8 py-4 rounded-xl text-white"
                onclick="return confirm('Check out now?')">

                Check Out

            </button>

        </form>

    </div>

    @endif







    @if(auth()->user()->role->name!='Intern')

    <div class="bg-slate-900 rounded-3xl p-6 mb-8">

        <h2 class="text-2xl font-bold text-cyan-400 mb-5">

            Search Attendance

        </h2>

        <form method="GET">

            <div class="grid grid-cols-4 gap-4">

                <input
                    type="text"
                    name="name"
                    value="{{ request('name') }}"
                    placeholder="Search by Name"
                    class="bg-slate-800 p-3 rounded-xl text-white">

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    class="bg-slate-800 p-3 rounded-xl text-white">

                <button
                    type="submit"
                    class="bg-cyan-500 rounded-xl p-3 text-white">

                    Search

                </button>

                <a
                    href="{{ route('attendance.index') }}"
                    class="bg-red-500 rounded-xl p-3 text-center text-white">

                    Reset

                </a>

            </div>

        </form>

    </div>

    @endif








    <div class="bg-slate-900 rounded-3xl p-10 overflow-x-auto">

        <table class="w-full text-white">

            <thead>

                <tr class="text-cyan-400 border-b border-slate-700">

                    <th class="py-4">Name</th>

                    <th>Email</th>

                    <th>Date</th>

                    <th>Check In</th>

                    <th>Check Out</th>

                    <th>Status</th>

                </tr>

            </thead>






            <tbody>

                @forelse($attendances as $attendance)

                <tr class="border-b border-slate-800 h-20">

                    <td>

                        {{ $attendance->user?->name }}

                    </td>





                    <td>

                        {{ $attendance->user?->email }}

                    </td>





                    <td>

                        {{ $attendance->date }}

                    </td>





                    <td>

                        {{ $attendance->check_in }}

                    </td>





                    <td>

                        {{ $attendance->check_out ?? '--' }}

                    </td>





                    <td>

                        <span class="bg-green-700 px-4 py-2 rounded-full">

                            {{ $attendance->status }}

                        </span>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="6"
                        class="text-center py-10 text-slate-400">

                        No attendance records found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection