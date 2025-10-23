@extends('layouts.app')

@section('title', 'Data Career')

@section('content')

<div class="container">
    <a href="/admin/careers/create" class="btn btn-primary mb-1">Tambah Data</a>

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
                    <th>Posisi</th>
                    <th>Divisi</th>
                    <th>Lokasi</th>
                    <th>Penempatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($careers as $career)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $career->title }}</td>
                    <td>{{ $career->division }}</td>
                    <td>{{ $career->location }}</td>
                    <td>{{ $career->penempatan }}</td>
                    <td>
                        <a href="{{ route('careers.edit', $career->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('careers.destroy', $career->id) }}" method="POST">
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