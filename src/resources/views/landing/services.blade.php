@extends('landing.layouts.landing')
@section('title', 'Servicios')
@section('header')
    <h1>Servicios</h1>
@endsection
@section('content')

<x-card title="Barcelona" imagen="assets/images/servicios.png" precio="300€" duracion="10 horas"   >
</x-card>
<x-card title="Extremadura" imagen="assets/images/servicios.png" precio="400€" duracion="3 horas"  >
</x-card>
<x-card title="Valencia" imagen="assets/images/servicios.png" precio="500€" duracion="12 horas"   >
</x-card>

@endsection