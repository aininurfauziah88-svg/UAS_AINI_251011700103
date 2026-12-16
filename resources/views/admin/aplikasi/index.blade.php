
@extends('layouts.app')

@section('title', 'Data Aplikasi Mobile')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold">Data Aplikasi Mobile</h2>
            <p class="text-muted mb-0">Kelola seluruh data aplikasi mobile.</p>
        </div>

        <a href="{{ route('aplikasi.create') }}" class="btn btn-primary">
            + Tambah Aplikasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>ID Aplikasi</th>
                            <th>Nama Aplikasi</th>
                            <th>Developer</th>
                            <th>Versi</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($aplikasis as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/'.$item->gambar) }}"
                                             width="65" height="65"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td>{{ $item->id_aplikasi }}</td>
                                <td>{{ $item->nama_aplikasi }}</td>
                                <td>{{ $item->developer }}</td>
                                <td>{{ $item->versi }}</td>
                                <td>{{ $item->deskripsi }}</td>

                                <td>
                                    <a href="{{ route('aplikasi.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('aplikasi.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada data aplikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
