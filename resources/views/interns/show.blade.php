@extends('layouts.app')

@section('content')

<h1 class="text-5xl mb-10">

Intern Profile

</h1>

<div class="bg-slate-900 p-10 rounded-3xl">

<p>Name: {{ $intern->name }}</p>

<p class="mt-4">

    Email:
    {{ $intern->email }}

</p>

<p class="mt-4">

    Joined:
    {{ $intern->created_at->format('d M Y') }}

</p>

</div>

@endsection