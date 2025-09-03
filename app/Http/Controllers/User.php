<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User as UserModel;

class User extends Controller
{
    function login(){
       return view('login');
    }

     function register(){
       return view('register');
    }

    function submitRegister(Request $request){
    //     $request->validate([
    //     'name' => 'required|string|max:255',
    //     'email' => 'required|string|email|unique:users',
    //     'password' => 'required|string|min:6|confirmed',
    // ]);
    $response = $this->RNFIApi('POST','/register', $request->all());
    $response = $response['original'] ?? null ;
    if(!empty($response['token']) && !empty($response['user'])){
        session(['data' => $response]);
        return redirect('/dashboard');
    }

    return redirect('/login')->withErrors([
        'error' => 'Invalid credentials, please try again.'
    ]);

    }

        function submitLogin(Request $request){
    //     $request->validate([
    //     'email' => 'required|string|email|unique:users',
    //     'password' => 'required|string|min:6|confirmed',
    // ]);

    $response = $this->RNFIApi('POST','/login', $request->all());
    $response = $response['original'] ?? null ;
   if(!empty($response['token']) && !empty($response['user'])){
        session(['data' => $response]);
         return redirect('/dashboard'); 
    }

    return redirect('/login')->withErrors([
        'error' => 'Invalid credentials, please try again.'
    ]);
    }

    function logout(Request $request){
    $response = $this->RNFIApi('POST','/logout', $request->all());
    session()->flush();
    return redirect('/login');
}
}
