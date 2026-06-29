@extends('layouts.app')

@section('content')

@php
$isIntern = auth()->user()->role->name == 'Intern';
@endphp

<div class="space-y-8">


<div>
    <h1 class="text-5xl font-bold text-white">
        Dashboard
    </h1>

    <p class="text-slate-400 mt-2">
        Welcome back, {{ auth()->user()->name }}
    </p>
</div>





<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6">

    <div class="bg-slate-900 rounded-3xl p-7 border border-slate-800">
        <p class="text-slate-400">
            Total Tasks
        </p>

        <h2 class="text-5xl font-bold mt-4 text-cyan-400">
            {{ $taskCount }}
        </h2>
    </div>





    <div class="bg-slate-900 rounded-3xl p-7 border border-slate-800">
        <p class="text-slate-400">
            Approved
        </p>

        <h2 class="text-5xl font-bold mt-4 text-green-400">
            {{ $completedTasks }}
        </h2>
    </div>





    <div class="bg-slate-900 rounded-3xl p-7 border border-slate-800">
        <p class="text-slate-400">
            Pending
        </p>

        <h2 class="text-5xl font-bold mt-4 text-yellow-400">
            {{ $pendingTasks }}
        </h2>
    </div>





    <div class="bg-slate-900 rounded-3xl p-7 border border-slate-800">
        <p class="text-slate-400">
            Rejected
        </p>

        <h2 class="text-5xl font-bold mt-4 text-red-400">
            {{ $rejectedTasks }}
        </h2>
    </div>





    <div class="bg-slate-900 rounded-3xl p-7 border border-slate-800">
        <p class="text-slate-400">
            Worklogs
        </p>

        <h2 class="text-5xl font-bold mt-4 text-purple-400">
            {{ $worklogCount }}
        </h2>
    </div>

</div>









<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

    <div class="xl:col-span-2 bg-slate-900 rounded-3xl p-8 border border-slate-800">

        <h2 class="text-2xl font-semibold mb-8">
            Activity Overview
        </h2>

        <canvas id="lineChart"></canvas>

    </div>





    <div class="bg-slate-900 rounded-3xl p-8 border border-slate-800">

        <h2 class="text-2xl font-semibold mb-8">
            Task Distribution
        </h2>

        <canvas id="pieChart"></canvas>

    </div>

</div>









<div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

    <div class="bg-slate-900 rounded-3xl p-8 border border-slate-800">

        <h2 class="text-3xl mb-8">
            Recent Activities
        </h2>

        <div class="space-y-5">

            @forelse($activities as $activity)

<div class="bg-slate-800 rounded-2xl px-5 py-4">

    <div class="flex justify-between items-center">

        <div>

            <p class="font-semibold">

                {{ $activity['icon'] }}

                <div class="flex items-center gap-3">

    <span class="text-2xl">

        {{ $activity['icon'] }}

    </span>

    <span>

        {{ $activity['message'] }}

    </span>

</div>
            </p>

        </div>

        <span class="text-xs text-slate-400">

            {{ \Carbon\Carbon::parse(
                $activity['time']
            )->diffForHumans() }}

        </span>

    </div>

</div>

@empty

<p class="text-slate-400">

    No recent activities

</p>

@endforelse

        </div>

    </div>









    @if(!$isIntern)

    <div class="bg-slate-900 rounded-3xl p-8 border border-slate-800">

        <h2 class="text-3xl mb-8">

            Recent Interns

        </h2>

        <div class="space-y-5">

            @forelse($recentInterns as $intern)

                <div class="bg-slate-800 rounded-2xl px-5 py-4">

                    <div class="flex justify-between items-center">

                        <div>

                            <p class="font-semibold text-lg">

                                {{ $intern->name }}

                            </p>

                            <p class="text-slate-400 text-sm">

                                {{ $intern->email }}

                            </p>

                        </div>

                        <div class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center font-bold">

                            {{ strtoupper(substr($intern->name,0,1)) }}

                        </div>

                    </div>

                </div>

            @empty

                <p class="text-slate-400">

                    No interns found

                </p>

            @endforelse

        </div>

    </div>

    @endif

</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const lineCtx = document.getElementById('lineChart');

new Chart(lineCtx, {

    type: 'bar',

    data: {

        labels: [

            'Tasks',
            'Approved',
            'Pending',
            'Rejected',
            'Worklogs'

        ],

        datasets: [{

            label: 'Performance Overview',

            data: [

                {{ $taskCount }},
                {{ $completedTasks }},
                {{ $pendingTasks }},
                {{ $rejectedTasks }},
                {{ $worklogCount }}

            ],

            backgroundColor: [

                '#06b6d4',
                '#22c55e',
                '#eab308',
                '#ef4444',
                '#a855f7'

            ],

            borderRadius: 12

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: false

            }

        }

    }

});





const pieCtx = document.getElementById('pieChart');

new Chart(pieCtx, {

    type: 'doughnut',

    data: {

        labels: [

            'Approved',
            'Pending',
            'Rejected'

        ],

        datasets: [{

            data: [

                {{ $completedTasks }},
                {{ $pendingTasks }},
                {{ $rejectedTasks }}

            ],

            backgroundColor: [

                '#22c55e',
                '#facc15',
                '#ef4444'

            ],

            borderWidth: 0

        }]

    },

    options: {

        responsive: true,

        cutout: '70%'

    }

});

</script>

@endsection
