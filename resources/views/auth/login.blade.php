<!DOCTYPE html>
<html>
<head>

    <title>LINK3 Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        body{
            overflow:hidden;
        }

        .bubble{
            position:absolute;
            border-radius:999px;
            opacity:.15;
            animation:float 10s infinite ease-in-out;
        }

        @keyframes float{

            0%,100%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-35px);
            }
        }

    </style>

</head>

<body class="bg-black text-white">

<div class="h-screen grid grid-cols-2">


    <!-- LEFT -->
    <div class="relative px-16 py-10 flex items-center bg-black overflow-hidden">


        <!-- animated bubbles -->
        <div class="bubble w-24 h-24 bg-cyan-500 top-20 left-20"></div>
        <div class="bubble w-20 h-20 bg-purple-500 bottom-32 left-72"></div>
        <div class="bubble w-28 h-28 bg-blue-500 top-72 right-32"></div>



        <div class="relative z-10 max-w-2xl">


            <!-- ONLY ONE LOGO -->
            <div class="inline-flex bg-white rounded-2xl p-3 shadow-xl mb-8">

                <img
                    src="{{ asset('images/link3-logo.png') }}"
                    class="w-28 object-contain"
                >

            </div>



            <p class="text-cyan-400 text-2xl mb-3">
                Welcome to
            </p>



            <h1 class="text-8xl font-black mb-5
            bg-gradient-to-r from-blue-400 via-cyan-400 to-purple-500
            bg-clip-text text-transparent">

                LINK3

            </h1>



            <h2 class="text-4xl font-bold mb-8">
                Intern Tracker Platform
            </h2>



            <p class="text-2xl text-slate-300 leading-relaxed mb-12">

                Empowering Interns.

                <span class="text-cyan-400">
                    Elevating Workplaces.
                </span>

                <span class="text-purple-400">
                    Building Futures.
                </span>

            </p>



            <!-- feature cards -->
            <div class="grid grid-cols-2 gap-5">


                <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">

                    <h3 class="font-bold text-xl mb-2">
                        Attendance
                    </h3>

                    <p class="text-slate-400">
                        Real-time monitoring
                    </p>

                </div>



                <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">

                    <h3 class="font-bold text-xl mb-2">
                        Tasks
                    </h3>

                    <p class="text-slate-400">
                        Smart assignments
                    </p>

                </div>



                <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">

                    <h3 class="font-bold text-xl mb-2">
                        Worklogs
                    </h3>

                    <p class="text-slate-400">
                        Easy approvals
                    </p>

                </div>



                <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">

                    <h3 class="font-bold text-xl mb-2">
                        Analytics
                    </h3>

                    <p class="text-slate-400">
                        Performance insights
                    </p>

                </div>


            </div>


        </div>

    </div>





    <!-- RIGHT -->
    <div class="flex items-center justify-center
    bg-gradient-to-br from-slate-900 via-blue-950 to-purple-950">



        <div class="w-[700px]
        rounded-[40px]
        bg-white/5
        backdrop-blur-xl
        border border-white/10
        p-12 shadow-2xl">



            <h1 class="text-6xl font-bold text-center mb-2">
                Welcome Back
            </h1>


            <p class="text-slate-400 text-center text-xl mb-10">
                Sign in to continue
            </p>



            <form method="POST" action="{{ route('login') }}">

                @csrf



                <input
                    type="email"
                    name="email"
                    placeholder="Email Address"
                    class="w-full mb-6
                    bg-slate-900
                    border border-slate-700
                    rounded-2xl
                    px-8 py-5
                    text-xl"
                >




                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full mb-8
                    bg-slate-900
                    border border-slate-700
                    rounded-2xl
                    px-8 py-5
                    text-xl"
                >




                <button
                    class="w-full
                    py-5
                    rounded-2xl
                    text-xl
                    font-bold
                    bg-gradient-to-r
                    from-cyan-500
                    to-blue-600
                    hover:scale-105
                    duration-300">

                    Sign In →

                </button>



            </form>




            <div class="text-center mt-8 space-y-2">


                <a
                    href="/register"
                    class="block text-cyan-400">

                    Create Account

                </a>



                <a
                    href="/forgot-password"
                    class="block text-slate-400">

                    Forgot Password?

                </a>


            </div>



        </div>

    </div>


</div>

</body>
</html>