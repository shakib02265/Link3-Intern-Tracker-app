@extends('layouts.app')

@section('content')

<h1 class="text-5xl mb-10">

Edit Worklog

</h1>

<form
    method="POST"
    action="/worklogs/{{ $worklog->id }}"
    class="bg-slate-900 p-8 rounded-3xl">

@csrf
@method('PUT')


<input
    type="date"
    name="date"
    value="{{ $worklog->date }}"
    class="text-black p-3 rounded mb-5 block">



<input
    name="hours"
    value="{{ $worklog->hours }}"
    class="text-black p-3 rounded mb-5 block">



<input
    name="work_done"
    value="{{ $worklog->work_done }}"
    class="text-black p-3 rounded mb-5 block">



<button
    class="bg-cyan-600 px-5 py-3 rounded">

    Update

</button>

</form>

@endsection