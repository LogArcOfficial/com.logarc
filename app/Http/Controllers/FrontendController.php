<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FrontendController extends Controller
{

    public function index(): View
    {
        return view('landing');
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function sponsor(): View
    {
        return view('sponsor');
    }

    public function sponsors(): View
    {
        return view('sponsors');
    }
}
