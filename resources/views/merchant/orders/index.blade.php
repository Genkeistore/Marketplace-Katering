@extends('layouts.app')

@section('title', 'Daftar Order Masuk')

@section('content')
<h4 class="mb-3">Daftar Order Masuk</h4>

@if ($orders->isEmpty())
    <div class="alert alert-info">Belum ada pesanan masuk dari kantor/customer.</div>
@else
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Invoice</th>
                    <th>Customer</th>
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
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->menu->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->delivery_date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('merchant.orders.status', $order) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                            {{ ucfirst($st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $order) }}" class="btn btn-sm btn-outline-primary">Invoice</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection