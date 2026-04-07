@extends('template')

@section('content')

<div class="page-hero">
    <div class="container position-relative" style="padding-bottom:2rem;">
        <p style="font-family:var(--font-display);font-size:0.78rem;letter-spacing:0.25em;text-transform:uppercase;color:var(--accent);margin-bottom:0.75rem;">Tu voz importa</p>
        <h1 class="page-hero-title">Soporte & PQRS</h1>
        <p class="page-hero-sub">Cuéntanos tu experiencia. Cada mensaje es leído con atención.</p>
    </div>
</div>

<section style="background:var(--bg);padding:5rem 0;">
    <div class="container">

        @if(session('success'))
        <div class="alert alert-success border-0 mb-4" style="background:rgba(197,160,89,0.12);border-left:4px solid var(--accent) !important;border-radius:var(--radius);color:var(--primary);font-family:var(--font-display);font-size:0.9rem;letter-spacing:0.04em;">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger border-0 mb-4" style="background:rgba(192,57,43,0.08);border-left:4px solid #c0392b !important;border-radius:var(--radius);color:#7b1a1a;font-size:0.88rem;">
            <ul class="mb-0" style="padding-left:1.2rem;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="pqrs-form-wrapper">
            <h3 style="font-family:var(--font-display);font-size:1.4rem;color:var(--primary);margin-bottom:0.4rem;">Enviar mensaje</h3>
            <p style="font-size:0.88rem;color:var(--text-light);margin-bottom:2rem;">Completa el formulario y nuestro equipo responderá a la brevedad.</p>

            <form id="pqrs-form" method="POST" action="{{ route('support.store') }}" novalidate>
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="pqrs-label" for="nombres">Nombres</label>
                        <input type="text" id="nombres" name="nombres" class="pqrs-input" value="{{ old('nombres') }}" placeholder="Tu nombre">
                    </div>
                    <div class="col-md-6">
                        <label class="pqrs-label" for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" class="pqrs-input" value="{{ old('apellidos') }}" placeholder="Tu apellido">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="pqrs-label" for="correo">Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" class="pqrs-input" value="{{ old('correo') }}" placeholder="tu@correo.com">
                </div>

                <div class="mb-3">
                    <label class="pqrs-label">Rol</label>
                    <div class="pqrs-pill-group">
                        <label class="pqrs-pill {{ old('rol') == 'Cliente' || !old('rol') ? 'selected' : '' }}">
                            <input type="radio" name="rol" value="Cliente" {{ old('rol', 'Cliente') == 'Cliente' ? 'checked' : '' }}>
                            Cliente
                        </label>
                        <label class="pqrs-pill {{ old('rol') == 'Socio' ? 'selected' : '' }}">
                            <input type="radio" name="rol" value="Socio" {{ old('rol') == 'Socio' ? 'checked' : '' }}>
                            Socio
                        </label>
                        <label class="pqrs-pill {{ old('rol') == 'Empleado' ? 'selected' : '' }}">
                            <input type="radio" name="rol" value="Empleado" {{ old('rol') == 'Empleado' ? 'checked' : '' }}>
                            Empleado
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="pqrs-label">Tipo de PQRS</label>
                    <div class="pqrs-pill-group">
                        <label class="pqrs-pill {{ old('tipo_pqrs') == 'Queja' || !old('tipo_pqrs') ? 'selected' : '' }}">
                            <input type="radio" name="tipo_pqrs" value="Queja" {{ old('tipo_pqrs', 'Queja') == 'Queja' ? 'checked' : '' }}>
                            😡 Queja
                        </label>
                        <label class="pqrs-pill {{ old('tipo_pqrs') == 'Felicitacion' ? 'selected' : '' }}">
                            <input type="radio" name="tipo_pqrs" value="Felicitacion" {{ old('tipo_pqrs') == 'Felicitacion' ? 'checked' : '' }}>
                            ✨ Felicitación
                        </label>
                        <label class="pqrs-pill {{ old('tipo_pqrs') == 'Recomendacion' ? 'selected' : '' }}">
                            <input type="radio" name="tipo_pqrs" value="Recomendacion" {{ old('tipo_pqrs') == 'Recomendacion' ? 'checked' : '' }}>
                            🛠️ Recomendación
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="pqrs-label" for="comentario">Comentario</label>
                    <textarea id="comentario" name="comentario" class="pqrs-input" maxlength="1000" placeholder="Cuéntanos detalladamente tu experiencia o sugerencia...">{{ old('comentario') }}</textarea>
                    <div class="char-counter" id="char-counter">0 / 1000</div>
                </div>

                <button type="submit" id="pqrs-submit" class="pqrs-submit">Enviar mensaje</button>
            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var comentario = document.getElementById('comentario');
    var counter = document.getElementById('char-counter');
    if (comentario && counter) {
        var initial = comentario.value.length;
        counter.textContent = initial + ' / 1000';
        comentario.addEventListener('input', function () {
            var len = this.value.length;
            counter.textContent = len + ' / 1000';
            counter.classList.remove('warning', 'danger');
            if (len >= 950) counter.classList.add('danger');
            else if (len >= 800) counter.classList.add('warning');
        });
    }
});
</script>
@endpush