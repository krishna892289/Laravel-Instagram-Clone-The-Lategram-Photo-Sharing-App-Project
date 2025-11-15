<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request){
        $validated = Validator::make($request->all(), [
            'username' => 'required|min:2',
            'password' => 'required'
        ]);

        if($validated->fails()){
            return redirect()->route('home')->withErrors($validated)->withInput();
        }

        $user = User::where('email', $request->username)->orWhere('mobile', $request->username)->orWhere('username', $request->username)->first();
        if($user){
            $password_check = Hash::check($request->password, $user->password);
            Auth::login($user);
            if($password_check){
                return redirect()->route('dashboard')->with('success', 'Login Successfull');
            }
        }else{
             return redirect()->route('home')->with('error', 'Invalid login or password')->withInput();
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logout Successfull');
    }
    public function register(Request $request){
        $validated = Validator::make($request->all(), [
            'email' => 'required|min:10',
            'password' => 'required',
            'name' => 'required|min:2',
            'username' => 'required|unique:users,username'
        ]);

        if($validated->fails()){
            return back()->withErrors($validated)->withInput();
        }

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'name' => $request->name,
            'username' => $request->username
        ]);

        if($user){
            return redirect()->route('home')->with('success', 'Registration Success Please Log in !!');
        }
    }

}
