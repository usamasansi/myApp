<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VA_testController extends Controller
{
    //
    public function index()
    {
        return view('vatest');
    }

    public function vatestt()
    {
        return view('vatestt');
    }

    public function vatestdeep()
    {
        return view('vatestdeep');
    }
    public function vatesttt()
    {
        return view('vatesttt');
    }
}
