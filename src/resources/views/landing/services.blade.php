@extends('landing.layouts.landing')

@section('title', 'Servicios')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/services.css') }}">
@endsection

@section('header')
    <h1>Servicios de Cali</h1>
@endsection

@section('content')
    <section>
        <x-card
            title="Barcelona"
            imagen="assets/images/Barcelona.webp"
            precio="300€"
            duracion="10"
            descripcion="Arquitectura modernista, playas urbanas y gastronomía mediterránea."
        >
            <a class="card-link" href="https://es.wikipedia.org/wiki/Barcelona">Ver más</a>
        </x-card>

        <x-card
            title="Extremadura"
            imagen="assets/images/Extremadura.jpeg"
            precio="400€"
            duracion="5"
            descripcion="Naturaleza, pueblos con historia y monumentos de gran patrimonio."
        >
            <a class="card-link" href="https://es.wikipedia.org/wiki/Extremadura">Ver más</a>
        </x-card>

        <x-card
            title="Valencia"
            imagen="assets/images/Valencia.jpeg"
            precio="500€"
            duracion="12"
            descripcion="Ciudad de las Artes, playas y una tradición culinaria mundialmente conocida."
        >
            <a class="card-link" href="https://es.wikipedia.org/wiki/Valencia">Ver más</a>
        </x-card>
    </section>
@endsection