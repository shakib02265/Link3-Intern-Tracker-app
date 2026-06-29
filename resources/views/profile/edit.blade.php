@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <h1 class="text-5xl mb-10">

        Profile

    </h1>


    <div class="bg-white/5 rounded-3xl p-8">

        <p>Name: {{ auth()->user()->name }}</p>

        <p>Email: {{ auth()->user()->email }}</p>

        <p>Role: {{ auth()->user()->role->name }}</p>

    </div>

</div>

@endsection