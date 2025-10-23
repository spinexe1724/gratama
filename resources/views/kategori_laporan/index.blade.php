@extends('layouts.app')

@section('title', 'Data Kategori Laporan')

@section('content')

<div class="container">
    <a href="/admin/kategori_laporans/create" class="btn btn-primary mb-1">Tambah Data</a>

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
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($kategori_laporans as $kategori_laporan)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $kategori_laporan->nama_kategori }}</td>

                    <td>
                        <a href="{{ route('kategori_laporans.edit', $kategori_laporan->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('kategori_laporans.destroy', $kategori_laporan->id) }}" method="POST">
                        @csrf    
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>      
</div>

@endsection