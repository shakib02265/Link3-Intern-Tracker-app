@extends('layouts.app')

@section('content')

<h1 class="text-5xl mb-10">

Create Intern

</h1>

<form
    method="POST"
    action="{{ route('interns.store') }}"
    class="bg-slate-900 p-10 rounded-3xl">

@csrf


<input
    name="name"
    placeholder="Name"
    class="w-full p-4 text-black rounded mb-5">



<input
    name="email"
    placeholder="Email"
    class="w-full p-4 text-black rounded mb-5">



<input
    name="password"
    type="password"
    placeholder="Password"
    class="w-full p-4 text-black rounded mb-5">



<button
    class="bg-cyan-600 px-6 py-3 rounded">

    Save

</button>

</form>

@endsection