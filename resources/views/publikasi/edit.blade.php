@extends('layouts.app')

@section('title', 'Data Publikasi')

@section('content')

<div class="container">
    <a href="/admin/publikasis" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('publikasis.update', $publikasi->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                {{-- Tampilkan gambar saat ini --}}
                <img src="/image/{{ $publikasi->image }}" alt="" class="img-fluid mb-3">

                <div class="form-group">
                    <label for="">Gambar</label>
                    <input type="file" class="form-control" name="image">
                </div>
                @error('image')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul" value="{{ $publikasi->judul }}">
                </div>
                @error('judul')
                <small style="color:red">{{$message}}</small>
                @enderror

                  <div class="form-group">
                    <label for="">Judul</label>
                    <input type="date" class="form-control" name="diterbitkan" placeholder="Diterbitkan" value="{{ $publikasi->diterbitkan }}">
                </div>
                @error('diterbitkan')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="">Deskripsi</label>
                    <textarea name="deskripsi" id="" cols="30" rows="10" class="form-control" placeholder="Deskripsi">{{ $publikasi->deskripsi }}</textarea>
                </div>
                @error('deskripsi')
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
