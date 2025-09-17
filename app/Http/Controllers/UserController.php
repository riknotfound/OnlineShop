<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(){
        return view('admin.login');
    }

    public function member(){
        return view('login');
    }

    public function auth(Request $request){
        $validation = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($validation)){
            return redirect()->intended('/administrator');
        }

        return redirect()->back()->with('messages', 'Login unseccesfully');
    }

    public function authmember(Request $request){
        $validasi = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($validasi)){
            return redirect()->intended('/');
        }

        return redirect()->back()->with('message', 'Login Gagal');
    }

    public function logout(){
        Auth::logout();
        return redirect('/administrator/login');
    }
    //
}
