@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h4 class="mb-3">Riwayat Pesanan Saya</h4>

@if ($orders->isEmpty())
    <div class="alert alert-info">
        Belum ada pesanan. <a href="{{ route('customer.catalog') }}">Cari katering sekarang</a>.
    </div>
@else
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Invoice</th>
                    <th>Katering</th>
                    <th>Menu</th>
                    <th>Porsi</th>
                    <th>Tgl Kirim</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->invoice_number }}</td>
                        <td>{{ $order->merchantProfile->company_name }}</td>
                        <td>{{ $order->menu->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->delivery_date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                        <td>
                            <a href="{{ route('invoices.show', $order) }}" class="btn btn-sm btn-outline-primary">Lihat Invoice</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection