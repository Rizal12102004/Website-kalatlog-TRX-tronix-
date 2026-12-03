<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Form pemesanan produk
     */
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }


    /**
     * Simpan pesanan
     */
    public function store(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'quantity' => 'required|integer|min:1',
        'custom_description' => 'nullable|string|max:1000',
    ]);

    Order::create([
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'product_id' => $product->id,
        'quantity' => $validated['quantity'],
        'custom_description' => $validated['custom_description'] ?? null,
        'status' => 'pending',
    ]);


        return redirect()
            ->route('home')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}