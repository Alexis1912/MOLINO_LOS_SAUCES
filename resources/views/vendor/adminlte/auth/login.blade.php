@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
@stop

@php( $login_url = View::hasSection('login_url') ? View::getSection('login_url') : config('adminlte.login_url', 'login') )
@php( $register_url = View::hasSection('register_url') ? View::getSection('register_url') : config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::hasSection('password_reset_url') ? View::getSection('password_reset_url') : config('adminlte.password_reset_url', 'password/reset') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
@endif

<style>
    :root {
        --dark-bg: #0a0e27;
        --dark-card: #141b2d;
        --gold-primary: #d4af37;
        --gold-secondary: #f7ef8a;
        --text-light: #f8fafc;
        --accent-light: #cbd5e1;
        --glow-color: rgba(212, 175, 55, 0.3);
    }

    body.login-page {
        background: radial-gradient(ellipse at top, #1a1f3a, var(--dark-bg)),
                    radial-gradient(ellipse at bottom, #0f1419, var(--dark-bg)) !important;
        font-family: 'Montserrat', sans-serif;
        position: relative;
        overflow-x: hidden;
    }

    /* Grid de fondo */
    body.login-page::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            linear-gradient(rgba(212, 175, 55, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(212, 175, 55, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        z-index: 0;
        animation: gridMove 20s linear infinite;
    }

    @keyframes gridMove {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }

    /* Partículas */
    .particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        background: var(--gold-primary);
        border-radius: 50%;
        opacity: 0.1;
        animation: float 20s infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translate(0, 0) rotate(0deg);
            opacity: 0.1;
        }
        25% {
            transform: translate(100px, -100px) rotate(90deg);
            opacity: 0.3;
        }
        50% {
            transform: translate(-50px, -200px) rotate(180deg);
            opacity: 0.1;
        }
        75% {
            transform: translate(-100px, -100px) rotate(270deg);
            opacity: 0.3;
        }
    }

    .login-box {
        width: 420px;
        position: relative;
        z-index: 10;
        animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Logo container */
    .login-logo {
        margin-bottom: 30px;
        position: relative;
    }

    .logo-container {
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }

    .logo-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 120px;
        height: 120px;
        background: radial-gradient(circle, var(--glow-color), transparent);
        filter: blur(30px);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
        50% { opacity: 1; transform: translate(-50%, -50%) scale(1.2); }
    }

    .logo-icon {
        font-size: 4rem;
        color: var(--gold-primary);
        position: relative;
        z-index: 1;
        filter: drop-shadow(0 0 20px var(--glow-color));
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .login-logo a {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary), var(--gold-primary));
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shine 3s linear infinite;
        text-decoration: none;
        display: block;
        margin-top: 20px;
    }

    @keyframes shine {
        to { background-position: 200% center; }
    }

    /* Card principal */
    .card {
        background: linear-gradient(135deg, var(--dark-card), #1a2332) !important;
        border: 1px solid rgba(212, 175, 55, 0.2) !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
        border-radius: 20px !important;
        overflow: hidden;
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gold-primary), var(--gold-secondary), var(--gold-primary));
        background-size: 200% auto;
        animation: shine 3s linear infinite;
    }

    .card-body {
        padding: 40px !important;
        color: var(--text-light);
    }

    /* Texto de bienvenida */
    .login-box-msg {
        color: var(--accent-light) !important;
        font-size: 1rem;
        font-weight: 300;
        margin-bottom: 30px !important;
        text-align: center;
        letter-spacing: 0.5px;
    }

    /* Inputs personalizados */
    .form-control {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(212, 175, 55, 0.2) !important;
        color: var(--text-light) !important;
        border-radius: 30px !important;
        padding: 12px 45px 12px 20px !important;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: rgba(255, 255, 255, 0.08) !important;
        border-color: var(--gold-primary) !important;
        box-shadow: 0 0 20px var(--glow-color) !important;
        color: var(--text-light) !important;
    }

    .form-control::placeholder {
        color: var(--accent-light) !important;
        opacity: 0.6;
    }

    /* Iconos de input */
    .input-group-text {
        background: transparent !important;
        border: 1px solid rgba(212, 175, 55, 0.2) !important;
        border-radius: 30px !important;
        color: var(--gold-primary) !important;
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        border: none !important;
        font-size: 1.1rem;
    }

    .input-group {
        position: relative;
    }

    .input-group .form-control {
        padding-right: 45px !important;
    }

    /* Checkbox */
    .icheck-primary input:checked + label::before {
        background-color: var(--gold-primary) !important;
        border-color: var(--gold-primary) !important;
    }

    .custom-control-label {
        color: var(--accent-light) !important;
        font-size: 0.9rem;
        font-weight: 300;
    }

    /* Botón de login */
    .btn-primary {
        background: linear-gradient(135deg, var(--gold-primary), #b8941f) !important;
        border: none !important;
        border-radius: 30px !important;
        padding: 12px 40px !important;
        font-weight: 600 !important;
        font-size: 1rem !important;
        letter-spacing: 1px;
        color: #0a0e27 !important;
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4) !important;
        transition: all 0.4s ease !important;
        position: relative;
        overflow: hidden;
        width: 100%;
        margin-top: 20px;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6) !important;
        background: linear-gradient(135deg, var(--gold-secondary), var(--gold-primary)) !important;
    }

    /* Links */
    a {
        color: var(--gold-primary) !important;
        transition: all 0.3s ease;
        text-decoration: none !important;
        position: relative;
    }

    a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 1px;
        background: var(--gold-primary);
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        transition: width 0.3s ease;
    }

    a:hover::after {
        width: 100%;
    }

    a:hover {
        color: var(--gold-secondary) !important;
    }

    /* Footer links */
    .login-box p {
        text-align: center;
        margin-top: 25px;
        color: var(--accent-light);
        font-size: 0.9rem;
    }

    /* Mensajes de error */
    .alert {
        border-radius: 15px !important;
        background: rgba(239, 68, 68, 0.1) !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        color: #fca5a5 !important;
    }

    .invalid-feedback {
        color: #fca5a5 !important;
    }

    /* Animación de carga */
    .spinner-border {
        border-color: var(--gold-primary) !important;
        border-right-color: transparent !important;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .login-box {
            width: 90%;
            margin: 20px auto;
        }

        .card-body {
            padding: 30px 20px !important;
        }

        .login-logo a {
            font-size: 1.8rem;
        }

        .logo-icon {
            font-size: 3rem;
        }
    }
</style>

<div class="particles" id="particles"></div>

@section('auth_header')
    <div class="logo-container" style="text-align: center;">
        <div class="logo-glow"></div>
        <i class="fas fa-wheat-awn logo-icon"></i>
    </div>
    <div style="color: var(--gold-primary); font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; text-align: center; margin-top: 20px; background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Molino Los Sauces
    </div>
@stop

@section('auth_body')
    <form action="{{ $login_url }}" method="post">
        @csrf

        {{-- Email field --}}
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="Correo electrónico" autofocus>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Password field --}}
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Contraseña">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Login field --}}
        <div class="row">
            <div class="col-7">
                <div class="icheck-primary" title="{{ __('adminlte::adminlte.remember_me_hint') }}">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">
                        {{ __('adminlte::adminlte.remember_me') }}
                    </label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-sign-in-alt mr-2"></i>
            <span>{{ __('adminlte::adminlte.sign_in') }}</span>
        </button>

    </form>
@stop

@section('auth_footer')
    {{-- Password reset link --}}
    @if($password_reset_url)
        <p class="my-0">
            <a href="{{ $password_reset_url }}">
                <i class="fas fa-key mr-1"></i>
                {{ __('adminlte::adminlte.i_forgot_my_password') }}
            </a>
        </p>
    @endif

    {{-- Register link --}}
    @if($register_url)
        <p class="my-0">
            <a href="{{ $register_url }}">
                <i class="fas fa-user-plus mr-1"></i>
                {{ __('adminlte::adminlte.register_a_new_membership') }}
            </a>
        </p>
    @endif
@stop

@section('adminlte_js')
    <script>
        // Crear partículas dinámicas
        const particlesContainer = document.getElementById('particles');
        const particleCount = 20;

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            const size = Math.random() * 4 + 2;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 20 + 's';
            particle.style.animationDuration = (Math.random() * 15 + 15) + 's';
            
            particlesContainer.appendChild(particle);
        }
    </script>
@stop