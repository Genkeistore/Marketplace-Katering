@extends('layouts.app')

@section('title', 'Invoice ' . $order->invoice_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
                    <div>
                        <h4 class="mb-1">INVOICE</h4>
                        <p class="text-muted mb-0">{{ $order->invoice_number }}</p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary fs-6">{{ strtoupper($order->status) }}</span>
                        <p class="small text-muted mb-0 mt-1">Tanggal Pesan: {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Dari (Katering):</h6>
                        <p class="fw-bold mb-0">{{ $order->merchantProfile->company_name }}</p>
                        <p class="small mb-0">{{ $order->merchantProfile->address }}, {{ $order->merchantProfile->city }}</p>
                        <p class="small mb-0">Kontak: {{ $order->merchantProfile->contact }}</p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <h6 class="text-muted">Untuk (Customer / Kantor):</h6>
                        <p class="fw-bold mb-0">{{ $order->customer->name }}</p>
                        <p class="small mb-0">{{ $order->customer->email }}</p>
                        <p class="small mb-0">Tanggal Pengiriman: <strong>{{ $order->delivery_date->format('d M Y') }}</strong></p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th class="text-end">Harga / Porsi</th>
                            <th class="text-center">Jumlah Porsi</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $order->menu->name }}</strong><br>
                                <small class="text-muted">{{ $order->menu->category }}</small>
                            </td>
                            <td class="text-end">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $order->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Tagihan</th>
                            <th class="text-end fs-5 text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-between mt-4 d-print-none">
                    <a href="{{ auth()->user()->role === 'merchant' ? route('merchant.orders.index') : route('customer.orders.index') }}" class="btn btn-outline-secondary">
                        Kembali
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection