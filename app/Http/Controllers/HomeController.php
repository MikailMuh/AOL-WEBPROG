<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category as CategoryModel;
use App\Models\Concert as ConcertModel;
use App\Models\Venue as VenueModel;

class HomeController extends Controller
{
    public function index(){
        $concerts = ConcertModel::with('venue', 'category')->where('date', '>', now())->orderBy('date')->take(3)->get();

        return view('home', compact('concerts'));
    }

    public function concerts(Request $request){
        $request->validate([
            'keyword' => 'nullable|max:100',
            'category_id' => 'nullable|exists:categories,id',
            'city' => 'nullable|max:100'
        ]);

        $concerts = ConcertModel::with('venue', 'category')->where('date', '>', now());

        if($request->keyword){
            $concerts->where('title', 'like', '%'.$request->keyword.'%');
        }

        if($request->category_id){
            $concerts->where('category_id', $request->category_id);
        }

        if($request->city){
            $concerts->whereHas('venue', function ($query) use ($request) {
                $query->where('city', $request->city);
            });
        }

        $concerts = $concerts->orderBy('date')->get();

   
        $categories = CategoryModel::all();
        $cities = VenueModel::orderBy('city')->pluck('city')->unique();

        return view('concerts.index', compact('concerts', 'categories', 'cities'));
    }

    public function show($id){
        $concert = ConcertModel::with('venue', 'category', 'user', 'tickets')->findOrFail($id);

        return view('concerts.show', compact('concert'));
    }
}