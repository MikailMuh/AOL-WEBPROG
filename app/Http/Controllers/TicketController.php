<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concert as ConcertModel;
use App\Models\Order as OrderModel;
use App\Models\Ticket as TicketModel;

class TicketController extends Controller
{
    public function index(Request $request, $concert_id){
        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($concert_id);
        $tickets = $concert->tickets;

        return view('organizer.tickets.index', compact('concert', 'tickets'));
    }

    public function create(Request $request, $concert_id){
        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($concert_id);

        return view('organizer.tickets.create', compact('concert'));
    }

    public function process(Request $request){
        $request->validate([
            'concert_id' => 'required|exists:concerts,id',
            'ticket_name' => 'required|max:255',
            'ticket_price' => 'required|integer|min:0',
            'ticket_quota' => 'required|integer|min:1'
        ]);

        $concert = ConcertModel::where('user_id', $request->user()->id)->findOrFail($request->concert_id);

        TicketModel::create([
            'concert_id' => $concert->id,
            'name' => $request->ticket_name,
            'price' => $request->ticket_price,
            'quota' => $request->ticket_quota
        ]);

        return redirect('/organizer/ticket/'.$concert->id)->with('success', __('messages.data_created'));
    }

    public function edit(Request $request, $id){
        $ticket = $this->findTicket($request, $id);

        return view('organizer.tickets.edit', compact('ticket'));
    }

    public function update(Request $request){
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'ticket_name' => 'required|max:255',
            'ticket_price' => 'required|integer|min:0',
            'ticket_quota' => 'required|integer|min:0'
        ]);

        $ticket = $this->findTicket($request, $request->ticket_id);

        $ticket->update([
            'name' => $request->ticket_name,
            'price' => $request->ticket_price,
            'quota' => $request->ticket_quota
        ]);

        return redirect('/organizer/ticket/'.$ticket->concert_id)->with('success', __('messages.data_updated'));
    }

    public function delete(Request $request, $id){
        $ticket = $this->findTicket($request, $id);

        if(OrderModel::where('ticket_id',$id)->exists()){
            return redirect('/organizer/ticket/'.$ticket->concert_id)->with('error', __('messages.data_in_use'));
        }

        $ticket->delete();

        return redirect('/organizer/ticket/'.$ticket->concert_id)->with('success', __('messages.data_deleted'));
    }

    private function findTicket(Request $request, $id){
        $concert_ids = ConcertModel::where('user_id', $request->user()->id)->pluck('id');

        return TicketModel::whereIn('concert_id', $concert_ids)->findOrFail($id);
    }
}