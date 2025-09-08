<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function template()
    {
        return view('templates.template'); 
    }

    public function index()
    {
        return view('index');
    }

    public function reservation()
    {
        return view('reservation'); 
    }

    public function categories()
    {
        return view('categories'); 
    }

    public function propos()
    {
        return view('A_Propos'); 
    }

    public function location()
    {
        return view('location'); 
    }
}