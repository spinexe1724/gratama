@extends('layouts.app')

@section('title', 'Career')

@section('content')

<div class="container">
    <a href="/admin/careers" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('careers.update', $career->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Posisi yang Dibutuhkan</label>
                    <input type="text" class="form-control" name="title" placeholder="Posisi yang Dibutuhkan" value="{{ $career->title }}">
                </div>
                @error('title')
                <small style="color:red">{{$message}}</small>
                @enderror

                 <div class="form-group">
                    <label for="">Lokasi Penempatan</label>
                    <input type="text" class="form-control" name="location" placeholder="Lokasi" value="{{ $career->location }}">
                </div>
                @error('location')
                <small style="color:red">{{$message}}</small>
                @enderror

                <div class="form-group">
                    <label for="">Divisi</label>
                    <input type="text" class="form-control" name="division" placeholder="Divisi" value="{{ $career->division }}">
                </div>
                @error('division')
                <small style="color:red">{{$message}}</small>
                @enderror

                 <div class="form-group">
                    <label for="">Persyaratan</label>
                    <textarea name="qualification" id="" cols="30" rows="10" class="form-control" placeholder="Kualifikasi Pekerjaan">{{ $career->qualification }}</textarea>
                </div>
                @error('qualification')
                <small style="color:red">{{$message}}</small>
                @enderror
  <div class="form-group">
                    <label for="">Min. Pendidikan</label>
                    <input type="text" class="form-control" name="education" placeholder="Divisi" value="{{ $career->education }}">
                </div>
                @error('division')
                <small style="color:red">{{$message}}</small>
                @enderror
                <div class="form-group">
                    <label for="">Tentang Pekerjaan</label>
                    <textarea name="job_description" id="" cols="30" rows="10" class="form-control" placeholder="Deskripsi Pekerjaan">{{ $career->job_description }}</textarea>
                </div>
                @error('job_description')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="form-group">
                    <label for="">Tanggal Dibutuhkan</label>
                    <input type="date" class="form-control" name="open_date" placeholder="Tanggal Dibutuhkan" value="{{ $career->open_date }}">
                </div>
                @error('open_date')
                <small style="color:red">{{$message}}</small>
                @enderror
                
                 <div class="form-group">
    <label for="penempatan" class="form-label">Penempatan</label>
    <select class="form-control @error('penempatan') is-invalid @enderror" id="penempatan" name="penempatan" required>

        <!-- Opsi "Pilih" tidak lagi 'selected' secara default -->
        <option value="" disabled>Pilih Penempatan</option>

        <!-- 
          Logika 'selected':
          Gunakan old('penempatan', $career->penempatan)
          - old('penempatan') akan dipakai jika validasi gagal (saat user submit edit)
          - $career->penempatan akan dipakai saat form pertama kali dimuat
        -->
        
        <option value="Kantor Pusat" 
          {{ old('penempatan', $career->penempatan) == 'Kantor Pusat' ? 'selected' : '' }}>
          Kantor Pusat
        </option>
        
        <option value="Kantor Cabang" 
          {{ old('penempatan', $career->penempatan) == 'Kantor Cabang' ? 'selected' : '' }}>
          Kantor Cabang
        </option>
        
    </select>
    @error('penempatan')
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
<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>

@endsection
