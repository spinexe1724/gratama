@extends('layouts.app')

@section('title', 'Career')

@section('content')

<div class="container">
    <a href="/admin/careers" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('careers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="">Posisi yang Dibutuhkan</label>
                    <input type="text" class="form-control" name="title" placeholder="Posisi yang Dibutuhkan">
                </div>
                @error('title')
                <small style="color:red">{{$message}}</small>
                @enderror
                  @csrf
                <div class="form-group">
                    <label for="">Lokasi Penempatan</label>
                    <input type="text" class="form-control" name="location" placeholder="Lokasi Penempatan">
                </div>
                @error('location')
                <small style="color:red">{{$message}}</small>
                @enderror
                  <div class="form-group">
                    <label for="">Divisi</label>
                    <input type="text" class="form-control" name="division" placeholder="Divisi">
                </div>
                @error('division')
                <small style="color:red">{{$message}}</small>
                @enderror
                   <div class="form-group">
                    <label for="">Min. Pendidikan</label>
                    <input type="text" class="form-control" name="education" placeholder="Min. Pendidikan">
                </div>
                @error('education')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="form-group">
                    <label for="">Persyaratan</label>
                    <textarea name="qualification" id="" cols="30" rows="10" class="form-control" placeholder="Persyaratan"></textarea>
                </div>
                @error('job_description')
                <small style="color:red">{{$message}}</small>
                @enderror
              
                <div class="form-group">
                    <label for="">Tentang Pekerjaan</label>
                    <textarea name="job_description" id="" cols="30" rows="10" class="form-control" placeholder="Tentang Pekerjaan"></textarea>
                </div>
                @error('job_description')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="form-group">
                    <label for="">Tanggal Dibutuhkan</label>
                    <input type="date" class="form-control" name="open_date" placeholder="Tanggal Dibutuhkan">
                </div>
                @error('open_date')
                <small style="color:red">{{$message}}</small>
                @enderror
                 <div class="form-group">
                    <label for="penempatan" class="form-label">Penempatan</label>
                    <select class="form-control @error('penempatan') is-invalid @enderror" id="penempatan" name="penempatan" required>
                        <option value="" disabled selected>Pilih Penempatan</option>
                            <option value="Kantor Pusat">Kantor Pusat</option>
                            <option value="Kantor Cabang">Kantor Cabang</option>
                        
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

@endsection
