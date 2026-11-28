@extends('layouts.app')

@section('titulo', 'Detalle de Integrante')

@section('contenido')
    <div class="encabezado-seccion">
        <div>
            <h1>Detalle del Integrante</h1>
            <p class="hero-subtitulo">Información de perfil y rol asignado dentro del equipo.</p>
        </div>
    </div>

    <div class="detalle-card">
        <div class="detalle-header">
            <div class="integrante-cabecera">
                <div class="integrante-avatar integrante-avatar-lg">{{ mb_strtoupper(mb_substr($integrante->nombre, 0, 1)) }}</div>
                <div>
                    <span class="semana-tag">Integrante #{{ $integrante->id }}</span>
                    <h2 style="margin: 0.4rem 0 0;">{{ $integrante->nombre }}</h2>
                </div>
            </div>
            <div>
                @if ($integrante->rol == 'Coordinador')
                    <span class="rol-badge rol-coordinador">★ Coordinador</span>
                @else
                    <span class="rol-badge">{{ $integrante->rol }}</span>
                @endif
            </div>
        </div>

        <div class="detalle-acciones">
            @auth
                <a href="/integrantes/{{ $integrante->id }}/edit" class="modulo-btn modulo-btn-primario">Editar integrante</a>
            @endauth
            <a href="{{ url('/integrantes') }}" class="modulo-btn modulo-btn-secundario">← Volver a integrantes</a>
        </div>
    </div>
@endsection
