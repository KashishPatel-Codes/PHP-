<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "password" => "required|min:3",
        ]);

        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
        ]);

        return redirect("/")->with("success", "Account created! Please log in.");
    }

    public function login(Request $request)
    {
        $credentials = [
            "name" => $request->loginName,
            "password" => $request->loginPassword
        ];

        if (Auth::attempt($credentials)) {
            return redirect("/page1");
        }

        return redirect("/")->with("error", "Incorrect username or password.");
    }

    public function logout()
    {
        Auth::logout();
        return redirect("/");
    }
}
