@extends('layouts.app')

@section('titulo', 'Integrantes')

@section('contenido')
    <div class="encabezado-seccion">
        <div>
            <h1>Nuestro Equipo ({{ $total }} {{ $total == 1 ? 'integrante' : 'integrantes' }})</h1>
            <p class="hero-subtitulo">Conoce a las personas encargadas de diseñar y mantener la plataforma TecTienda.</p>
        </div>
        @auth
            <div>
                <a href="/integrantes/create" class="btn-crear">+ Nuevo integrante</a>
            </div>
        @endauth
    </div>

    @if (session('mensaje'))
        <div class="flash-exito">
            ✓ {{ session('mensaje') }}
        </div>
    @endif

    <ul>
        @forelse ($integrantes as $i)
            <li>
                <div class="integrante-cabecera">
                    <div class="integrante-avatar">{{ mb_strtoupper(mb_substr($i->nombre, 0, 1)) }}</div>
                    <div>
                        <strong style="display: block; font-size: 1.05rem;">{{ $i->nombre }}</strong>
                        @if ($i->rol == 'Coordinador')
                            <span class="rol-badge rol-coordinador">★ Coordinador</span>
                        @else
                            <span class="rol-badge">{{ $i->rol }}</span>
                        @endif
                    </div>
                </div>

                <div class="integrante-acciones">
                    <a href="/integrantes/{{ $i->id }}">Ver detalle</a>
                    @auth
                        <a href="/integrantes/{{ $i->id }}/edit">Editar</a>
                        <form method="POST" action="/integrantes/{{ $i->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar a este integrante?')">
                                Eliminar
                            </button>
                        </form>
                    @endauth
                </div>
            </li>
        @empty
            <li>Aún no hay integrantes registrados.</li>
        @endforelse
    </ul>
@endsection
