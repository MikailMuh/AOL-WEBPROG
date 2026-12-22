<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category as CategoryModel;
use App\Models\Concert as ConcertModel;
use App\Models\Order as OrderModel;
use App\Models\Venue as VenueModel;

class ConcertController extends Controller
{
    public function index(Request $request){
        $concerts = ConcertModel::with('venue', 'category')->where('user_id', $request->user()->id)->get();

        return view('organizer.concerts.index', compact('concerts'));
    }

    public function create(){
        // buat isi dropdown
        $categories = CategoryModel::all();
        $venues = VenueModel::all();

        return view('organizer.concerts.create', compact('categories', 'venues'));
    }

    public function process(Request $request){
        $request->validate([
            'concert_title' => 'required|max:255',
            'concert_date' => 'required|date|after:now',
            'category_id' => 'required|exists:categories,id',
            'venue_id' => 'required|exists:venues,id',
            'concert_poster' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'concert_description' => 'required'
        ]);

        ConcertModel::create([
            'user_id' => $request->user()->id,
            'title' => $request->concert_title,
            'date' => $request->concert_date,
            'category_id' => $request->category_id,
            'venue_id' => $request->venue_id,
            'poster' => $request->file('concert_poster')->store('posters', 'public'),
            'description' => $request->concert_description
        ]);

        return redirect('/organizer/concert')->with('success', __('messages.data_created'));
    }

    public function edit(Request $request, $id){
        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($id);
        $categories = CategoryModel::all();
        $venues = VenueModel::all();

        return view('organizer.concerts.edit', compact('concert', 'categories', 'venues'));
    }

    public function update(Request $request){
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'concert_title' => 'required|max:255',
            'concert_date' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'venue_id' => 'required|exists:venues,id',
            'concert_poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'concert_description' => 'required'
        ]);

        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($request->concert_id);

        $concert->update([
            'title' => $request->concert_title,
            'date' => $request->concert_date,
            'category_id' => $request->category_id,
            'venue_id' => $request->venue_id,
            'description' => $request->concert_description
        ]);

        if($request->hasFile('concert_poster')){
            $concert->update(['poster' => $request->file('concert_poster')->store('posters', 'public')]);
        }

        return redirect('/organizer/concert')->with('success', __('messages.data_updated'));
    }

    public function delete(Request $request, $id){
        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($id);

        if(OrderModel::whereIn('ticket_id', $concert->tickets->pluck('id'))->exists()){
            return redirect('/organizer/concert')->with('error', __('messages.data_in_use'));
        }

        $concert->delete();

        return redirect('/organizer/concert')->with('success', __('messages.data_deleted'));
    }
}