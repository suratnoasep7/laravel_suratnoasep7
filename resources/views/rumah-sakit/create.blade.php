@extends('layouts.app')

@section('title', 'Tambah Rumah Sakit')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <h2>Tambah Data Rumah Sakit</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('rumah-sakit.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_rumah_sakit" class="form-label">Nama Rumah Sakit</label>
                <input type="text" class="form-control @error('nama_rumah_sakit') is-invalid @enderror"
                       id="nama_rumah_sakit" name="nama_rumah_sakit" value="{{ old('nama_rumah_sakit') }}" required>
                @error('nama_rumah_sakit')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control @error('alamat') is-invalid @enderror"
                          id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                       id="telepon" name="telepon" value="{{ old('telepon') }}" required>
                @error('telepon')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
