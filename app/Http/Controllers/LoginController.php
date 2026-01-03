<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index() {
        return view('login'); // login.blade.php
    }

    public function loginSubmit(Request $request) :string {
        //return $request->all();
        $validateData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|max:12'
        ]);

        $email = $request->input('email'); // $email = $_POST['email'];
        $password = $request->input('password');
        return 'Email : '.$email.', Password : '.$password;
    }
}
