@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
    @php
        $totalItems = $productos->count();
        $disponibles = $productos->where('stock', '>', 0)->count();
        $agotados = $productos->where('stock', '<=', 0)->count();
    @endphp

    <div class="encabezado-seccion">
        <div>
            <h1>Catálogo de TecTienda</h1>
            <p class="hero-subtitulo">
                @auth
                    Modo empleado activo — puedes registrar, editar y eliminar productos del inventario.
                @else
                    Explora nuestra tecnología disponible, revisa su detalle o agrégalos al carrito.
                @endauth
            </p>
        </div>

        @auth
            <div>
                <a href="/productos/create" class="btn-crear">+ Nuevo producto</a>
            </div>
        @endauth
    </div>

    @if (session('mensaje'))
        <div class="flash-exito">
            ✓ {{ session('mensaje') }}
        </div>
    @endif

    <div class="resumen-strip">
        <div class="resumen-chip">
            <span class="chip-num">{{ $totalItems }}</span>
            <span class="chip-label">Total productos</span>
        </div>
        <div class="resumen-chip">
            <span class="chip-num" style="color: #059669;">{{ $disponibles }}</span>
            <span class="chip-label">Con stock</span>
        </div>
        <div class="resumen-chip">
            <span class="chip-num" style="color: #dc2626;">{{ $agotados }}</span>
            <span class="chip-label">Agotados</span>
        </div>
    </div>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td style="font-weight: 600; color: #16203a;">{{ $producto->nombre }}</td>
                        <td style="font-weight: 600;">S/ {{ number_format($producto->precio, 2) }}</td>
                        <td>
                            @if ($producto->stock == 0)
                                <span class="badge-stock badge-agotado">Agotado</span>
                            @elseif ($producto->stock < 5)
                                <span class="badge-stock badge-bajo">{{ $producto->stock }} (¡Últimas!)</span>
                            @else
                                <span class="badge-stock badge-ok">{{ $producto->stock }} disponibles</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="/productos/{{ $producto->id }}" class="btn-ver">Ver</a>
                            <a href="/carrito/{{ $producto->id }}" class="btn-carrito">🛒 Carrito</a>
                            @auth
                                <a href="/productos/{{ $producto->id }}/edit" class="btn-editar">Editar</a>
                                <form method="POST" action="/productos/{{ $producto->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</button>
                                </form>
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem; color: var(--texto-suave);">
                            Todavía no hay productos registrados en el catálogo.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
