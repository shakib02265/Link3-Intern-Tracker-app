<nav class="bg-white/5 backdrop-blur-xl border-b border-white/10">

<div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">



<div class="flex gap-8 items-center">


<img
src="{{ asset('images/link3-logo.png') }}"
class="w-14 h-14 rounded-full">



<h1 class="text-cyan-400 text-3xl font-bold">

LINK3

</h1>



@if(auth()->user()->role->name=='Intern')

<a href="/my-progress">My Progress</a>
<a href="/tasks">Tasks</a>
<a href="/attendance">Attendance</a>
<a href="/worklogs">Worklogs</a>
<a href="/certificate">Certificate</a>

@endif





@if(auth()->user()->role->name=='Supervisor')

<a href="/dashboard">Dashboard</a>
<a href="/tasks">Tasks</a>
<a href="/attendance">Attendance</a>
<a href="/worklogs">Worklogs</a>

@endif





@if(auth()->user()->role->name=='Admin')

<a href="/dashboard">Dashboard</a>
<a href="/interns">Interns</a>
<a href="/tasks">Tasks</a>
<a href="/attendance">Attendance</a>
<a href="/worklogs">Worklogs</a>
<a href="/analytics">Analytics</a>

@endif


</div>







<details>

<summary class="cursor-pointer flex gap-3 items-center">


<div
class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center">

{{ substr(auth()->user()->name,0,1) }}

</div>


{{ auth()->user()->name }}


</summary>



<div class="absolute right-10 bg-slate-900 p-4 rounded-xl mt-3">

<a href="/profile"
class="block mb-3">

Profile

</a>



<form method="POST"
action="{{ route('logout') }}">

@csrf


<button>

Logout

</button>

</form>


</div>


</details>


</div>

</nav>