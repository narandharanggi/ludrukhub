<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function videos() {
        return view('videos');
    }

    public function books() {
        return view('books');
    }

    public function vr() {
        return view('vr');
    }
}