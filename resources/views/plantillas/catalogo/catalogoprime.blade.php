@php
    $bgColor = $contenido->background ?? '#ffffff';
    $colsec = $contenido->colsecond ?? '#333333';
    $textColor = $contenido->ctexto ?? '#333333';

    $bgsecundario = $color->fondocolor ?? $bgColor;
    $textsubtitulo = $color->text ?? $colsec;
    $textdescrip = $color->secondary ?? $textColor;

    $botonfondo = $color->primary_button ?? $colsec;
    $botontexto = $color->button_text ?? $textColor;

    $headerfondo = $color->header ?? $bgColor;
    $footerfondo = $color->footer ?? $bgColor;

    $whatsNumber = Str::of($contenido->phone ?? '')
        ->replaceMatches('/\D+/', '')
        ->__toString();
@endphp
<x-layouts.plantillacatalogo :titulo="$tituloSEO ?? $titulo" :descripcion="$descripcionSEO" :keywords="$keywordsSEO" :robots="$robots" :imagenOg="$imagenOg"
    :locale="$locale" :backgroud="$contenido->background" :icono="'/storage/' . $contenido->logo_url" :ogUrl="$ogUrl" :ogType="$ogType" :contenido="$contenido"
    :categoriapro="$categoriapro" :color="$color" :horarios="$horarios" :redes="$redes">
    <style>
        :root {
            --brand-background: {{ $bgColor }};
            --brand-secondary: {{ $colsec }};
            --brand-text: {{ $textColor }};

            --brand-background-secundario: {{ $bgsecundario }};
            --brand-text-titulo: {{ $textsubtitulo }};
            --brand-text-descrip: {{ $textdescrip }};

            --brand-primary-button: {{ $botonfondo }};
            --brand-button-text: {{ $botontexto }};

            --brand-header-background: {{ $headerfondo }};
            --brand-footer-background: {{ $footerfondo }};
        }
    </style>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Orbitron:wght@400;500;600;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="{{ asset('estilo/tooplate-stellaris-style.css') }}?v={{ filemtime(public_path('estilo/tooplate-stellaris-style.css')) }}">

    <div class="catalogo-content">
        <canvas id="starfield"></canvas>
        @if ($redes->count() > 0)
            <div class="redes-sociales-sticky">
                <div class="redes-sociales-container">
                    @foreach ($redes as $red)
                        @php
                            $encryptedId = Crypt::encrypt($red->id);
                        @endphp

                        <a href="{{ route('redireccion', $encryptedId) }}" class="red-social-link" target="_blank">
                            @if ($red->image_url)
                                <img src="{{ asset('/storage/' . $red->image_url) }}" alt="{{ $red->nombre }}"
                                    class="red-social-icon">
                            @else
                                <span class="red-social-text">{{ substr($red->nombre, 0, 2) }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <nav id="navbar">
            <div class="nav-container">
                <a href="#home" class="logo-container">
                    <span class="logo-text">{{ $titulo }}</span>
                </a>

                <div class="mobile-menu-toggle" id="mobile-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <div class="nav-menu" id="nav-menu">
                    <ul>
                        <li><a href="#home">HOME</a></li>
                        <li><a href="#nosotros">NOSOTROS</a></li>
                        @if (isset($videos) && $videos->count() > 0)
                            <li><a href="#video">Video institucional</a></li>
                        @endif
                        <li><a href="#catalogo">CATALOGO</a></li>
                        <li><a href="#mapa">MAPA</a></li>
                        <li><a href="#horario">HORARIOS</a></li>
                    </ul>
                </div>
                <button type="button" class="contact-button" onclick="abrirCompartirCatalogo()">
                    <span class="contact-text">
                        <strong>Compartir catálogo</strong>
                    </span>
                </button>
            </div>
        </nav>

        <section id="home" class="hero" style="background-image: url('/storage/{{ $contenido->banner_url }}')">
            <div class="hero-content">
                <h1 class="cosmic-title">{{ $titulo }}</h1>
                <h2 class="cosmic-subtitle">{{ $contenido->subtitulo_hero ?? '' }}</h2>
            </div>
            <div class="logo-perfil">
                <img src="{{ asset('/storage/' . $contenido->logo_url) }}" alt="Logo de perfil">
            </div>
        </section>

        <!-- Modal  -->
        <div id="modalImagen" class="modal">
            <span class="cerrar-modal" onclick="cerrarModal()">&times;</span>
            <img class="modal-contenido" id="imagenModal">
            <div id="tituloModal" class="modal-titulo"></div>
        </div>
        <div id="consultaModal" class="modal-overlay" style="display: none;">
            <div class="modal-content">
                <button class="modal-close" onclick="cerrarConsulta()">&times;</button>

                <h2 id="modalProductoNombre">Consultar producto</h2>
                <img id="modalProductoImagen" src="" alt="" class="modal-imagen">

                <form id="consultaForm" method="POST" target="_blank" action=""
                    onsubmit="setTimeout(() => cerrarConsulta(), 100)">
                    @csrf
                    <input type="hidden" id="productoId" name="producto_id">

                    <div class="form-group">
                        <label for="nombre">Nombre (opcional)</label>
                        <input type="text" name="nombre" id="nombre" class="form-control">
                    </div>

                    <div class="form-group"> <label for="telefono">Teléfono (opcional)</label>
                        <input type="tel" name="telefono" id="telefono" class="form-control"
                            pattern="^\+?[0-9]{7,15}$" maxlength="15" placeholder="Ej: +59112345678">
                        <small class="form-text text-muted">
                            Ingrese un número válido (7–15 dígitos, opcionalmente con +). </small>
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Mensaje</label>
                        <textarea name="mensaje" id="mensaje" class="form-control" required placeholder="Hola, me interesa el producto..."></textarea>
                    </div>

                    <button type="submit" class="btn-enviar">Enviar por WhatsApp</button>
                </form>
            </div>
        </div>
        <!-- Modal  -->
        <section id="nosotros" class="missions-section fade-in">
            <div class="nosotros-container">
                <h2 class="section-title">NOSOTROS</h2>
                <p>
                    {{ $contenido->texto }}
                </p>
            </div>
        </section>

        <section id="video">
            <div class="hero-content">
                @if (isset($videos) && $videos->count() > 0)
                    <div class="hero-visual">
                        @include('partials.reproductor-videos', ['videos' => $videos])
                    </div>
                @endif
            </div>
        </section>



        <section id="catalogo" class="missions-section fade-in">
            <div class="missions-container">
                <h2 class="section-title">CATALOGO DE PRODUCTOS</h2>

                <div class="mission-tabs-scroll-container">
                    <div class="sticky-tabs-container">
                        <div class="mission-tabs-scroll-container">
                            <div class="scroll-indicator left" id="scrollLeft">‹</div>
                            <div class="mission-tabs-scroll" id="stickyTabs">
                                @foreach ($categoriapro as $categoria)
                                    <button class="mission-tab {{ $loop->first ? 'active' : '' }}"
                                        data-tab="categoria-{{ $categoria->id }}">
                                        {{ $categoria->nombre }}
                                    </button>
                                @endforeach
                            </div>
                            <div class="scroll-indicator right" id="scrollRight">›</div>
                        </div>
                    </div>

                    @foreach ($categoriapro as $categoria)
                        <div class="mission-content {{ $loop->first ? 'active' : '' }}"
                            id="categoria-{{ $categoria->id }}">
                            <h3 class="categoria-titulo">{{ strtoupper($categoria->nombre) }}</h3>
                            <div class="categoria-descripcion">
                                @if ($categoria->descripcion)
                                    {!! str(Str::limit($categoria->descripcion, 1200))->sanitizeHtml() !!}
                                @endif
                            </div>
                            <div class="mission-grid">
                                @foreach ($categoria->productos as $producto)
                                    @php
                                        $imagen = $producto->imagenes->first();
                                        $src = $imagen
                                            ? Storage::url($imagen->url)
                                            : asset('img/placeholder-producto.jpg');
                                    @endphp

                                    <div class="mission-card product-card" id="prod-{{ $producto->slug }}">
                                        <div class="producto-imagen"
                                            onclick="abrirModal('{{ $src }}', '{{ $producto->nombre }}')"
                                            role="button" tabindex="0"
                                            aria-label="Ver imagen completa de {{ $producto->nombre }}">

                                            <img src="{{ $src }}" data-src="{{ $src }}"
                                                alt="{{ $producto->nombre }}" class="img-producto" loading="lazy"
                                                width="400" height="400"
                                                onerror="this.src='/images/placeholder.jpg'; this.alt='Imagen no disponible'">
                                        </div>
                                        <h4>{{ $producto->nombre }}</h4>
                                        <div class="producto-descripcion">
                                            {!! str(Str::limit($producto->descripcion, 1200))->sanitizeHtml() !!}
                                        </div>

                                        @if ($producto->precio)
                                            <div class="product-price">Bs.{{ number_format($producto->precio, 2) }}
                                            </div>
                                        @endif

                                        <button type="button" class="producto-whatsapp"
                                            onclick="abrirConsulta('{{ $src }}', '{{ $producto->nombre }}', '{{ $producto->id }}')">
                                            Contactar por WhatsApp
                                        </button>
                                        <button type="button" class="producto-compartir"
                                            data-url="{{ request()->url() }}#prod-{{ $producto->slug }}"
                                            data-titulo="{{ $producto->nombre }}"
                                            data-descripcion="{{ Str::limit($producto->descripcion, 100) }}"
                                            data-imagen="{{ $src }}" onclick="compartirProducto(this)">
                                            Compartir
                                        </button>

                                        <span class="mission-status estado-{{ Str::slug($producto->estado) }}">
                                            {{ $producto->estado }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
        </section>

        <section id="mapa" class="mapa-avanzado">
            <div class="contenedor-principal">
                <h2 class="titulo-destacado">ENCUÉNTRANOS</h2>

                <div class="tarjeta-mapa-grid">
                    <!-- Columna del Mapa 3D -->
                    <div class="tarjeta-mapa">
                        <div class="mapa-3d">
                            <iframe
                                src="https://www.google.com/maps?q={{ $contenido->latitude }},{{ $contenido->longitude }}&hl=es&z=16&output=embed"
                                width="100%" height="450" style="border: 0; border-radius: 16px;" allowfullscreen
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Mapa de ubicación">
                            </iframe>
                        </div>

                        <!-- Mantener la dirección flotante sobre el mapa de manera elegante -->
                        <div class="info-overlay" style="color: {{ $contenido->background }};">
                            <div class="icono-mapa">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                            </div>
                            <p class="direccion-texto">{{ $contenido->pie }}</p>
                        </div>
                    </div>

                    <!-- Columna Nueva: Panel Avanzado de Horarios -->
                    @if (isset($horarios) && $horarios->isNotEmpty())
                        <div id="horario" class="panel-horarios-avanzado">
                            <div class="horarios-avanzado-header">
                                <h3>Horario de Atención</h3>

                                @if (isset($estadoTienda) && $estadoTienda['texto'])
                                    <span
                                        class="insignia-dinamica {{ $estadoTienda['abierto'] ? 'insignia-abierto' : 'insignia-cerrado' }}">
                                        {{ $estadoTienda['texto'] }}
                                    </span>
                                @endif
                            </div>

                            <ul class="lista-avanzada-dias">
                                @foreach ($horarios as $horario)
                                    @php
                                        $esHoy = \Carbon\Carbon::now('America/La_Paz')->isoweekday() == $horario->dia;
                                    @endphp
                                    <li class="item-dia-avanzado {{ $esHoy ? 'dia-resaltado-avanzado' : '' }}">
                                        <span class="dia-label">{{ $horario->nombre_dia }}</span>
                                        <span class="horas-label" style="color: var(--brand-text-descrip)">
                                            @if ($horario->esta_cerrado || !$horario->apertura)
                                                <span class="cerrado-avanzado">Cerrado</span>
                                            @else
                                                {{ \Carbon\Carbon::parse($horario->apertura)->format('H:i') }} -
                                                {{ \Carbon\Carbon::parse($horario->cierre)->format('H:i') }}

                                                @if ($horario->apertura_2 && $horario->cierre_2)
                                                    <span class="divisor-turnos"> / </span>
                                                    {{ \Carbon\Carbon::parse($horario->apertura_2)->format('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($horario->cierre_2)->format('H:i') }}
                                                @endif
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script
        src="{{ asset('dinamico/tooplate-stellaris-script.js') }}?v={{ filemtime(public_path('dinamico/tooplate-stellaris-script.js')) }}">
    </script>
    <script src="{{ asset('dinamico/compartir.js') }}?v={{ filemtime(public_path('dinamico/compartir.js')) }}"></script>

</x-layouts.plantillacatalogo>

<div id="compartirCatalogoModal" class="modal-overlay" data-logo="{{ asset('/storage/' . $contenido->logo_url) }}">

    <div class="modal-content compartir-catalogo-modal">

        <button type="button" class="compartir-catalogo-close" onclick="cerrarCompartirCatalogo()"
            aria-label="Cerrar">
            &times;
        </button>

        <div class="compartir-catalogo-header">
            <h2>Compartir catálogo</h2>

            <p>
                Escanea el código QR para visitar nuestro catálogo.
            </p>
        </div>

        <div class="compartir-catalogo-qr">
            <div id="qrCatalogo"></div>
        </div>

        <div class="compartir-catalogo-actions">

            <button type="button" class="contact-button" onclick="compartirCatalogo()">
                Compartir catálogo
            </button>

            <button type="button" class="contact-button" onclick="copiarEnlaceCatalogo()">
                Copiar enlace
            </button>

            <button type="button" class="contact-button" onclick="descargarQrCatalogo()">
                Descargar código QR
            </button>

        </div>

    </div>
</div>
