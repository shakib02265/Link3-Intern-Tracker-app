@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">




<h1 class="text-5xl font-bold mb-10">

Certificate

</h1>








@if(session('success'))

<div class="bg-green-600 p-4 rounded-xl mb-6">

{{ session('success') }}

</div>

@endif









@if(session('error'))

<div class="bg-red-600 p-4 rounded-xl mb-6">

{{ session('error') }}

</div>

@endif







<div class="bg-slate-900 rounded-3xl p-10">




<p class="mb-4">

Approved Tasks:

{{ $approvedTasks }}

</p>






<p class="mb-4">

Duration:

{{ $duration }} Months

</p>










@if(!$user->certificate_requested)

<form
method="POST"
action="{{ route('certificate.request') }}">

@csrf

<button
class="bg-cyan-600 px-8 py-3 rounded-xl">

Request Certificate

</button>

</form>









@elseif(!$user->certificate_approved)

<div class="bg-yellow-600 p-4 rounded-xl">

Waiting for supervisor approval...

</div>









@else

<a
href="{{ route('certificate.download') }}"
class="bg-green-600 px-8 py-3 rounded-xl inline-block">

Download PDF Certificate

</a>

@endif


</div>

</div>

@endsection