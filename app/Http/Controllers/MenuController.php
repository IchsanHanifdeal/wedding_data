<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view("welcome");
    }

    public function menu2()
    {
        return view("menu2");
    }
}
