<?php

namespace App\Http\Controllers;

use App\Models\Concert as ConcertModel;

class HomeController extends Controller
{
    public function index(){
        $concerts = ConcertModel::with('venue', 'category')->where('date', '>', now())->orderBy('date')->take(3)->get();

        return view('home', compact('concerts'));
    }

    public function concerts(){
        $concerts = ConcertModel::with('venue', 'category')->where('date', '>', now())->orderBy('date')->get();

        return view('concerts.index', compact('concerts'));
    }

    public function show($id){
        $concert = ConcertModel::with('venue', 'category', 'user', 'tickets')->findOrFail($id);

        return view('concerts.show', compact('concert'));
    }
}