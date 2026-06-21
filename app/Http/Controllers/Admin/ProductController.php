<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\PriceHistory;
use App\Models\StockHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);

        $products = Product::all();
        
        // Compute sold quantities per product name from delivered orders
        // CI4: $orderModel->select('item, SUM(...)')->whereIn('status', ...)->groupBy('item')->findAll();
        
        $soldRows = Order::select('item', DB::raw('SUM(CASE WHEN quantity > 0 THEN MAX(1, quantity) ELSE 0 END) as total'))
            ->whereIn('status', ['toPay', 'toShipped', 'toReceived', 'delivered', 'completed'])
            ->groupBy('item')
            ->get();
            
        $soldCounts = [];
        foreach ($soldRows as $row) {
            $soldCounts[$row->item] = (int) $row->total;
        }

        $isManageStock = $request->routeIs('admin.products.manage_stock');

        $data = [
            'products' => $products,
            'soldCounts' => $soldCounts,
            'isManageStock' => $isManageStock,
        ];

        // Check if user is staff and use staff-specific view
        if ($role === 'staff') {
            return view('staff.products.index', $data);
        }

        // Default to admin view
        return view('admin.products.index', $data);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imageName = 'default.jpg';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if ($image->isValid()) {
                $imageName = $image->hashName();
                $image->move(public_path('uploads'), $imageName);
            }
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.products')->with('message', 'Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Product not found');
        }

        return view('admin.products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Product not found');
        }

        $oldPrice = $product->price;
        $newPrice = $request->price;

        // Handle Price History
        if ($oldPrice != $newPrice) {
            PriceHistory::create([
                'product_id' => $id,
                'old_price' => $oldPrice,
                'new_price' => $newPrice,
                'changed_at' => now(),
            ]);
        }

        // Update product details
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category = $request->category;
        
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if ($image->isValid()) {
                // Delete old image if exists and not placeholder
                if ($product->image && file_exists(public_path('uploads/' . $product->image))) {
                    @unlink(public_path('uploads/' . $product->image));
                }

                $imageName = $image->hashName();
                $image->move(public_path('uploads'), $imageName);
                $product->image = $imageName;
            }
        }

        $product->save();

        return redirect()->route('admin.products')->with('message', 'Product updated successfully');
    }

    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('admin.products')->with('message', 'Product deleted successfully');
    }

    public function manageStock(Request $request)
    {
        // Re-use index logic with flag
        // In Laravel, we can just call index or share logic.
        // I'll call index but route name check handles the flag.
        return $this->index($request);
    }

    public function addStockForm()
    {
        $products = Product::all();
        $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);
        if ($role === 'staff') {
            return view('staff.products.add_stock', ['products' => $products]);
        }
        return view('admin.products.add_stock', ['products' => $products]);
    }

    public function addStockSubmit(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        $quantity = (int) $request->quantity;
        
        $newStock = max(0, ((int) $product->stock) + $quantity);
        $product->update(['stock' => $newStock]);

        StockHistory::ensureTable();
        StockHistory::create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'added_by' => session('email') ?? (Auth::check() ? Auth::user()->email : 'admin'),
            'note' => null,
            'created_at' => now(),
        ]);

        $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);
        if ($role === 'staff') {
            return redirect()->route('staff.inventory')->with('message', 'Stock added successfully');
        }
        return redirect()->route('admin.products.manage_stock')->with('message', 'Stock added successfully');
    }

    public function stockHistory($productId, Request $request)
    {
        $product = Product::find($productId);
        if (!$product) {
            return redirect()->route('admin.products.manage_stock')->with('error', 'Product not found');
        }

        StockHistory::ensureTable();
        $records = StockHistory::where('product_id', $productId)
            ->orderBy('created_at', 'DESC')
            ->get();

        $data = [
            'product' => $product,
            'records' => $records,
        ];

        return view('admin.products.stock_history.index', $data);
    }
    
    public function priceHistory($productId, Request $request)
    {
        $product = Product::find($productId);
        if (!$product) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Product not found'], 404);
            }
            return redirect()->route('admin.products')->with('error', 'Product not found');
        }
        
        $priceHistory = PriceHistory::where('product_id', $productId)
            ->orderBy('changed_at', 'DESC')
            ->get();
            
        $data = [
            'product' => $product,
            'priceHistory' => $priceHistory
        ];
        
        if ($request->ajax()) {
            return response()->json($data);
        }
        
        return view('admin.products.price_history.index', $data);
    }
    
    // Helper for staff view view
    public function view($id)
    {
        $role = session('role') ?? (Auth::check() ? Auth::user()->role : null);
        if ($role !== 'staff') {
             return redirect()->route('landing');
        }
        
        $product = Product::find($id);
        if (!$product) {
            return redirect()->route('staff.products')->with('error', 'Product not found');
        }
        
        return view('staff.products.view', ['product' => $product]);
    }
}
