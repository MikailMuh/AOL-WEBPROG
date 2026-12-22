<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue as VenueModel;
use App\Models\Concert as ConcertModel;

class VenueController extends Controller
{
    public function index(){
        $venues = VenueModel::all();

        return view('admin.venues.index', compact('venues'));
    }

    public function create(){
        return view('admin.venues.create');
    }

    public function process(Request $request){
        $request->validate([
            'venue_name' => 'required|max:255',
            'venue_city' => 'required|max:255',
            'venue_capacity' => 'required|integer|min:1'
        ]);

        VenueModel::create([
            'name' => $request->venue_name,
            'city' => $request->venue_city,
            'capacity' => $request->venue_capacity
        ]);

        return redirect('/admin/venue')->with('success', __('messages.data_created'));
    }

    public function edit($id){
        $venue = VenueModel::findOrFail($id);

        return view('admin.venues.edit', compact('venue'));
    }

    public function update(Request $request){
        $request->validate([
            'venue_id' => 'required|integer|exists:venues,id',
            'venue_name' => 'required|max:255',
            'venue_city' => 'required|max:255',
            'venue_capacity' => 'required|integer|min:1'
        ]);

        VenueModel::where('id',$request->venue_id)
        ->update([
            'name' => $request->venue_name,
            'city' => $request->venue_city,
            'capacity' => $request->venue_capacity
        ]);

        return redirect('/admin/venue')->with('success', __('messages.data_updated'));
    }

    public function delete($id){
        if(ConcertModel::where('venue_id',$id)->exists()){
            return redirect('/admin/venue')->with('error', __('messages.data_in_use'));
        }

        VenueModel::where('id',$id)->delete();

        return redirect('/admin/venue')->with('success', __('messages.data_deleted'));
    }
}