
@extends('layouts.app')

@section('title', 'Edit Aplikasi')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 750px;">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">Edit Aplikasi Mobile</h3>

            <form action="{{ route('aplikasi.update', $aplikasi->id) }}"
                  method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">ID Aplikasi</label>
                    <input type="text" name="id_aplikasi" class="form-control"
                           value="{{ old('id_aplikasi', $aplikasi->id_aplikasi) }}">
                    @error('id_aplikasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if($aplikasi->gambar)
                        <img src="{{ asset('storage/'.$aplikasi->gambar) }}"
                             width="120" class="rounded mb-2">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif

                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input type="text" name="nama_aplikasi" class="form-control"
                           value="{{ old('nama_aplikasi', $aplikasi->nama_aplikasi) }}">
                    @error('nama_aplikasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Developer</label>
                    <input type="text" name="developer" class="form-control"
                           value="{{ old('developer', $aplikasi->developer) }}">
                    @error('developer')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Versi</label>
                    <input type="text" name="versi" class="form-control"
                           value="{{ old('versi', $aplikasi->versi) }}">
                    @error('versi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $aplikasi->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('aplikasi.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection
