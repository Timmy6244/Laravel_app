<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    //
    public function create()
    {
        return view('auth.login');
    }
    public function store(Request $request)
    {
        // validation
       $attributes = request()->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);
         
        // attempt to authenticate and login the user
        // if (! Auth::attempt($attributes)) {
        //    throw ValidationException::withMessages([
        //         'email' => 'Your provided credentials could not be verified.'
        //     ]); 
        // }
        
        //  regenerate session token
        // request()->session()->regenerate();
        // redirect
        // return redirect('/jobs');
        if (Auth::attempt($attributes)) {
            $request->session()->regenerate();
            return redirect()->intended('/jobs');
        };

        return back()->withErrors([
            'email' => 'Your provided credentials could not be verified.',
        ])->onlyInput('email');
    }
    public function destroy()
    { 
        Auth::logout();
        return redirect('/');
    }
    
}

