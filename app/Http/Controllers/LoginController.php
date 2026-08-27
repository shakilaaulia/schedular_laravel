<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Session;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) 
        {
            return redirect('/user/home');
        }
        else
        {
            return view('login');
        }
    }

    public function login_action(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['username' => $request->username, 'email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            if (Auth::user()->role='admin'){
                return redirect()->intended('/admin/home');
            }
            elseif (Auth::user()->role='user'){
                return redirect()->intended('/user/home');
            }
        }
        else
        {
            Session::flash('error', 'Username, Email atau Password Salah');
            return redirect()->back()->withErrors([
            'password' => 'Wrong username or password',
        ]);
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}