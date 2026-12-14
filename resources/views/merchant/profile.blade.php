@extends('layouts.app')

@section('title', 'Profil Katering')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Profil Katering (Merchant)</h4>
                <form method="POST" action="{{ route('merchant.profile.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Perusahaan Katering</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name ?? '') }}" class="form-control @error('company_name') is-invalid @enderror" required>
                        @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kota / Lokasi</label>
                            <input type="text" name="city" value="{{ old('city', $profile->city ?? '') }}" placeholder="Contoh: Jakarta Selatan" class="form-control @error('city') is-invalid @enderror" required>
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kontak (Telepon / WhatsApp)</label>
                            <input type="text" name="contact" value="{{ old('contact', $profile->contact ?? '') }}" class="form-control @error('contact') is-invalid @enderror" required>
                            @error('contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $profile->address ?? '') }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Katering</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description ?? '') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection