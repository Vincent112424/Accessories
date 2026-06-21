<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\History;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function kesey()
    {
        return view('kesey');
    }

    public function shop()
    {
        $categoryParam = request('category');
        $categoryMap = [
            'System Unit / Processor' => 'CPU',
            'Graphics Card / GPU' => 'GPU',
            'Memory / RAM' => 'RAM',
            'Power Supply Unit (PSU)' => 'Power Supply',
            'PC Case / Chassis' => 'Case',
            'Storage / Hard Disk' => 'Storage',
            'Cooling System' => 'Cooling',
            'Mouse' => 'Mouse',
            'Headset' => 'Headset',
            'Keyboard' => 'Keyboard',
            'Gaming Chair' => 'Gaming Chair',
        ];

        $category = $categoryMap[$categoryParam] ?? $categoryParam;
        $productsQuery = Product::query();

        if ($category) {
            if ($categoryParam === 'System Unit / Processor') {
                $productsQuery->where('category', 'Processor');
            } elseif (in_array($categoryParam, ['Mouse', 'Headset', 'Keyboard', 'Gaming Chair'], true)) {
                $productsQuery->where(function ($query) use ($categoryParam) {
                    $query->where('category', $categoryParam)
                        ->orWhere('name', 'like', '%' . $categoryParam . '%');
                });
            } else {
                $productsQuery->where('category', $category);
            }
        }

        $products = $productsQuery->get();
        return view('shop', compact('products', 'category'));
    }

    public function pcParts()
    {
        return view('pc_parts');
    }

    public function accessories()
    {
        return view('accessories');
    }

    public function cart()
    {
        return view('cart');
    }

    public function transaction()
    {
        return view('transaction');
    }

    public function history()
    {
        if (!Session::get('isLoggedIn') && !Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $email = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));
        $orders = History::whereIn('status', ['toReceived', 'delivered', 'completed'])
            ->where('email', $email)
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('history', compact('orders'));
    }

    public function delete($id)
    {
        if (!Session::get('isLoggedIn') && !Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $email = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));
        $order = History::find($id);
        if (!$order) {
            return redirect()->route('history')->with('error', 'Order not found.');
        }

        if ((string) ($order->email ?? '') !== $email) {
            return redirect()->route('history')->with('error', 'You can only delete your own orders.');
        }

        $order->delete();
        return redirect()->route('history')->with('success', 'Order deleted successfully');
    }

    public function order()
    {
        $email = (string) (Session::get('email') ?? (Auth::user()->email ?? ''));
        $user = Auth::user();

        $latestOrder = null;
        if ($email !== '') {
            $latestOrder = Order::where('email', $email)
                ->orderByDesc('id')
                ->first();
        }

        $prefill = [
            'name' => (string) ($user->fullname ?? Session::get('user_name') ?? ''),
            'email' => $email,
            'phone' => (string) ($user->phone ?? $latestOrder->phone ?? ''),
            'address' => (string) ($user->address ?? $latestOrder->address ?? ''),
        ];

        return view('order', compact('prefill'));
    }
}
