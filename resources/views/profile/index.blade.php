@extends('layouts.app')

@section('content')

<div class="p-10 max-w-6xl mx-auto">





    <h1 class="text-5xl font-bold text-white mb-10">

        My Profile

    </h1>








    @if(session('success'))

        <div class="bg-green-600 text-white p-4 rounded-xl mb-8">

            {{ session('success') }}

        </div>

    @endif












    <div class="grid grid-cols-2 gap-8">







        <!-- Profile Update -->


        <div class="bg-slate-900 rounded-3xl p-8 shadow-xl">

            <h2 class="text-2xl text-cyan-400 mb-8">

                Edit Profile

            </h2>







            <form
                method="POST"
                action="{{ route('profile.update') }}"
                enctype="multipart/form-data"
                class="space-y-6">

                @csrf
                @method('PUT')









                <div class="flex items-center gap-5">




                    @if(auth()->user()->photo)

                        <img
                            src="{{ auth()->user()->photo_url }}"
                            class="w-24 h-24 rounded-full object-cover border-4 border-cyan-500">

                    @else

                        <div class="w-24 h-24 rounded-full bg-cyan-600"></div>

                    @endif







                    <input
                        type="file"
                        name="photo"
                        class="text-white">


                </div>









                <input
                    type="text"
                    name="name"
                    value="{{ auth()->user()->name }}"
                    class="w-full bg-slate-800 text-white p-4 rounded-xl">









                <input
                    type="email"
                    name="email"
                    value="{{ auth()->user()->email }}"
                    class="w-full bg-slate-800 text-white p-4 rounded-xl">









                <button
                    type="submit"
                    class="bg-cyan-600 hover:bg-cyan-700 px-8 py-4 rounded-xl text-white">

                    Update Profile

                </button>


            </form>

        </div>














        <!-- Password Update -->


        <div class="bg-slate-900 rounded-3xl p-8 shadow-xl">

            <h2 class="text-2xl text-yellow-400 mb-8">

                Security

            </h2>








            <form
                method="POST"
                action="{{ route('profile.password') }}"
                class="space-y-6">

                @csrf
                @method('PUT')









                <input
                    type="password"
                    name="password"
                    placeholder="New Password"
                    class="w-full bg-slate-800 text-white p-4 rounded-xl">









                <button
                    type="submit"
                    class="bg-yellow-600 hover:bg-yellow-700 px-8 py-4 rounded-xl text-white">

                    Change Password

                </button>


            </form>









            <div class="mt-10 border-t border-slate-700 pt-6">

                <a
                    href="{{ route('password.request') }}"
                    class="text-cyan-400 hover:text-cyan-300">

                    Forgot Password?

                </a>

            </div>


        </div>


    </div>


</div>

@endsection