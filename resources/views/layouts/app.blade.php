<!DOCTYPE html>
<html>

<head>

    <title>LINK3 Intern Tracker</title>

    <link rel="icon"
          href="{{ asset('images/link3-favicon.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-950 text-white">


<div class="flex min-h-screen">







    {{-- SIDEBAR --}}
    <aside class="w-72 bg-slate-900 border-r border-slate-800 p-8">


        <div class="flex gap-4 items-center mb-14">

            <img
                src="{{ asset('images/link3-logo.png') }}"
                class="w-14 h-14 rounded-full">

            <div>

                <h1 class="text-4xl font-bold text-cyan-400">

                    LINK3

                </h1>

                <p class="text-slate-400">

                    Intern Tracker

                </p>

            </div>

        </div>









        <div class="space-y-6 text-lg">


            @if(auth()->user()->role->name=='Admin')

                <a href="/dashboard" class="block">Dashboard</a>
                <a href="/interns" class="block">Interns</a>
                <a href="/tasks" class="block">Tasks</a>
                <a href="/attendance" class="block">Attendance</a>
                <a href="/worklogs" class="block">Worklogs</a>
                

            @endif







            @if(auth()->user()->role->name=='Supervisor')

                <a href="/dashboard" class="block">Dashboard</a>
                <a href="/tasks" class="block">Tasks</a>
                <a href="/attendance" class="block">Attendance</a>
                <a href="/worklogs" class="block">Worklogs</a>
                <a href="/certificate-requests" class="block">Certificate Request</a>

            @endif







            @if(auth()->user()->role->name=='Intern')

                <a href="/dashboard" class="block">Dashboard</a>
                <a href="/tasks" class="block">Tasks</a>
                <a href="/attendance" class="block">Attendance</a>
                <a href="/worklogs" class="block">Worklogs</a>
                <a href="/certificate" class="block">Certificate</a>

            @endif


        </div>


    </aside>















    {{-- MAIN --}}
    <div class="flex-1">







        {{-- TOPBAR --}}
        <div class="flex justify-end p-6 border-b border-slate-800">


            <details class="relative">


                <summary
                    class="cursor-pointer list-none flex items-center gap-4">







                    @if(auth()->user()->photo)

                        <img
                            src="{{ auth()->user()->photo_url }}"
                            class="w-14 h-14 rounded-full object-cover border-2 border-cyan-400">

                    @else

                        <div
                            class="w-12 h-12 rounded-full bg-cyan-500 flex items-center justify-center text-xl font-bold">

                            {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                        </div>

                    @endif









                    <div>

                        <p>

                            {{ auth()->user()->name }}

                        </p>

                        <p class="text-sm text-slate-400">

                            {{ auth()->user()->role->name }}

                        </p>

                    </div>


                </summary>









                <div
                    class="absolute right-0 mt-4 bg-slate-900 rounded-2xl p-5 w-48 border border-slate-700">





                    <a
                        href="/profile"
                        class="block mb-4 hover:text-cyan-400">

                        Profile

                    </a>








                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf


                        <button
                            class="text-red-400">

                            Logout

                        </button>


                    </form>


                </div>


            </details>


        </div>









        <main class="p-10">

            @yield('content')

        </main>


    </div>


</div>

</body>
</html>