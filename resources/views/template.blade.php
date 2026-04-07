<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ethos coffe — El arte en cada gota.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg ethos-navbar">
    <div class="container-fluid px-5">
        <div class="d-flex align-items-center gap-4 nav-left">
            <a class="nav-link navbar-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
            <a class="nav-link navbar-link {{ request()->routeIs('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">Catálogo</a>
        </div>

        <a class="navbar-brand mx-auto" href="{{ route('home') }}">
            <div class="ethos-logo">
                <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="26" cy="26" r="25" fill="#1B263B" stroke="#C5A059" stroke-width="2"/>
                    <ellipse cx="26" cy="30" rx="11" ry="8" fill="#C5A059" opacity="0.18"/>
                    <ellipse cx="26" cy="31" rx="8" ry="5.5" fill="#C5A059" opacity="0.35"/>
                    <path d="M19 31 Q26 24 33 31" stroke="#C5A059" stroke-width="1.5" fill="none"/>
                    <ellipse cx="26" cy="32" rx="5" ry="3.5" fill="#C5A059"/>
                    <line x1="26" y1="28.5" x2="26" y2="24" stroke="#C5A059" stroke-width="1.2"/>
                    <path d="M18 16 L14 10 L17 11 L16 7 L20 13 L18 12 Z" fill="#C5A059"/>
                    <path d="M34 16 L38 10 L35 11 L36 7 L32 13 L34 12 Z" fill="#C5A059"/>
                    <path d="M18 16 Q26 12 34 16 Q34 22 26 23 Q18 22 18 16Z" fill="#1B263B" stroke="#C5A059" stroke-width="1.2"/>
                    <ellipse cx="22" cy="18" rx="2" ry="1.5" fill="#C5A059" opacity="0.7"/>
                    <ellipse cx="30" cy="18" rx="2" ry="1.5" fill="#C5A059" opacity="0.7"/>
                    <path d="M23 21 Q26 23 29 21" stroke="#C5A059" stroke-width="1" fill="none"/>
                </svg>
                <span class="brand-text">Ethos coffe</span>
            </div>
        </a>

        <div class="d-flex align-items-center gap-4 nav-right">
            <a class="nav-link navbar-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Nosotros</a>
            <a class="nav-link navbar-link {{ request()->routeIs('support') ? 'active' : '' }}" href="{{ route('support') }}">Soporte</a>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="ethos-footer">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-md-4">
                <div class="footer-brand">
                    <svg width="38" height="38" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                        <circle cx="26" cy="26" r="25" fill="#1B263B" stroke="#C5A059" stroke-width="2"/>
                        <ellipse cx="26" cy="30" rx="11" ry="8" fill="#C5A059" opacity="0.18"/>
                        <ellipse cx="26" cy="32" rx="5" ry="3.5" fill="#C5A059"/>
                        <line x1="26" y1="28.5" x2="26" y2="24" stroke="#C5A059" stroke-width="1.2"/>
                        <path d="M18 16 L14 10 L17 11 L16 7 L20 13 L18 12 Z" fill="#C5A059"/>
                        <path d="M34 16 L38 10 L35 11 L36 7 L32 13 L34 12 Z" fill="#C5A059"/>
                        <path d="M18 16 Q26 12 34 16 Q34 22 26 23 Q18 22 18 16Z" fill="#1B263B" stroke="#C5A059" stroke-width="1.2"/>
                    </svg>
                    <span class="footer-brand-name">Ethos coffe</span>
                </div>
                <p class="footer-desc mt-3">El arte en cada gota. Café de especialidad con alma vikinga — audaz, profundo y sin concesiones.</p>
            </div>
            <div class="col-md-4">
                <h6 class="footer-heading">Navegación</h6>
                <ul class="footer-links list-unstyled mt-3">
                    <li><a href="{{ route('home') }}">Inicio</a></li>
                    <li><a href="{{ route('catalog') }}">Catálogo</a></li>
                    <li><a href="{{ route('about') }}">Nosotros</a></li>
                    <li><a href="{{ route('support') }}">Soporte / PQRS</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="footer-heading">Encuéntranos</h6>
                <div class="footer-contact mt-3">
                    <p>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2" class="me-2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                        Novacentro, Pasto, Colombia
                    </p>
                    <p>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2" class="me-2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        ethoscoffe@gmail.com
                    </p>
                    <div class="social-links mt-3 d-flex gap-3">
                        <a href="#" class="social-icon" aria-label="Instagram">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1" fill="#C5A059"/></svg>
                        </a>
                        <a href="#" class="social-icon" aria-label="Facebook">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="1.8"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="#" class="social-icon" aria-label="TikTok">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="1.8"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Ethos coffe — Desarrollado por Julieth Silva</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>