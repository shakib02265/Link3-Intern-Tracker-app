<!DOCTYPE html>
<html>

<head>

    <title>LINK3 Intern Tracker</title>

    @vite(['resources/css/app.css'])

</head>

<body>


<div
class="
min-h-screen
bg-[#02152b]
bg-gradient-to-br
from-[#001122]
via-[#003366]
to-[#001122]
flex
justify-center
items-center
">


<div
class="
w-full
max-w-md
bg-white
rounded-3xl
shadow-2xl
p-10
">


<div class="text-center mb-8">


<div class="
w-28
h-28
bg-white
rounded-2xl
shadow
mx-auto
flex
items-center
justify-center
">

<img
src="{{ asset('images/link3-logo.png') }}"
class="w-24">

</div>


<h1 class="
text-4xl
font-bold
mt-6
text-slate-900
">

LINK3

</h1>


<p class="
text-blue-600
mt-2
text-lg
">

Intern Tracker

</p>

</div>


{{ $slot }}


</div>

</div>


</body>

</html>