@extends('layouts.layout')

@section('content')
    <form action="{{ route('manage-account.update', $user['id']) }}" method="POST" class="card p-5">
        @csrf
        @method('PATCH')
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-failed">
                {{ Session::get('failed') }}
            </div>
        @endif

        <div class="form-group">
            <label for="name" class="form-label">Nama: </label>
            <input type="text" id="name" name="name" class="form-control" value="{{ $user['name'] }}">
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email: </label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $user['email'] }}">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="role" class="col-sm-2 col-form-label">Tipe Pengguna: </label>
            <select name="role" id="role" class="form-select">
                <option value="admin" {{ $user['role'] == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="pengguna" {{ $user['role'] == 'pengguna' ? 'selected' : '' }} >Pengguna</option>
                <option value="kasir" {{ $user['role'] == 'kasir' ? 'selected' : '' }}>Kasir</option>
            </select>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror 
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Ubah Password: </label> 
            <input type="password" id="password" name="password" class="form-control" value="{{ $user['password'] }}">
        </div>

        <button type="submit" class="btn btn-primary my-3">Simpan Perubahan</button>
@endsection