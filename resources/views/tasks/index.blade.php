@extends('layouts.app')

@section('content')

<div class="p-10">


<h1 class="text-5xl font-bold text-white mb-10">

    Task Management

</h1>








@if(auth()->user()->role->name!='Intern')

<div class="bg-slate-900 rounded-3xl p-8 mb-10 shadow-xl">

<form
    action="{{ route('tasks.store') }}"
    method="POST"
    class="grid grid-cols-4 gap-5">

@csrf







<input
    name="title"
    required
    placeholder="Task title"
    class="bg-slate-800 text-white px-5 py-4 rounded-2xl">








<input
    type="date"
    name="deadline"
    required
    class="bg-slate-800 text-white px-5 py-4 rounded-2xl">








<select
    name="intern_id"
    class="bg-slate-800 text-white px-5 py-4 rounded-2xl">

@foreach($interns as $intern)

<option value="{{ $intern->id }}">

    {{ $intern->name }}

</option>

@endforeach

</select>








<button
    class="bg-cyan-600 text-white rounded-2xl">

    Assign Task

</button>

</form>

</div>

@endif















<div class="bg-slate-900 rounded-3xl p-8 shadow-xl overflow-x-auto">

<table class="w-full text-white">






<thead>

<tr class="text-cyan-400 border-b border-slate-700">






@if(auth()->user()->role->name!='Intern')

<th class="py-5 px-4">

    Intern

</th>

<th class="py-5 px-4">

    Email

</th>

@endif





<th class="py-5 px-4">Task</th>

<th class="py-5 px-4">Status</th>

<th class="py-5 px-4">Report</th>

<th class="py-5 px-4">Problem</th>

<th class="py-5 px-4">File</th>

<th class="py-5 px-4">Actions</th>


</tr>

</thead>









<tbody>

@foreach($tasks as $task)

<tr class="border-b border-slate-800">






@if(auth()->user()->role->name!='Intern')

<td class="px-4 py-8">

    {{ $task->intern?->name ?? 'Unknown' }}

</td>





<td class="px-4">

    {{ $task->intern?->email ?? '--' }}

</td>

@endif







<td class="px-4">

    {{ $task->title }}

</td>








<td class="px-4">

    {{ $task->status }}

</td>









@if(auth()->user()->role->name=='Intern')

<td colspan="4">


<form
    action="{{ route('tasks.submit',$task->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-3">

@csrf







<textarea
    name="work_description"
    class="w-full bg-slate-800 text-white p-3 rounded-xl">{{ $task->work_description }}</textarea>








<textarea
    name="problem_report"
    class="w-full bg-slate-800 text-white p-3 rounded-xl">{{ $task->problem_report }}</textarea>








<input
    type="file"
    name="file">








<button
    class="bg-cyan-600 px-5 py-2 rounded-xl">

    Submit

</button>








@if($task->feedback)

<div class="bg-green-900 p-3 rounded-xl">

    Feedback:

    {{ $task->feedback }}

</div>

@endif






</form>


</td>










@else









<td>

    {{ $task->work_description ?? '--' }}

</td>








<td>

    {{ $task->problem_report ?? '--' }}

</td>








<td>

@if($task->submission_file)

<a
    href="{{ asset('storage/'.$task->submission_file) }}"
    target="_blank">

    View File

</a>

@endif

</td>









<td>

<div class="space-y-2">








<form
    action="{{ route('tasks.approve',$task->id) }}"
    method="POST">

@csrf
@method('PUT')

<button
    class="bg-green-600 px-4 py-2 rounded-xl">

    Approve

</button>

</form>










<form
    action="{{ route('tasks.reject',$task->id) }}"
    method="POST">

@csrf
@method('PUT')

<button
    class="bg-red-600 px-4 py-2 rounded-xl">

    Reject

</button>

</form>










<form
    action="{{ route('tasks.feedback',$task->id) }}"
    method="POST">

@csrf

<input
    name="feedback"
    placeholder="Feedback"
    class="bg-slate-800 text-white p-2 rounded-xl">






<button
    class="bg-yellow-500 text-black px-4 py-2 rounded-xl mt-2">

    Send

</button>

</form>








</div>

</td>

@endif


</tr>

@endforeach


</tbody>






</table>

</div>


</div>

@endsection