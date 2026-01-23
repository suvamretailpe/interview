<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class authController extends Controller
{
   public function loginform(){
       return view('login');
   }

   public function registerform(){
       return view('register');
   }

 
   public function register(Request $request){
       
       $validatedData = $request->validate([
           'name' => 'required|string|max:255',
           'email' => 'required|string|email|max:255|unique:users',
           'password' => 'required|string',
       ]);

       
       $user = User::create([
           'name' => $validatedData['name'],
           'email' => $validatedData['email'],
           'password' => bcrypt($validatedData['password']),
       ]);

      


      
       return redirect()->route('loginform');
   }

   public function login(Request $request){
       
       $credentials = $request->validate([
           'email' => 'required|string|email',
           'password' => 'required|string',
       ]);

       if (auth()->attempt($credentials)) {
           
           

           return redirect()->intended('/products');
       }

       
       return back()->withErrors([
           'email' => 'The provided credentials do not match our records.',
       ])->onlyInput('email');
   }

}
