@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-10">

    <h1 class="text-5xl font-bold">

        Intern Management

    </h1>

    <a
        href="{{ route('interns.create') }}"
        class="bg-cyan-600 px-6 py-3 rounded-xl">

        Add Intern

    </a>

</div>








<div class="grid grid-cols-3 gap-8">


@foreach($interns as $intern)

<div class="bg-slate-900 rounded-3xl p-8">


    <div class="flex justify-between mb-5">


        <div>

            <h2 class="text-2xl font-bold">

                {{ $intern->name }}

            </h2>

            <p class="text-slate-400">

                {{ $intern->email }}

            </p>

        </div>





        <div
            class="w-12 h-12 rounded-full bg-cyan-500 flex items-center justify-center">

            {{ strtoupper(substr($intern->name,0,1)) }}

        </div>


    </div>









    <div class="flex gap-3 mt-5">


        <a
            href="{{ route('interns.show',$intern) }}"
            class="bg-blue-600 px-4 py-2 rounded">

            View

        </a>






        <a
            href="{{ route('interns.edit',$intern) }}"
            class="bg-yellow-600 px-4 py-2 rounded">

            Edit

        </a>







        <form
            method="POST"
            action="{{ route('interns.destroy',$intern) }}">

            @csrf
            @method('DELETE')


            <button
                class="bg-red-600 px-4 py-2 rounded">

                Delete

            </button>

        </form>


    </div>


</div>

@endforeach


</div>

@endsection