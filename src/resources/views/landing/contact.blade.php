<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
</head>

<body>
    @extends('landing.layouts.landing')
    @section('title', 'Contacto')
    @section('header')
        <h1>Contacto</h1>
    @endsection
    @section('content')
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d49294.80412754956!2d-0.3187089838578422!3d39.44842129946529!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses!2ses!4v1795957077108!5m2!1ses!2ses"
            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <p><strong>Teléfono:</strong>645447812</p>
        <p><strong>Email:</strong> agenciaViajesCali@ieselgrao.es</p>
        <p><strong>Dirección:</strong>Calle Escalante Nº8</p>
    @endsection
</body>

</html>