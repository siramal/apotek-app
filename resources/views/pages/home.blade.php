@extends('layouts.layout')

@section('content')
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        
    @endif
    <h1>Selamat Datang {{ Auth::user()->name }}</h1>
    <br>
    <h4>Anda sebagai {{ Auth::user()->role }}</h4>
@endsection
