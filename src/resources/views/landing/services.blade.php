
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios</title>
    <link rel="stylesheet" href="{{ asset('assets/css/services.css') }}">

</head>
<body>
  @extends('landing.layouts.landing')

@section('title', 'Servicios')

@section('header')
    <h1>Servicios de Cali</h1>
@endsection

@section('content')
<div>
<x-card title="Barcelona" imagen="assets/images/Barcelona.webp" precio="300€" duracion="10 horas"   >
    <button type="button" onclick="window.location.href='https://es.wikipedia.org/wiki/Barcelona'">
        Ver más
</button>
    
</x-card>
<x-card title="Extremadura" imagen="assets/images/Extremadura.jpeg" precio="400€" duracion="3 horas"  >
    <button type="button" onclick="window.location.href='https://es.wikipedia.org/wiki/Extremadura'">
        Ver más
</button>
</x-card>
<x-card title="Valencia" imagen="assets/images/Valencia.jpeg" precio="500€" duracion="12 horas"   >
   <button type="button" onclick="window.location.href='https://es.wikipedia.org/wiki/Valencia'">
        Ver más
</button>
</x-card>
</div>  
@endsection

</body>
</html>