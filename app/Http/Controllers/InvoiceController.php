<?php

namespace App\Http\Controllers;

use App\Models\Order;

class InvoiceController extends Controller
{
    public function show(Order $order)
    {
        $user = auth()->user();

        $isCustomerOwner = $order->customer_id === $user->id;
        $isMerchantOwner = $user->merchantProfile && $order->merchant_profile_id === $user->merchantProfile->id;

        if (! $isCustomerOwner && ! $isMerchantOwner) {
            abort(403, 'Anda tidak berhak mengakses invoice ini.');
        }

        $order->load(['customer', 'merchantProfile', 'menu']);

        return view('invoices.show', compact('order'));
    }
}