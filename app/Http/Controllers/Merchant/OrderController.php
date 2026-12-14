<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->merchantProfile;
        if (! $profile) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Lengkapi profil katering terlebih dahulu.');
        }

        $orders = $profile->orders()
            ->with(['customer', 'menu'])
            ->latest()
            ->get();

        return view('merchant.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $profile = auth()->user()->merchantProfile;
        if (! $profile || $order->merchant_profile_id !== $profile->id) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}