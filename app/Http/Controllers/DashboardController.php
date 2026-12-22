<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concert as ConcertModel;
use App\Models\Order as OrderModel;
use App\Models\Ticket as TicketModel;
use App\Models\User as UserModel;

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

    public function admin(){
        $total_user = UserModel::count();
        $total_concert = ConcertModel::count();
        $total_order = OrderModel::count();
        $total_income = OrderModel::where('status', 'paid')->sum('total');

        $tickets = TicketModel::with('concert', 'paidOrders')->get();

        return view('admin.dashboard', compact('total_user', 'total_concert', 'total_order', 'total_income', 'tickets'));
    }

    public function concerts(){
        $concerts = ConcertModel::with('venue', 'category', 'user')->get();

        return view('admin.concerts.index', compact('concerts'));
    }

    public function orders(){
        $orders = OrderModel::with('user', 'ticket.concert')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }
}