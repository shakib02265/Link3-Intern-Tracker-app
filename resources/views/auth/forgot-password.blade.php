<x-link3-auth-layout>


<p class="text-slate-600 mb-6">

Enter your email to reset password.

</p>


<form
method="POST"
action="{{ route('password.email') }}">

@csrf


<input
name="email"
placeholder="Email"
class="
w-full
p-4
border
rounded-xl
mb-6
">


<button
class="
w-full
bg-blue-600
text-white
p-4
rounded-xl
font-bold
">

SEND RESET LINK

</button>


</form>


</x-link3-auth-layout>