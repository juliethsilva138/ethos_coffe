@extends('template')

@section('content')

<div class="catalog-hero">
    <div class="container text-center position-relative" style="padding-bottom:2rem;">
        <p style="font-family:var(--font-display);font-size:0.78rem;letter-spacing:0.25em;text-transform:uppercase;color:var(--accent);margin-bottom:0.75rem;">Nuestra Selección</p>
        <h1 class="page-hero-title">Catálogo</h1>
        <p class="page-hero-sub">Explora nuestra colección completa. Cada bebida, una historia.</p>
    </div>
</div>

@php
$calientes = [
    ['img' => 'espresso.png',   'nombre' => 'Espresso Vikingo',    'ingredientes' => 'Café de origen único, extracción 25s',    'precio' => '$6.500'],
    ['img' => 'capuccino.png',  'nombre' => 'Cappuccino Nórdico',  'ingredientes' => 'Espresso, leche vaporizada, cacao',        'precio' => '$8.500'],
    ['img' => 'latte-hot.png',  'nombre' => 'Latte Clásico',       'ingredientes' => 'Espresso doble, leche entera cremada',     'precio' => '$8.000'],
    ['img' => 'mocha.png',      'nombre' => 'Mocha Oscuro',        'ingredientes' => 'Espresso, chocolate 70%, leche',          'precio' => '$9.000'],
];

$frias = [
    ['img' => 'latte.png',     'nombre' => 'Latte Glacial',       'ingredientes' => 'Espresso, leche cremosa, hielo',          'precio' => '$9.500'],
    ['img' => 'coldbrew.png',  'nombre' => 'Cold Brew 24h',       'ingredientes' => 'Extracción en frío 24 horas, sin filtros', 'precio' => '$10.500'],
    ['img' => 'frappe.png',    'nombre' => 'Frappé Ethos',        'ingredientes' => 'Espresso, hielo triturado, crema',        'precio' => '$10.000'],
    ['img' => 'iced-mocha.png','nombre' => 'Iced Mocha',          'ingredientes' => 'Cold brew, chocolate, leche, hielo',      'precio' => '$11.000'],
];

$especiales = [
    ['img' => 'affogato.png',  'nombre' => 'Affogato Glaciar',    'ingredientes' => 'Espresso caliente, helado de vainilla',   'precio' => '$11.000'],
    ['img' => 'matcha.png',    'nombre' => 'Matcha Latte',        'ingredientes' => 'Matcha ceremonial, leche de almendras',   'precio' => '$9.500'],
    ['img' => 'cortado.png',   'nombre' => 'Cortado Ethos',       'ingredientes' => 'Espresso, leche de avena, cardamomo',     'precio' => '$7.500'],
    ['img' => 'turmeric.png',  'nombre' => 'Golden Fog',          'ingredientes' => 'Cúrcuma, jengibre, leche de coco, miel',  'precio' => '$9.000'],
];
@endphp

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container-fluid px-4">

        <div class="catalog-section-wrapper">
            <div class="container mb-3">
                <div class="d-flex align-items-center gap-3 mb-1">
                    <span style="font-size:1.6rem;">🔥</span>
                    <div>
                        <div class="catalog-section-title">Bebidas Calientes</div>
                        <div class="catalog-section-sub">Clásicos que calientan el alma vikinga</div>
                    </div>
                </div>
            </div>
            <div class="infinite-carousel-wrapper">
                <div class="infinite-carousel-track" style="animation-duration:22s;">
                    @foreach(array_merge($calientes, $calientes) as $p)
                    <div class="carousel-card">
                        <div class="carousel-card-img">
                            <img src="{{ asset('imgs/' . $p['img']) }}" alt="{{ $p['nombre'] }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:3rem;">☕</div>
                        </div>
                        <div class="carousel-card-body">
                            <div class="product-name">{{ $p['nombre'] }}</div>
                            <div class="ingredients-list">{{ $p['ingredientes'] }}</div>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <span class="product-price">{{ $p['precio'] }}</span>
                                <button class="ethos-btn ethos-btn-outline" style="padding:0.3rem 0.9rem;font-size:0.7rem;">+ Pedir</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="catalog-section-wrapper">
            <div class="container mb-3">
                <div class="d-flex align-items-center gap-3 mb-1">
                    <span style="font-size:1.6rem;">🧊</span>
                    <div>
                        <div class="catalog-section-title">Bebidas Frías</div>
                        <div class="catalog-section-sub">Refrescantes como los mares del norte</div>
                    </div>
                </div>
            </div>
            <div class="infinite-carousel-wrapper">
                <div class="infinite-carousel-track" style="animation-duration:22s;animation-direction:reverse;">
                    @foreach(array_merge($frias, $frias) as $p)
                    <div class="carousel-card">
                        <div class="carousel-card-img">
                            <img src="{{ asset('imgs/' . $p['img']) }}" alt="{{ $p['nombre'] }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:3rem;">🧊</div>
                        </div>
                        <div class="carousel-card-body">
                            <div class="product-name">{{ $p['nombre'] }}</div>
                            <div class="ingredients-list">{{ $p['ingredientes'] }}</div>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <span class="product-price">{{ $p['precio'] }}</span>
                                <button class="ethos-btn ethos-btn-outline" style="padding:0.3rem 0.9rem;font-size:0.7rem;">+ Pedir</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="catalog-section-wrapper">
            <div class="container mb-3">
                <div class="d-flex align-items-center gap-3 mb-1">
                    <span style="font-size:1.6rem;">⚡</span>
                    <div>
                        <div class="catalog-section-title">Especialidades</div>
                        <div class="catalog-section-sub">Creaciones únicas nacidas del ingenio Ethos</div>
                    </div>
                </div>
            </div>
            <div class="infinite-carousel-wrapper">
                <div class="infinite-carousel-track" style="animation-duration:22s;">
                    @foreach(array_merge($especiales, $especiales) as $p)
                    <div class="carousel-card">
                        <div class="carousel-card-img">
                            <img src="{{ asset('imgs/' . $p['img']) }}" alt="{{ $p['nombre'] }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div style="display:none;align-items:center;justify-content:center;width:100%;height:100%;font-size:3rem;">✨</div>
                        </div>
                        <div class="carousel-card-body">
                            <div class="product-name">{{ $p['nombre'] }}</div>
                            <div class="ingredients-list">{{ $p['ingredientes'] }}</div>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <span class="product-price">{{ $p['precio'] }}</span>
                                <button class="ethos-btn ethos-btn-outline" style="padding:0.3rem 0.9rem;font-size:0.7rem;">+ Pedir</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</section>

@endsection