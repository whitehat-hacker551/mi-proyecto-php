<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
</head>

<body>

    @extends('landing.layouts.landing')
    @section('title', 'Inicio')

    @section('header')
        <h1>Agencia de viajes de David Calinescu</h1>
    @endsection

    @section('content')
        <div>
            <img src="{{ asset('assets/images/logoAvion.jpg') }}" alt="Logo Avion">
            <p>Esta es la página de inicio de Cali.</p>
        </div>

    @endsection

</body>

</html>