@extends('layouts.app')

@section('content')

<h1 class="text-5xl mb-10">

Edit Intern

</h1>

<form
    method="POST"
    action="{{ route('interns.update',$intern) }}"
    class="bg-slate-900 p-10 rounded-3xl">

@csrf
@method('PUT')


<input
    name="name"
    value="{{ $intern->name }}"
    class="w-full p-4 text-black rounded mb-5">



<input
    name="email"
    value="{{ $intern->email }}"
    class="w-full p-4 text-black rounded mb-5">



<button
    class="bg-cyan-600 px-6 py-3 rounded">

    Update

</button>

</form>

@endsection