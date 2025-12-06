<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        return view("home");
    }

    public function register_page()
    {
        return view("register");
    }

    public function page1()
    {
        if (Auth::check()) {
            return view("page1", ["username" => Auth::user()->name]);
        }
        return view("notauth");
    }
}
