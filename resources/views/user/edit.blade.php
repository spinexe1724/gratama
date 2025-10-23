@extends('layouts.app')

@section('title', 'Career')

@section('content')

<div class="container">
    <a href="/admin/users" class="btn btn-primary mb-1">Kembali</a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">Nama</label>
                    <input type="text" class="form-control" name="name" placeholder="Nama" value="{{ $user->name }}">
                </div>
                @error('title')
                <small style="color:red">{{$message}}</small>
                @enderror

                 <div class="form-group">
                    <label for="">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Email" value="{{ $user->email }}">
                </div>
                @error('location')
                <small style="color:red">{{$message}}</small>
                @enderror

                 <div class="form-group">
                    <label for="">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Password" value="{{ $user->password }}">
                </div>
                @error('location')
                <small style="color:red">{{$message}}</small>
                @enderror
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>

@endsection
