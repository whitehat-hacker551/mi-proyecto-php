@extends('landing.layouts.landing')

@section('title', 'Inicio')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endsection

@section('header')
    <h1>Agencia de viajes de David Calinescu</h1>
@endsection

@section('content')
    <section>
        <img
            src="{{ asset('assets/images/logoAvion.jpg') }}"
            alt="Avión representando a la agencia de viajes"
        >
        <p>Esta es la página principal de la agencia de viajes de David Calinescu.</p>
    </section>
@endsection