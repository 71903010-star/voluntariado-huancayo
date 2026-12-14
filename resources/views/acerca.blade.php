@extends('layouts.app')

@section('titulo', '¿Cómo funciona?')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">¿Cómo funciona Red Voluntaria Huancayo?</h1>
        <p>
            Muchas organizaciones sociales de Huancayo necesitan manos para sus actividades,
            y muchas personas quieren ayudar pero no saben dónde. Esta plataforma reúne en un solo lugar
            las actividades de voluntariado de organizaciones <strong>verificadas</strong>.
        </p>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h5"><i class="bi bi-person-heart text-rv"></i> Si eres voluntario</h2>
                <ol class="mb-0">
                    <li>Crea tu cuenta y elige el distrito donde vives.</li>
                    <li>Busca actividades por causa o distrito.</li>
                    <li>Postula y espera la confirmación de la organización.</li>
                    <li>Asiste: tus horas quedan registradas y puedes imprimir tu constancia.</li>
                </ol>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h5"><i class="bi bi-building text-rv"></i> Si eres una organización</h2>
                <ol class="mb-0">
                    <li>Crea tu cuenta como organización y completa tus datos.</li>
                    <li>El administrador revisa y verifica tu organización.</li>
                    <li>Publica actividades indicando fecha, lugar y cupos.</li>
                    <li>Acepta a los voluntarios y registra su asistencia.</li>
                </ol>
            </div>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-shield-lock"></i>
            <strong>Tus datos están protegidos.</strong> Solo la organización a la que postulas (y el administrador de la plataforma)
            puede ver tu nombre y contacto, y únicamente para coordinar la actividad. Nunca compartimos tu información con terceros.
        </div>
    </div>
</div>
@endsection
