@extends('landing.layouts.landing')

@section('title', 'Contacto')

@section('header')
    <h1>Contacto</h1>
@endsection

@section('content')
    <section class="contact-page">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d49294.80412754956!2d-0.3187089838578422!3d39.44842129946529!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses!2ses!4v1795957077108!5m2!1ses!2ses"
            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <address>
            <p><strong>Teléfono:</strong> <a href="tel:+34645447812">645 447 812</a></p>
            <p><strong>Email:</strong> <a href="mailto:agenciaViajesCali@ieselgrao.es">agenciaViajesCali@ieselgrao.es</a></p>
            <p><strong>Dirección:</strong> Calle Escalante Nº 8</p>
        </address>
    </section>
@endsection