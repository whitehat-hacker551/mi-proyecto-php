
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('assets/css/services.css') }}">

</head>
<body>
  @extends('landing.layouts.landing')

@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
<div>
<x-card title="Barcelona" imagen="assets/images/Barcelona.webp" precio="300€" duracion="10 horas"   >
</x-card>
<x-card title="Extremadura" imagen="assets/images/Extremadura.jpeg" precio="400€" duracion="3 horas"  >
</x-card>
<x-card title="Valencia" imagen="assets/images/Valencia.jpeg" precio="500€" duracion="12 horas"   >
</x-card>
</div>  
@endsection

</body>
</html>