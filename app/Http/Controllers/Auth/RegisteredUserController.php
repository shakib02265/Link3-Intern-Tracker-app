<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class RegisteredUserController extends Controller
{


    public function create(): View
    {

        return view(
            'auth.register'
        );

    }



    public function store(
        Request $request
    )
    {


        $request->validate([

            'name' => [
                'required'
            ],

            'email' => [
                'required',
                'email',
                'unique:users'
            ],

            'role_id' => [
                'required'
            ],

            'password' => [
                'required',
                'confirmed'
            ]

        ]);



        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'role_id' => $request->role_id,

            'password' => Hash::make(
                $request->password
            )

        ]);


        Auth::login(
            $user
        );


        return redirect(
            '/dashboard'
        );

    }

}