@extends('layouts.app')

@section('title', 'Data Laporan')

@section('content')

<div class="container">
    <a href="/admin/laporans" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('laporans.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf


                 <div class="form-group">
                    <label for="">Nama Laporan</label>
                    <input type="text" class="form-control" name="judul" placeholder="Nama Laporan" value="{{ $laporan->judul }}">
                </div>
                @error('judul')
                <small style="color:red">{{$message}}</small>
                @enderror

                
                <div class="mb-3">
                    <label for="id_category" class="form-label">Kategori</label>
                    <select class="form-control @error('id_category') is-invalid @enderror" id="id_category" name="id_category" required>
                        @foreach ($kategories as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('id_category', $laporan->id_category) == $kategori->id ? 'selected' : '' }}>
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
                    <p class="text-muted small">File saat ini: <a href="{{ asset('storage/' . $laporan->isi) }}" target="_blank">{{ $laporan->isi }}</a></p>
                    <input class="form-control @error('isi') is-invalid @enderror" type="file" id="isi" name="isi">
                    <div class="form-text">Kosongkan jika tidak ingin mengubah file.</div>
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
