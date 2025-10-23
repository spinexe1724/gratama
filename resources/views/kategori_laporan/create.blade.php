@extends('layouts.app')

@section('title', 'Data Kategori Laporan')

@section('content')

<div class="container">
    <a href="/admin/kategori_laporans" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('kategori_laporans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                 
                <div class="form-group">
                    <label for="">Nama Kategori</label>
                    <input type="text" class="form-control" name="nama_kategori" placeholder="Judul">
                </div>
                @error('title')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="image">
                </div>
                @error('image')
                <small style="color:red">{{$message}}</small>
                @enderror
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
