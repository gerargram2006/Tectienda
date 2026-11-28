@extends('layouts.app')

@section('titulo', 'Estado del Carrito')

@section('contenido')
    <div class="detalle-card" style="max-width: 600px; margin: 1rem auto;">
        <div class="detalle-header" style="margin-bottom: 1.25rem;">
            <div>
                <span class="semana-tag">Carrito de compras</span>
                <h2 style="margin: 0.45rem 0 0;">🛒 Estado de tu selección</h2>
            </div>
        </div>

        @if($exito)
            <div class="alert-success">
                <strong>¡Producto agregado!</strong> {{ $mensaje }}
            </div>
        @else
            <div class="alert-danger">
                <strong>Stock insuficiente:</strong> {{ $mensaje }}
            </div>
        @endif

        <div class="detalle">
            <div class="detalle-grid">
                <div class="detalle-item">
                    <span class="detalle-label">Producto</span>
                    <strong>{{ $producto->nombre }}</strong>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Precio unitario</span>
                    <strong style="color: var(--primario);">S/ {{ number_format($producto->precio, 2) }}</strong>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">Stock en almacén</span>
                    <strong>{{ $producto->stock }} unidades</strong>
                </div>
            </div>
        </div>

        <div class="detalle-acciones">
            <a href="/productos" class="btn-crear">← Seguir viendo productos</a>
            <a href="/productos/{{ $producto->id }}" class="modulo-btn modulo-btn-secundario">Ver detalle</a>
        </div>
    </div>
@endsection
