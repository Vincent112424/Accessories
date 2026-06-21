<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WalkInSale;
use App\Models\WalkInTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StaffWalkInController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        return view('staff.walkin_sales', [
            'products' => $products,
        ]);
    }

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:Cash,GCash,Card'],
            'payment_amount' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the cart and payment details.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $items = $request->input('items', []);
        $productIds = collect($items)->pluck('product_id')->unique()->values();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No valid products selected.',
            ], 422);
        }

        $lineItems = [];
        $total = 0.0;

        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $qty = (int) $item['quantity'];
            $product = $products->get($productId);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'One or more products could not be found.',
                ], 422);
            }

            $available = (int) $product->stock;
            if ($qty > $available) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for ' . $product->name . '.',
                ], 422);
            }

            $unitPrice = (float) $product->price;
            $lineTotal = $unitPrice * $qty;
            $total += $lineTotal;

            $lineItems[] = [
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $lineTotal,
            ];
        }

        $paymentAmount = (float) $request->input('payment_amount');
        if ($paymentAmount < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount is less than the total.',
            ], 422);
        }

        $paymentMethod = $request->input('payment_method');
        $change = $paymentAmount - $total;

        $transactionCode = 'W' . now()->format('YmdHis') . random_int(100, 999);

        $transaction = DB::transaction(function () use ($lineItems, $total, $paymentMethod, $paymentAmount, $change, $transactionCode) {
            $record = WalkInTransaction::create([
                'transaction_code' => $transactionCode,
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'payment_amount' => $paymentAmount,
                'change_amount' => $change,
                'created_by' => Auth::id(),
            ]);

            foreach ($lineItems as $line) {
                $product = $line['product'];
                $qty = $line['quantity'];

                WalkInSale::create([
                    'transaction_id' => $record->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['total_price'],
                    'payment_method' => $paymentMethod,
                ]);

                $product->decrement('stock', $qty);
            }

            return $record;
        });

        $receiptItems = collect($lineItems)->map(function ($line) {
            return [
                'product' => $line['product']->name,
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'total_price' => $line['total_price'],
            ];
        })->values();

        return response()->json([
            'success' => true,
            'transaction' => [
                'id' => $transaction->id,
                'code' => $transaction->transaction_code,
                'total' => $transaction->total_amount,
                'payment_method' => $transaction->payment_method,
                'payment_amount' => $transaction->payment_amount,
                'change_amount' => $transaction->change_amount,
                'created_at' => $transaction->created_at->toDateTimeString(),
            ],
            'items' => $receiptItems,
        ]);
    }
}
