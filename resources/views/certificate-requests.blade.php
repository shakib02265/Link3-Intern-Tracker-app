@extends('layouts.app')

@section('content')

<h1 class="text-5xl font-bold mb-10">

Certificate Requests

</h1>





<div class="bg-slate-900 rounded-3xl p-8">

<table class="w-full text-white">

<thead>

<tr class="text-cyan-400">

<th class="p-4 text-left">Name</th>

<th class="p-4 text-left">Email</th>

<th class="p-4 text-left">Action</th>

</tr>

</thead>

<tbody>

@foreach($users as $user)

<tr class="border-b border-slate-800">

<td class="p-4">

{{ $user->name }}

</td>

<td class="p-4">

{{ $user->email }}

</td>

<td class="p-4">

<form
    method="POST"
    action="{{ route('certificate.approve',$user->id) }}">

@csrf
@method('PUT')

<button
class="bg-green-600 px-5 py-2 rounded-xl">

Approve

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection