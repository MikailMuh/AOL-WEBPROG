<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Order as OrderModel;
use App\Models\Ticket as TicketModel;

class OrderController extends Controller
{
    public function index(Request $request){
        $orders = OrderModel::with('ticket.concert')->where('user_id', $request->user()->id)->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function checkout($ticket_id){
        $ticket = TicketModel::with('concert')->findOrFail($ticket_id);

        return view('orders.checkout', compact('ticket'));
    }

    public function process(Request $request){
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'order_quantity' => 'required|integer|min:1|max:5'
        ]);

        $order = DB::transaction(function () use ($request) {
            $ticket = TicketModel::lockForUpdate()->findOrFail($request->ticket_id);

            if($ticket->quota < $request->order_quantity || $ticket->concert->date->isPast()){
                return null;
            }

            $ticket->update(['quota' => $ticket->quota - $request->order_quantity]);

            return OrderModel::create([
                'user_id' => $request->user()->id,
                'ticket_id' => $ticket->id,
                'quantity' => $request->order_quantity,
                'total' => $ticket->price * $request->order_quantity,
                'status' => 'pending'
            ]);
        });

        if(!$order){
            return redirect()->back()->withInput()->with('error', __('messages.quota_not_enough'));
        }

        return redirect('/order/payment/'.$order->id)->with('success', __('messages.order_created'));
    }

    public function payment(Request $request, $id){
        $order = OrderModel::with('ticket.concert')
        ->where('user_id', $request->user()->id)
        ->where('status', 'pending')
        ->findOrFail($id);

        return view('orders.payment', compact('order'));
    }

    public function pay(Request $request){
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:transfer,ewallet,qris'
        ]);

        $order = OrderModel::where('user_id', $request->user()->id)
        ->where('status', 'pending')
        ->findOrFail($request->order_id);

        $order->update([
            'status' => 'paid',
            'payment_method' => $request->payment_method,
            'ticket_code' => 'TKT-'.Str::upper(Str::random(8))
        ]);

        return redirect('/order/show/'.$order->id)->with('success', __('messages.order_paid'));
    }

    public function cancel(Request $request, $id){
        DB::transaction(function () use ($request, $id) {
            $order = OrderModel::where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->lockForUpdate()
            ->findOrFail($id);

            $order->update(['status' => 'cancelled']);

            $order->ticket->increment('quota', $order->quantity);
        });

        return redirect('/order')->with('success', __('messages.order_cancelled'));
    }

    public function show(Request $request, $id){
        $order = OrderModel::with('ticket.concert.venue')->where('user_id', $request->user()->id)->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}