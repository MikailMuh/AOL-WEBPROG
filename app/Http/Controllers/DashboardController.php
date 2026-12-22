<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concert as ConcertModel;
use App\Models\Order as OrderModel;
use App\Models\Ticket as TicketModel;

class DashboardController extends Controller
{
    public function organizer(Request $request){
        $concert_ids = ConcertModel::where('user_id', $request->user()->id)->pluck('id');
        $tickets = TicketModel::with('concert', 'paidOrders')->whereIn('concert_id', $concert_ids)->get();

        $paid = OrderModel::whereIn('ticket_id', $tickets->pluck('id'))->where('status', 'paid')->get();
        $total_sold = $paid->sum('quantity');
        $total_income = $paid->sum('total');

        return view('organizer.dashboard', compact('tickets', 'total_sold', 'total_income'));
    }
}