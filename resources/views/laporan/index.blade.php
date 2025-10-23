@extends('layouts.app')

@section('title', 'Data Laporan')

@section('content')

<div class="container">
    <a href="/admin/laporans/create" class="btn btn-primary mb-1">Tambah Data</a>

    @if ($message = Session::get('message'))
        <div class="alert alert-success">
            <strong>Berhasil</strong>
            <p>{{$message}}</p>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Laporan</th>
                    <th>Kategori Laporan</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                    @forelse ($laporans as $laporan)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $laporan->judul }}</td>
                    <td>{{ $laporan->kategoriLaporan->nama_kategori ?? 'N/A' }}</td>
                    <td><a href="{{ asset('storage/' . $laporan->isi) }}" target="_blank">Lihat File</a></td>

                    <td>
                        <a href="{{ route('laporans.edit', $laporan->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('laporans.destroy', $laporan->id) }}" method="POST">
                        @csrf    
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                 <tr>
                            <td colspan="5" class="text-center">Tidak ada data laporan.</td>
                        </tr>
                    @endforelse
            </tbody>
        </table>
    </div>      
</div>

@endsection