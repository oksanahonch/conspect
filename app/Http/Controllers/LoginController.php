<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index');
    }

    public function store(Request $request)
    {
        
        alert(__('Welcome!'));

        $validated = $request -> validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($validated)){
            $request->session()->regenerate();

            return redirect()->intended('user');
        }

        return back()->withErrors([
            'email' => 'User is not found',
        ])->onlyInput('email');

    }
}
