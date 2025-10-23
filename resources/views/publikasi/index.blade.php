@extends('layouts.app')

@section('title', 'Data Publikasi')

@section('content')

<div class="container">
    <a href="/admin/publikasis/create" class="btn btn-primary mb-1">Tambah Data</a>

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
                    <th>Judul</th>
                    <th>Diterbitkan</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($publikasis as $publikasi)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $publikasi->judul }}</td>
                    <td>{{ $publikasi->diterbitkan }}</td>
                    <td>{{ $publikasi->deskripsi }}</td>
                    <td>
                        <a href="{{ route('publikasis.edit', $publikasi->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('publikasis.destroy', $publikasi->id) }}" method="POST">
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