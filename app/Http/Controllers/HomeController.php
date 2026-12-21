<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        $concerts = Concert::with('venue', 'category')->where('date', '>', now())->orderBy('date')->take(3)->get();

        return view('home', compact('concerts'));
    }
}
