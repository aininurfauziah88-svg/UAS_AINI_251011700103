
@extends('layouts.app')

@section('title', 'Tambah Aplikasi')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px;">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">Tambah Aplikasi Mobile</h3>

            <form action="{{ route('aplikasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">ID Aplikasi</label>
                    <input type="text" name="id_aplikasi" class="form-control"
                           value="{{ old('id_aplikasi') }}" placeholder="Contoh: APP001">
                    @error('id_aplikasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Aplikasi</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input type="text" name="nama_aplikasi" class="form-control"
                           value="{{ old('nama_aplikasi') }}">
                    @error('nama_aplikasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Developer</label>
                    <input type="text" name="developer" class="form-control"
                           value="{{ old('developer') }}">
                    @error('developer')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Versi</label>
                    <input type="text" name="versi" class="form-control"
                           value="{{ old('versi') }}">
                    @error('versi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('aplikasi.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection
