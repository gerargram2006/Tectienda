@extends('layouts.app')

@section('titulo', 'Reporte del Gerente')

@section('contenido')
    @php
        $totalPedidos = $pedidos->count();
        $montoTotal = $pedidos->sum('total');
        $totalSinCompras = $sinCompras->count();
    @endphp

    <div class="encabezado-seccion">
        <div>
            <h1>Reporte del Gerente</h1>
            <p class="hero-subtitulo">
                Resumen de pedidos por cliente (<code>join</code>) y detección de clientes inactivos (<code>leftJoin</code>) — acceso protegido para empleados.
            </p>
        </div>
    </div>

    <div class="resumen-strip">
        <div class="resumen-chip">
            <span class="chip-num">{{ $totalPedidos }}</span>
            <span class="chip-label">Pedidos registrados</span>
        </div>
        <div class="resumen-chip">
            <span class="chip-num" style="color: #059669;">S/ {{ number_format($montoTotal, 2) }}</span>
            <span class="chip-label">Total facturado</span>
        </div>
        <div class="resumen-chip">
            <span class="chip-num" style="color: #d97706;">{{ $totalSinCompras }}</span>
            <span class="chip-label">Clientes sin compras</span>
        </div>
    </div>

    <h2>Historial de Pedidos</h2>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Fecha del pedido</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedidos as $p)
                    <tr>
                        <td style="font-weight: 600; color: #16203a;">{{ $p->cliente }}</td>
                        <td>{{ $p->fecha }}</td>
                        <td style="text-align: right; font-weight: 700; color: var(--primario);">S/ {{ number_format($p->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 1.5rem; color: var(--texto-suave);">
                            Aún no hay pedidos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if ($totalPedidos > 0)
                <tfoot>
                    <tr>
                        <td colspan="2">Total general de ventas</td>
                        <td style="text-align: right;">S/ {{ number_format($montoTotal, 2) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <h2>Clientes sin Compras Registradas</h2>
    <ul>
        @forelse($sinCompras as $c)
            <li>
                <div class="integrante-cabecera">
                    <div class="integrante-avatar" style="background: #fef3c7; color: #b45309;">{{ mb_strtoupper(mb_substr($c->nombre, 0, 1)) }}</div>
                    <div>
                        <strong>{{ $c->nombre }}</strong>
                        <span style="display: block; font-size: 0.82rem; color: var(--texto-suave);">Sin pedidos asociados</span>
                    </div>
                </div>
            </li>
        @empty
            <li>Todos los clientes tienen al menos un pedido registrado.</li>
        @endforelse
    </ul>
@endsection
