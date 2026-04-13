@extends('layout')

@section('content')
    @if (session('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif
        <h1>Selamat Datang, {{Auth::user()->name}} as {{Auth::user()->role}}</h1>
@endsection

