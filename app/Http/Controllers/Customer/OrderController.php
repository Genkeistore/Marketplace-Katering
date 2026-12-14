<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['menu', 'merchantProfile'])
            ->latest()
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function create(Menu $menu)
    {
        $menu->load('merchantProfile');
        return view('customer.orders.create', compact('menu'));
    }

    public function store(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $unitPrice = $menu->price;
        $totalPrice = $unitPrice * $validated['quantity'];

        $order = Order::create([
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'customer_id' => auth()->id(),
            'merchant_profile_id' => $menu->merchant_profile_id,
            'menu_id' => $menu->id,
            'quantity' => $validated['quantity'],
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'delivery_date' => $validated['delivery_date'],
            'status' => 'pending',
        ]);

        return redirect()->route('invoices.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Berikut invoice Anda.');
    }
}