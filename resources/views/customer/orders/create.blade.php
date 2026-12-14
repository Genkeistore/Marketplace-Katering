@extends('layouts.app')

@section('title', 'Pesan Menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Form Pemesanan Katering</h4>

                <div class="p-3 bg-light rounded mb-4">
                    <h5 class="mb-1">{{ $menu->name }}</h5>
                    <p class="small text-muted mb-1">
                        {{ $menu->merchantProfile->company_name }} — {{ $menu->merchantProfile->city }}
                    </p>
                    <p class="fw-bold text-primary mb-0">
                        Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi
                    </p>
                </div>

                <form method="POST" action="{{ route('customer.orders.store', $menu) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah Porsi</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 10) }}" min="1" class="form-control @error('quantity') is-invalid @enderror" required>
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pengiriman</label>
                        <input type="date" name="delivery_date" value="{{ old('delivery_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="form-control @error('delivery_date') is-invalid @enderror" required>
                        @error('delivery_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-secondary d-flex justify-content-between align-items-center">
                        <span>Estimasi Total:</span>
                        <strong id="totalPreview">Rp {{ number_format($menu->price * old('quantity', 10), 0, ',', '.') }}</strong>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Buat Pesanan & Invoice</button>
                        <a href="{{ route('customer.catalog') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const unitPrice = {{ $menu->price }};
    const qtyInput = document.getElementById('quantity');
    const totalPreview = document.getElementById('totalPreview');

    qtyInput.addEventListener('input', () => {
        const qty = Math.max(0, parseInt(qtyInput.value || 0, 10));
        totalPreview.textContent = 'Rp ' + (qty * unitPrice).toLocaleString('id-ID');
    });
</script>
@endsection