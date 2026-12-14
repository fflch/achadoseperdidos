@extends('laravel-usp-theme::master')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4">{{ config('app.name') }}</h1>
    <p class="lead">Sistema de Achados e Perdidos</p>
    @auth
        <a href="{{ url('/dashboard') }}" class="btn btn-primary mt-3">Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary mt-3">Entrar com Senha Única USP</a>
    @endauth
</div>
@endsection
