@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Menu Katering</h4>
    <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
</div>

@if ($menus->isEmpty())
    <div class="alert alert-info">Belum ada menu. Silakan tambah menu makanan pertama Anda.</div>
@else
    <div class="row g-3">
        @foreach ($menus as $menu)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if ($menu->photo)
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $menu->name }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary align-self-start mb-2">{{ $menu->category }}</span>
                        <h5 class="card-title">{{ $menu->name }}</h5>
                        <p class="card-text small text-muted flex-grow-1">{{ $menu->description }}</p>
                        <p class="fw-bold text-primary mb-3">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('merchant.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('merchant.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection