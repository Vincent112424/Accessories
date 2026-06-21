<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    // Save order
    public function save(Request $request)
    {
        $sessionEmail = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));

        $paymentMethod = (string) $request->input('payment');

        $data = [
            'name'     => $request->input('name'),
            'phone'    => $request->input('phone'),
            'email'    => $sessionEmail !== '' ? $sessionEmail : $request->input('email'),
            'address'  => $request->input('address'),
            'item'     => $request->input('item'),
            'quantity' => $request->input('quantity'),
            'payment'  => $paymentMethod,
            'subtotal' => $request->input('subtotal'),
            'tax'      => $request->input('tax'),
            'total'    => $request->input('total'),
            'status'   => 'toPay',
            'payment_status' => 'pending',
            // created_at is handled by Eloquent automatically
        ];

        // Handle Gcash payment details
        if (strcasecmp($paymentMethod, 'gcash') === 0) {
            $data['gcash_reference'] = null;
            $data['gcash_receipt'] = null;
        }

        // Insert order
        $order = Order::create($data);

        // Decrement product stock based on purchased quantity (guard against negative)
        $itemName = $data['item'];
        $qty = (int) $data['quantity'];
        $product = Product::where('name', $itemName)->first();
        if ($product) {
            $newStock = max(0, ((int) $product->stock) - $qty);
            $product->update(['stock' => $newStock]);
        }

        Session::forget('checkout_payload');

        return redirect()->route('history');
    }

    public function confirmPayment(Request $request)
    {
        $payload = $request->only([
            'name', 'phone', 'email', 'address',
            'item', 'quantity', 'items',
            'subtotal', 'tax', 'total'
        ]);

        Session::put('checkout_payload', $payload);

        return redirect()->route('checkout.payment');
    }

    public function paymentPage()
    {
        $payload = Session::get('checkout_payload');
        if (!$payload) {
            return redirect()->route('order');
        }

        return view('payment', [
            'payload' => $payload,
        ]);
    }

    public function gcashPage()
    {
        $payload = Session::get('checkout_payload');
        if (!$payload) {
            return redirect()->route('order');
        }

        return view('payment_gcash', [
            'payload' => $payload,
        ]);
    }

    // Show orders for logged-in user
    public function transaction()
    {
        $orders = Order::where('email', auth()->user()->email)
            ->orderBy('id', 'DESC')
            ->get();

        return view('transaction', ['orders' => $orders]);
    }

    // Update order status
    public function updateStatus(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $status = $request->input('status');
        $allowed = ['cancelled', 'completed'];

        if (!in_array($status, $allowed, true)) {
            return redirect()->route('history');
        }

        $order = Order::find($id);
        if (!$order || $order->email !== Auth::user()->email) {
            return redirect()->route('history');
        }

        if ($status === 'cancelled' && $order->status !== 'toPay') {
            return redirect()->route('history');
        }

        if ($status === 'completed') {
            $currentStatus = strtolower(trim((string) $order->status));
            $currentStatusNormalized = str_replace(' ', '_', $currentStatus);
            if (!in_array($currentStatusNormalized, ['delivered', 'await_pickup', 'waiting_for_customer_pickup_confirmation', 'waiting_customer_pickup_confirmation'], true)) {
                return redirect()->route('history');
            }
        }

        $updates = ['status' => $status];
        if ($status === 'completed' && Schema::hasColumn('orders', 'rider_status')) {
            $updates['rider_status'] = 'completed';
        }

        $order->update($updates);

        return redirect()->route('history');
    }
}
