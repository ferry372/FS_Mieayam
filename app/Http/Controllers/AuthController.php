<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm(){
        return view('login');
    }

    public function login(Request $request){
        if($request->username == 'admin' && $request->password == '123'){
            session(['login' => true]);
            return redirect('/admin');
        }

        return back()->with('error','Login gagal');
    }

    public function logout(){
        session()->forget('login');
        return redirect('/login');
    }
}