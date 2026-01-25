<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthorizationController extends Controller
{
    /**
     * User's registration.
     */
    public function registration(Request $request)
    {
        $data = [
            "name" => $request->get("name"),
            "email" => $request->get("email"),
            "password" => $request->get("password"),
            "role" => 2,
            "password_conf" => $request->get("password_conf")
        ];
        $user = User::create($data);
        Auth::login($user);
        $token = $user->createToken('user_token')->plainTextToken;
        return redirect()->intended('/dashboard')->with('message', 'Вы зарегистрировлись!');

        
    }
    /**
     * User's authorization.
     */    
    public function login(Request $request) {
        $data = [
            "email"    => $request->get("email"),
            "password" => $request->get("password")
        ];
        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('message', 'Вы вошли!');
        }

        return back()->withErrors([
            'error' => 'Неверные данные.',
        ]);
    }
    /**
     * User's logout.
     */
    public function logout(){
        User::findOrFail(Auth::id())->tokens()->delete();
        Auth::logout();
        return redirect("/");
    }    

}
