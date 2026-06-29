@extends('layouts.app')

@section('content')

<div class="p-10">


<h1 class="text-5xl text-white mb-10">

    Worklogs

</h1>


@if(auth()->user()->role->name != 'Intern')

<div class="bg-slate-900 rounded-3xl p-6 mb-8">

    <form method="GET">

        <div class="flex gap-4">

            <input
                type="text"
                name="name"
                value="{{ request('name') }}"
                placeholder="Search Intern Name..."
                class="flex-1 bg-slate-800 p-3 rounded-xl text-white">

            <button
                type="submit"
                class="bg-cyan-500 px-6 rounded-xl">

                Search

            </button>

            <a
                href="{{ url()->current() }}"
                class="bg-slate-700 px-6 py-3 rounded-xl">

                Reset

            </a>

        </div>

    </form>

</div>

@endif






@if(auth()->user()->role->name=='Intern')

<div class="bg-slate-900 p-8 rounded-3xl mb-10">

<form
    action="{{ route('worklogs.store') }}"
    method="POST"
    class="grid grid-cols-4 gap-5">

@csrf








<input
    type="date"
    name="date"
    required
    class="bg-slate-800 text-white p-4 rounded-xl">








<input
    type="number"
    name="hours"
    required
    placeholder="Hours"
    class="bg-slate-800 text-white p-4 rounded-xl">








<input
    name="work_done"
    required
    placeholder="Work done"
    class="bg-slate-800 text-white p-4 rounded-xl">








<button
    class="bg-cyan-600 rounded-xl">

    Submit

</button>


</form>

</div>

@endif















<div class="bg-slate-900 p-8 rounded-3xl overflow-x-auto">

<table class="w-full text-white">






<thead>

<tr class="text-cyan-400">






@if(auth()->user()->role->name!='Intern')

<th>Name</th>

<th>Email</th>

@endif






<th>Date</th>

<th>Hours</th>

<th>Work</th>

<th>Status</th>

<th>Action</th>


</tr>

</thead>









<tbody>

@foreach($worklogs as $worklog)

<tr class="h-24 border-b border-slate-800">






@if(auth()->user()->role->name!='Intern')

<td>

    {{ $worklog->user?->name }}

</td>





<td>

    {{ $worklog->user?->email }}

</td>

@endif








<td>

    {{ $worklog->date }}

</td>








<td>

    {{ $worklog->hours }}

</td>








<td>

    {{ $worklog->work_done }}

</td>








<td>

    {{ $worklog->status }}

</td>









<td>








@if(auth()->user()->role->name=='Intern')

<a
    href="{{ route('worklogs.edit',$worklog->id) }}"
    class="bg-yellow-500 px-4 py-2 rounded-lg">

    Edit

</a>








@else

<div class="flex gap-3">








<form
    action="{{ route('worklogs.approve',$worklog->id) }}"
    method="POST">

@csrf
@method('PUT')

<button
    type="submit"
    class="bg-green-600 px-4 py-2 rounded-lg">

    Approve

</button>

</form>









<form
    action="{{ route('worklogs.reject',$worklog->id) }}"
    method="POST">

@csrf
@method('PUT')

<button
    type="submit"
    class="bg-red-600 px-4 py-2 rounded-lg">

    Reject

</button>

</form>








</div>

@endif


</td>


</tr>

@endforeach


</tbody>






</table>

</div>


</div>

@endsection