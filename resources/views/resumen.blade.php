@extends('layouts.app')

@section('titulo', 'Tablero de Progreso')

@section('contenido')
    <div class="encabezado-seccion">
        <div>
            <h1>Tablero General de TecTienda</h1>
            <p class="hero-subtitulo">
                Resumen unificado de la plataforma web y servicios REST construidos a lo largo de las <strong>Semanas 9 a 16</strong>.
            </p>
        </div>
        <div>
            @auth
                <span class="estado-sesion estado-auth">🟢 Sesión activa: {{ Auth::user()->name }}</span>
            @else
                <span class="estado-sesion estado-guest">⚪ Modo visitante (acceso público)</span>
            @endauth
        </div>
    </div>

    <!-- Indicadores numéricos en vivo desde MySQL -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-valor" style="color: var(--primario);">{{ $totalProductos }}</div>
            <div class="kpi-etiqueta">Productos en catálogo</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-valor" style="color: #7c3aed;">{{ $totalIntegrantes }}</div>
            <div class="kpi-etiqueta">Integrantes del equipo</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-valor" style="color: #0891b2;">{{ $totalClientes }}</div>
            <div class="kpi-etiqueta">Clientes registrados</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-valor" style="color: #0284c7;">{{ $totalPedidos }}</div>
            <div class="kpi-etiqueta">Pedidos registrados</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-valor" style="color: #059669;">S/ {{ number_format($totalVentas, 2) }}</div>
            <div class="kpi-etiqueta">Ventas acumuladas</div>
        </div>
    </div>

    <h2>Recorrido y Módulos del Proyecto</h2>

    <div class="modulos-grid">
        <!-- Semanas 9 y 10 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semanas 9 – 10</span>
                <span class="acceso-tag acceso-publico">Público</span>
            </div>
            <h3>🧱 Estructura Base y Vistas Blade</h3>
            <p>
                Layout maestro (<code>layouts.app</code>), migraciones iniciales de <code>productos</code> e <code>integrantes</code> y vistas públicas con componentes Blade.
            </p>
            <div class="modulo-acciones">
                <a href="/productos" class="modulo-btn modulo-btn-primario">Ver catálogo</a>
                <a href="/integrantes" class="modulo-btn modulo-btn-secundario">Ver equipo</a>
            </div>
        </div>

        <!-- Semanas 11 y 12 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semanas 11 – 12</span>
                <span class="acceso-tag acceso-auth">CRUD · Eloquent</span>
            </div>
            <h3>📦 Gestión CRUD de Productos</h3>
            <p>
                Flujo completo de creación, edición y eliminación en <code>ProductoController</code> con protección <code>@@csrf</code> y consultas Eloquent (<code>all</code>, <code>findOrFail</code>, <code>create</code>).
            </p>
            <div class="modulo-acciones">
                <a href="/productos" class="modulo-btn modulo-btn-primario">Explorar productos</a>
                @auth
                    <a href="/productos/create" class="modulo-btn modulo-btn-acento">+ Nuevo producto</a>
                @else
                    <a href="/login" class="modulo-btn modulo-btn-secundario">🔒 Ingresar para editar</a>
                @endauth
            </div>
        </div>

        <!-- Semana 13 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semana 13</span>
                <span class="acceso-tag acceso-publico">Validación + Carrito</span>
            </div>
            <h3>🛡️ Validaciones, Clientes y Carrito</h3>
            <p>
                Migración de <code>clientes</code> con DNI único y columna <code>email</code>, reglas de validación en formularios y verificación de stock al agregar al carrito.
            </p>
            <div class="modulo-acciones">
                <a href="/productos" class="modulo-btn modulo-btn-primario">Probar carrito</a>
                @auth
                    <a href="/integrantes/create" class="modulo-btn modulo-btn-secundario">+ Nuevo integrante</a>
                @endauth
            </div>
        </div>

        <!-- Semana 14 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semana 14</span>
                <span class="acceso-tag acceso-auth">Query Builder</span>
            </div>
            <h3>📊 El Reporte del Gerente</h3>
            <p>
                Tablas <code>pedidos</code> y <code>categoria_id</code> en productos, consultas con <code>join</code> para ventas por cliente y <code>leftJoin</code> para detectar clientes sin compras.
            </p>
            <div class="modulo-acciones">
                <a href="/reporte" class="modulo-btn modulo-btn-primario">
                    @auth Ver reporte @else 🔒 Ver reporte (Login) @endauth
                </a>
            </div>
        </div>

        <!-- Semana 15 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semana 15</span>
                <span class="acceso-tag acceso-auth">Middleware auth/guest</span>
            </div>
            <h3>🔐 TecTienda Solo para Empleados</h3>
            <p>
                Empleados registrados con hash Bcrypt, <code>LoginController</code>, protección de rutas con middleware <code>auth</code> / <code>guest</code> y vistas dinámicas con <code>@@auth</code>.
            </p>
            <div class="modulo-acciones">
                @guest
                    <a href="/login" class="modulo-btn modulo-btn-acento">Iniciar sesión</a>
                @else
                    <form method="POST" action="/logout" class="form-inline-reset">
                        @csrf
                        <button type="submit" class="modulo-btn modulo-btn-peligro">Cerrar sesión ({{ Auth::user()->name }})</button>
                    </form>
                @endguest
            </div>
        </div>

        <!-- Semana 16 -->
        <div class="modulo-card">
            <div class="modulo-top">
                <span class="semana-tag">Semana 16</span>
                <span class="acceso-tag acceso-api">API REST · JSON</span>
            </div>
            <h3>🔌 El Menú para Llevar (API)</h3>
            <p>
                Servicios REST en <code>routes/api.php</code> con <code>ProductoApiController</code> (<code>GET</code> listado, detalle con 404 y <code>POST</code> con validación 201 / 422).
            </p>
            <div class="api-endpoints">
                <span><code>GET</code> /api/productos</span>
                <span><code>GET</code> /api/productos/{id}</span>
                <span><code>POST</code> /api/productos</span>
            </div>
            <div class="modulo-acciones">
                <a href="/api/productos" target="_blank" class="modulo-btn modulo-btn-primario">Abrir JSON ↗</a>
                <a href="/api/productos/1" target="_blank" class="modulo-btn modulo-btn-secundario">Ver ID 1 ↗</a>
            </div>
        </div>
    </div>
@endsection
