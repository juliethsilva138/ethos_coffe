@extends('template')

@section('content')

<div class="page-hero">
    <div class="container position-relative" style="padding-bottom:2rem;">
        <p style="font-family:var(--font-display);font-size:0.78rem;letter-spacing:0.25em;text-transform:uppercase;color:var(--accent);margin-bottom:0.75rem;">Nuestra Historia</p>
        <h1 class="page-hero-title">Nosotros</h1>
        <p class="page-hero-sub">Forjados como vikingos, cultivados en el café de Colombia.</p>
    </div>
</div>

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container">
        <h2 class="section-title">Nuestra Esencia</h2>
        <div class="section-divider"></div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="ethos-card p-4 h-100">
                    <div class="mvv-icon">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><path d="M1 6l6 6-6 6M9 18h14"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Misión</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Ofrecer experiencias de café de especialidad que conecten a las personas con el origen, el proceso y la pasión detrás de cada taza, impactando positivamente a las comunidades cafeteras.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ethos-card p-4 h-100">
                    <div class="mvv-icon">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Visión</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Ser reconocidos como el referente de café de especialidad en Colombia, expandiendo nuestra cultura del café a nivel latinoamericano con el mismo espíritu audaz que nos define.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ethos-card p-4 h-100">
                    <div class="mvv-icon">
                        <svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#C5A059" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <h5 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.75rem;">Valores</h5>
                    <p style="font-size:0.9rem;color:var(--text-mid);font-weight:300;">Autenticidad, trazabilidad, sostenibilidad y la valentía vikinga de cuestionar lo ordinario. Nunca comprometemos la calidad y siempre honramos al agricultor.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background:linear-gradient(135deg, var(--primary) 0%, #0f1a2e 100%);padding:4.5rem 0;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">4+</div>
                    <div class="stat-label">Años de experiencia</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">1.2K</div>
                    <div class="stat-label">Clientes satisfechos</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Orígenes de café</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfacción</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container">
        <h2 class="section-title">Encuéntranos</h2>
        <div class="section-divider"></div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="about-info-card h-100">
                    <div class="about-info-icon">✉️</div>
                    <h6 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.5rem;">Correo</h6>
                    <p style="font-size:0.9rem;color:var(--text-mid);">ethoscoffe@gmail.com</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-info-card h-100">
                    <div class="about-info-icon">🕐</div>
                    <h6 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.5rem;">Horario</h6>
                    <p style="font-size:0.9rem;color:var(--text-mid);">Lunes a Viernes: 7am – 8pm<br>Sábados y Domingos: 8am – 6pm</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-info-card h-100">
                    <div class="about-info-icon">📍</div>
                    <h6 style="font-family:var(--font-display);color:var(--primary);margin-bottom:0.5rem;">Ubicación</h6>
                    <p style="font-size:0.9rem;color:var(--text-mid);">Novacentro - Pasto<br>Colombia</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection