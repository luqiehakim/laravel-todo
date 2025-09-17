<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return "Welcome to Home Page!";
    }

    public function about() {
        return view('about');
    }
}
