@extends('layouts.app')

@section('content')

<h1 class="text-5xl mb-10">

My Dashboard

</h1>

<div class="grid grid-cols-3 gap-8">


<div class="bg-blue-900 p-8 rounded-3xl">

Attendance

<br><br>

{{ $attendance }}

</div>






<div class="bg-green-900 p-8 rounded-3xl">

Worklogs

<br><br>

{{ $worklogs }}

</div>






<div class="bg-purple-900 p-8 rounded-3xl">

Tasks

<br><br>

{{ $tasks }}

</div>


</div>

@endsection