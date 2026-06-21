<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class HistoryController extends Controller
{
    public function index()
    {
        if (!Session::get('isLoggedIn') && !Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $email = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));

        // Show delivered/completed orders (including legacy waiting keys) for this customer.
        $orders_21 = History::where('email', $email)
            ->where(function ($query) {
                $query->whereRaw("LOWER(TRIM(status)) IN ('delivered', 'completed', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation', 'waiting for customer pickup confirmation')");

                if (Schema::hasColumn('orders', 'rider_status')) {
                    $query->orWhereRaw("LOWER(TRIM(rider_status)) = 'completed'");
                }
            })
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('history', [
            'orders' => $orders_21,
            'orders_456' => $orders_21,
        ]);
    }

    public function delete($id = null)
    {
        if (!Session::get('isLoggedIn') && !Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        if ($id === null) {
            return redirect()->route('history')->with('error', 'Invalid ID');
        }

        $email = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));
        $order = History::find($id);
        if (!$order) {
            return redirect()->route('history')->with('error', 'Order not found.');
        }

        if ((string) ($order->email ?? '') !== $email) {
            return redirect()->route('history')->with('error', 'You can only delete your own orders.');
        }

        $deleted = $order->delete();

        if ($deleted) {
            return redirect()->route('history')->with('success', 'Order deleted successfully');
        }

        return redirect()->route('history')->with('error', 'Failed to delete order');
    }
}
