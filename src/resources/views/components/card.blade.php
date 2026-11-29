@props(['title', 'imagen', 'precio', 'duracion', 'descripcion'])

<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset

    @isset($imagen)
        <img src="{{ asset($imagen) }}" alt="Vista de {{ $title }}">
    @endisset

    <div class="card-content">
        @isset($descripcion)
            <p>{{ $descripcion }}</p>
        @endisset

        @isset($duracion)
            <p><strong>Duración:</strong> {{ $duracion }} días</p>
        @endisset

        @isset($precio)
            <p><strong>Precio:</strong> {{ $precio }}</p>
        @endisset

        {{ $slot }}
    </div>
</div>