@extends('layouts.app')

@section('titulo', 'Detalle de Producto')

@section('contenido')
    <div class="encabezado-seccion">
        <div>
            <h1>Detalle del Producto</h1>
            <p class="hero-subtitulo">Ficha técnica e información de disponibilidad en almacén.</p>
        </div>
    </div>

    <div class="detalle-card">
        <div class="detalle-header">
            <div>
                <span class="semana-tag">ID #{{ $producto->id }}</span>
                <h2 style="margin: 0.5rem 0 0;">{{ $producto->nombre }}</h2>
            </div>
            <div class="precio-destacado">S/ {{ number_format($producto->precio, 2) }}</div>
        </div>

        <div class="detalle-grid">
            <div class="detalle-item">
                <span class="detalle-label">Estado de inventario</span>
                <div>
                    @if ($producto->stock == 0)
                        <span class="badge-stock badge-agotado">Agotado (0 unidades)</span>
                    @elseif ($producto->stock < 5)
                        <span class="badge-stock badge-bajo">¡Últimas unidades! ({{ $producto->stock }})</span>
                    @else
                        <span class="badge-stock badge-ok">Disponible ({{ $producto->stock }} unidades)</span>
                    @endif
                </div>
            </div>
            <div class="detalle-item">
                <span class="detalle-label">Endpoint API REST</span>
                <div><code>GET /api/productos/{{ $producto->id }}</code></div>
            </div>
        </div>

        <div class="detalle-acciones">
            <a href="/carrito/{{ $producto->id }}" class="btn-crear">🛒 Agregar al carrito</a>
            @auth
                <a href="/productos/{{ $producto->id }}/edit" class="modulo-btn modulo-btn-primario">Editar producto</a>
            @endauth
            <a href="{{ url('/productos') }}" class="modulo-btn modulo-btn-secundario">← Volver al catálogo</a>
        </div>
    </div>
@endsection
