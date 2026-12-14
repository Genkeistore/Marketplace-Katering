@extends('layouts.app')

@section('title', 'Cari Katering')

@section('content')
<h4 class="mb-3">Cari Katering & Menu Makan Siang</h4>

<form method="GET" action="{{ route('customer.catalog') }}" class="card card-body shadow-sm mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama menu atau katering...">
        </div>
        <div class="col-md-3">
            <select name="city" class="form-select">
                <option value="">Semua Lokasi</option>
                @foreach ($cities as $city)
                    <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Jenis Makanan</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
            <a href="{{ route('customer.catalog') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

@if ($menus->isEmpty())
    <div class="alert alert-info">Belum ada menu katering yang sesuai dengan pencarian Anda.</div>
@else
    <div class="row g-3">
        @foreach ($menus as $menu)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if ($menu->photo)
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $menu->name }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">{{ $menu->category }}</span>
                            <small class="text-muted">{{ $menu->merchantProfile->city }}</small>
                        </div>
                        <h5 class="card-title mb-1">{{ $menu->name }}</h5>
                        <p class="small text-muted mb-2">Oleh: <strong>{{ $menu->merchantProfile->company_name }}</strong></p>
                        <p class="card-text small flex-grow-1">{{ $menu->description }}</p>
                        <p class="fw-bold text-primary mb-3">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
                        <a href="{{ route('customer.orders.create', $menu) }}" class="btn btn-primary w-100">Pesan Menu Ini</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection