@extends('layouts.app')

@section('title', 'Data Laporan')

@section('content')

<div class="container">
    <a href="/admin/laporans" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('laporans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                 
                <div class="form-group">
                    <label for="">Nama Laporan</label>
                    <input type="text" class="form-control" name="judul" placeholder="Judul">
                </div>
                @error('title')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="mb-3">
                    <label for="id_category" class="form-label">Kategori</label>
                    <select class="form-control @error('id_category') is-invalid @enderror" id="id_category" name="id_category" required>
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach ($kategories as $kategori)
                            <option value="{{ $kategori->id }}">
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">File Laporan (PDF, Word, Excel)</label>
                    <input class="form-control @error('isi') is-invalid @enderror" type="file" id="isi" name="isi" required>
                     @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
