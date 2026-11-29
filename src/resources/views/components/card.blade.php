<link rel="stylesheet" href="{{ asset('assets/css/card.css') }}">
@props(['title','imagen','precio','duracion'])
<div class="card">
    @isset($title)
    <h2>{{ $title }}</h2>
    @endisset
    <div>
    @isset($title)
    <p>Descripción breve de {{ $title }}</p>
    @endisset

    @isset($duracion)
    <p>Duración del viaje:{{ $duracion }}</p>
    @endisset

    @isset($imagen)
        <img src="{{ asset($imagen) }}" alt="Servicio">
    @endisset

    @isset($precio)
    <p>
    {{ $precio }}
    </p>
    @endisset
    </div>
    <div>
        <Button>Ver más</Button>
    </div>
    
</div>