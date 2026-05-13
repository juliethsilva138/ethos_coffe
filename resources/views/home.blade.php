@extends('template')

@section('content')

<section class="hero-section">
    <div class="hero-rune">ᚡ</div>
    <div class="container text-center position-relative">
        <p style="font-family:var(--font-display);font-size:0.78rem;letter-spacing:0.25em;text-transform:uppercase;color:var(--accent);margin-bottom:1rem;">Especialidad · Origen · Carácter</p>
        <h1 class="hero-title">Ethos <span>coffe</span></h1>
        <p class="hero-subtitle">El arte en cada gota.</p>
        <a href="{{ route('catalog') }}" class="ethos-btn">Descubre el Catálogo</a>
    </div>
</section>

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container">
        <h2 class="section-title">¿Quiénes Somos?</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle">Nacidos de la fortaleza vikinga, cultivados en el corazón del café.</p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="ethos-card p-4 text-center h-100">
                    <div class="mvv-icon mx-auto">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Origen Único</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Seleccionamos granos de las mejores fincas de Colombia, Etiopía y Guatemala con trazabilidad total.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ethos-card p-4 text-center h-100">
                    <div class="mvv-icon mx-auto">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Tostión Artesanal</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Cada lote se tuesta en pequeñas cantidades para preservar los perfiles de sabor únicos de cada origen.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ethos-card p-4 text-center h-100">
                    <div class="mvv-icon mx-auto">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Con Propósito</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Trabajamos directamente con agricultores locales, apoyando comunidades y prácticas sostenibles.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@php
$destacados = [
    ['emoji' => null, 'img' => 'espresso.png', 'nombre' => 'Espresso Vikingo', 'desc' => 'Intenso, oscuro y sin concesiones. Doble shot de origen único.', 'precio' => '$6.500'],
    ['emoji' => null, 'img' => 'latte.png', 'nombre' => 'Latte Glacial', 'desc' => 'Espresso con leche cremosa sobre hielo. Refrescante y equilibrado.', 'precio' => '$9.500'],
    ['emoji' => null, 'img' => 'capuccino.png', 'nombre' => 'Cappuccino Nórdico', 'desc' => 'Espresso, leche vaporizada y cacao en polvo. Perfección en taza.', 'precio' => '$8.500'],
    ['emoji' => null, 'img' => 'cortado.png', 'nombre' => 'Cortado Ethos', 'desc' => 'Espresso cortado con leche de avena. Nuestra firma del día.', 'precio' => '$7.500'],
    ['emoji' => null, 'img' => 'coldbrew.png', 'nombre' => 'Cold Brew 24h', 'desc' => 'Extracción en frío durante 24 horas. Suave, dulce y potente.', 'precio' => '$10.500'],
    ['emoji' => null, 'img' => 'mocha.png', 'nombre' => 'Mocha Oscuro', 'desc' => 'Espresso, chocolate 70% y leche. Para los amantes de la intensidad.', 'precio' => '$9.000'],
    ['emoji' => null, 'img' => 'affogato.png', 'nombre' => 'Affogato Glaciar', 'desc' => 'Helado de vainilla ahogado en espresso caliente. Un contraste perfecto.', 'precio' => '$11.000'],
    ['emoji' => null, 'img' => 'matcha.png', 'nombre' => 'Matcha Latte', 'desc' => 'Matcha japonés ceremonial con leche de almendras. Alternativa sin café.', 'precio' => '$9.500'],
];
$carouselItems = array_merge($destacados, $destacados);
@endphp

<section style="background:var(--bg-card);padding:5rem 0;border-top:1px solid rgba(197,160,89,0.12);border-bottom:1px solid rgba(197,160,89,0.12);">
    <div class="container-fluid px-0">
        <div class="container mb-4">
            <h2 class="section-title">Productos Destacados</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">Los favoritos de nuestra tribu. Hover para pausar.</p>
        </div>
        <div class="infinite-carousel-wrapper">
            <div class="infinite-carousel-track">
                @foreach($carouselItems as $producto)
                <div class="carousel-card">
                    <div class="carousel-card-img">
                        @if($producto['img'])
                            <img src="{{ asset('imgs/' . $producto['img']) }}" alt="{{ $producto['nombre'] }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:3rem;">☕</div>
                        @else
                            <span>{{ $producto['emoji'] }}</span>
                        @endif
                    </div>
                    <div class="carousel-card-body">
                        <div class="product-name">{{ $producto['nombre'] }}</div>
                        <div class="product-desc">{{ $producto['desc'] }}</div>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span class="product-price">{{ $producto['precio'] }}</span>
                            <a href="{{ route('catalog') }}" style="font-family:var(--font-display);font-size:0.7rem;letter-spacing:0.08em;color:var(--accent);text-decoration:none;border-bottom:1px solid rgba(197,160,89,0.4);padding-bottom:1px;">Ver más →</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container">
        <h2 class="section-title">Lo que dice nuestra tribu</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle">Experiencias reales de nuestros clientes.</p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"El espresso vikingo cambió mi perspectiva del café. Nunca pensé que un café pudiera ser tan complejo y satisfactorio a la vez."</p>
                    <div class="testimonial-author">Carlos Mendoza</div>
                    <div class="testimonial-role">Cliente frecuente · Bogotá</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"El ambiente es increíble y el cold brew es adictivo. Ya no puedo empezar el día sin pasar por Ethos coffe primero."</p>
                    <div class="testimonial-author">Laura Ríos</div>
                    <div class="testimonial-role">Diseñadora · Medellín</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Me encanta que sepan exactamente de dónde viene cada grano. Se nota el compromiso con la calidad en cada sorbo."</p>
                    <div class="testimonial-author">Andrés Torres</div>
                    <div class="testimonial-role">Sommelier de café · Cali</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection