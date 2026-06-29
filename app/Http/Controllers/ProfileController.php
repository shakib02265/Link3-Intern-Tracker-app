<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{


    public function index()
    {

        return view(

            'profile.index'

        );

    }








    public function update(
        Request $request
    )
    {

        $user = Auth::user();







        $request->validate([

            'name'=>'required',

            'email'=>'required|email'

        ]);








        $photo = $user->photo;







        if(
            $request->hasFile(
                'photo'
            )
        )
        {

            $photo =

                $request->file(
                    'photo'
                )

                ->store(

                    'profile',

                    'public'

                );

        }








        $user->update([

            'name'=>

                $request->name,



            'email'=>

                $request->email,



            'photo'=>

                $photo

        ]);








        return back()->with(

            'success',

            'Profile updated.'

        );

    }









    public function password(
        Request $request
    )
    {

        $request->validate([

            'password'=>'required|min:6'

        ]);








        Auth::user()->update([

            'password'=>

                Hash::make(

                    $request->password

                )

        ]);








        return back()->with(

            'success',

            'Password updated.'

        );

    }


}