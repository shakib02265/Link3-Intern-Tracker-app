<x-link3-auth-layout>

<form
    method="POST"
    action="{{ route('register') }}">

    @csrf


    <!-- Name -->
    <input
        type="text"
        name="name"
        placeholder="Full Name"

        required

        class="
            w-full
            p-4
            border
            rounded-xl
            mb-4
        ">



    <!-- Email -->
    <input
        type="email"
        name="email"
        placeholder="Email"

        required

        class="
            w-full
            p-4
            border
            rounded-xl
            mb-4
        ">



    <!-- Role -->
    <select
        name="role_id"

        required

        class="
            w-full
            p-4
            border
            rounded-xl
            mb-4
        ">

        <option value="">
            Select Role
        </option>


        <option value="2">
            Supervisor
        </option>


        <option value="3">
            Intern
        </option>

    </select>



    <!-- Password -->
    <input
        type="password"
        name="password"
        placeholder="Password"

        required

        class="
            w-full
            p-4
            border
            rounded-xl
            mb-4
        ">



    <!-- Confirm -->
    <input
        type="password"
        name="password_confirmation"
        placeholder="Confirm Password"

        required

        class="
            w-full
            p-4
            border
            rounded-xl
            mb-6
        ">



    <!-- Button -->
    <button
        type="submit"

        class="
            w-full
            bg-blue-600
            text-white
            p-4
            rounded-xl
            font-bold
        ">

        CREATE ACCOUNT

    </button>



    <a
        href="{{ route('login') }}"

        class="
            block
            text-center
            mt-6
            text-blue-600
        ">

        Already registered?

    </a>

</form>

</x-link3-auth-layout>