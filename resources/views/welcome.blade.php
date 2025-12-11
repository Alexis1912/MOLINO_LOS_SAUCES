<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Molino Los Sauces - Sistema de Gestión</title>

  <!-- AdminLTE 3 -->
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --dark-bg: #0a0e27;
      --dark-card: #141b2d;
      --dark-card-hover: #1a2332;
      --gold-primary: #d4af37;
      --gold-secondary: #f7ef8a;
      --gold-dark: #b8941f;
      --accent-light: #cbd5e1;
      --text-light: #f8fafc;
      --glow-color: rgba(212, 175, 55, 0.3);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: radial-gradient(ellipse at top, #1a1f3a, var(--dark-bg)),
                  radial-gradient(ellipse at bottom, #0f1419, var(--dark-bg));
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-light);
      font-family: 'Montserrat', sans-serif;
      position: relative;
      overflow-x: hidden;
    }

    /* Partículas animadas de fondo */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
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

    /* Grid de fondo sutil */
    body::before {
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

    .welcome-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 100%;
      max-width: 1400px;
      padding: 40px 20px;
      position: relative;
      z-index: 1;
    }

    /* Logo y Título Principal */
    .welcome-header {
      text-align: center;
      margin-bottom: 60px;
      animation: fadeInDown 1s ease;
      position: relative;
      padding: 0 20px;
    }

    .logo-container {
      position: relative;
      display: inline-block;
      margin-bottom: 20px;
    }

    .logo-glow {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 150px;
      height: 150px;
      background: radial-gradient(circle, var(--glow-color), transparent);
      filter: blur(40px);
      animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
      50% { opacity: 1; transform: translate(-50%, -50%) scale(1.2); }
    }

    .logo-icon {
      font-size: 5rem;
      color: var(--gold-primary);
      position: relative;
      z-index: 1;
      animation: rotate 20s linear infinite;
      filter: drop-shadow(0 0 20px var(--glow-color));
    }

    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .welcome-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 15px;
      letter-spacing: 2px;
      background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary), var(--gold-primary));
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shine 3s linear infinite;
      position: relative;
      display: inline-block;
    }

    @keyframes shine {
      to { background-position: 200% center; }
    }

    .welcome-header h1::after {
      content: '';
      position: absolute;
      width: 60%;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--gold-primary), transparent);
      bottom: -10px;
      left: 20%;
      animation: expandWidth 2s ease-in-out infinite alternate;
    }

    @keyframes expandWidth {
      from { width: 40%; left: 30%; }
      to { width: 80%; left: 10%; }
    }

    .welcome-header p {
      font-size: 1.3rem;
      color: var(--accent-light);
      max-width: 800px;
      margin: 30px auto 0;
      line-height: 1.8;
      font-weight: 300;
      text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .content-wrapper {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 40px;
      width: 100%;
      max-width: 1200px;
    }

    /* Cards mejoradas */
    .modern-card {
      background: linear-gradient(135deg, var(--dark-card), var(--dark-card-hover));
      border-radius: 20px;
      padding: 50px 40px;
      box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(212, 175, 55, 0.1);
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      animation: fadeInUp 1s ease both;
      position: relative;
      overflow: hidden;
    }

    .modern-card::before {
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

    .modern-card::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, var(--glow-color), transparent);
      opacity: 0;
      transition: opacity 0.5s ease;
      pointer-events: none;
    }

    .modern-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 
        0 30px 80px rgba(0, 0, 0, 0.6),
        0 0 40px var(--glow-color),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      border-color: rgba(212, 175, 55, 0.3);
    }

    .modern-card:hover::after {
      opacity: 1;
    }

    .card-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 15px;
      color: var(--gold-primary);
      text-align: center;
      position: relative;
      padding-bottom: 20px;
    }

    .card-title::after {
      content: '';
      position: absolute;
      width: 60px;
      height: 3px;
      background: var(--gold-primary);
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      box-shadow: 0 0 10px var(--glow-color);
    }

    .card-subtitle {
      text-align: center;
      color: var(--accent-light);
      font-weight: 300;
      margin-bottom: 35px;
      font-size: 1rem;
    }

    /* Botones Ultra Modernos */
    .btn-ultra {
      width: 100%;
      padding: 16px;
      border-radius: 50px;
      font-weight: 600;
      font-size: 1.05rem;
      letter-spacing: 1px;
      border: none;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
      margin-bottom: 20px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-ultra::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .btn-ultra:hover::before {
      left: 100%;
    }

    .btn-primary-ultra {
      background: linear-gradient(135deg, var(--gold-primary), var(--gold-dark));
      color: #0a0e27;
      box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
    }

    .btn-primary-ultra:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6);
      background: linear-gradient(135deg, var(--gold-secondary), var(--gold-primary));
      color: #0a0e27;
    }

    .btn-outline-ultra {
      background: transparent;
      border: 2px solid var(--gold-primary);
      color: var(--gold-primary);
      box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
    }

    .btn-outline-ultra:hover {
      background: var(--gold-primary);
      color: #0a0e27;
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(212, 175, 55, 0.5);
    }

    /* Características mejoradas */
    .feature-grid {
      display: grid;
      gap: 20px;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      padding: 25px;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid rgba(212, 175, 55, 0.1);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
      transition: left 0.5s;
    }

    .feature-item:hover {
      background: rgba(212, 175, 55, 0.05);
      transform: translateX(10px);
      border-color: rgba(212, 175, 55, 0.3);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .feature-item:hover::before {
      left: 100%;
    }

    .feature-icon {
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.1));
      border-radius: 50%;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 20px;
      flex-shrink: 0;
      color: var(--gold-primary);
      font-size: 1.5rem;
      border: 2px solid rgba(212, 175, 55, 0.3);
      box-shadow: 0 0 20px var(--glow-color);
      transition: all 0.3s ease;
    }

    .feature-item:hover .feature-icon {
      transform: rotate(360deg) scale(1.1);
      box-shadow: 0 0 30px var(--glow-color);
    }

    .feature-text h3 {
      margin: 0 0 10px 0;
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--text-light);
    }

    .feature-text p {
      margin: 0;
      color: var(--accent-light);
      font-size: 0.95rem;
      line-height: 1.6;
      font-weight: 300;
    }

    /* Link de contraseña */
    .password-link {
      display: block;
      text-align: center;
      margin-top: 25px;
      color: var(--accent-light);
      font-size: 0.95rem;
      transition: all 0.3s ease;
      text-decoration: none;
      position: relative;
    }

    .password-link::after {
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

    .password-link:hover {
      color: var(--gold-primary);
    }

    .password-link:hover::after {
      width: 80%;
    }

    /* Footer mejorado */
    footer {
      margin-top: 80px;
      text-align: center;
      color: var(--accent-light);
      font-size: 0.95rem;
      animation: fadeIn 1s ease 0.6s both;
      padding: 30px 20px;
      border-top: 1px solid rgba(212, 175, 55, 0.1);
      width: 100%;
      max-width: 1000px;
      background: rgba(10, 14, 39, 0.5);
      border-radius: 20px;
      backdrop-filter: blur(10px);
    }

    .footer-contact {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 40px;
      margin-top: 20px;
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--accent-light);
      font-size: 0.95rem;
      transition: all 0.3s ease;
      padding: 10px 20px;
      border-radius: 30px;
      background: rgba(255, 255, 255, 0.02);
    }

    .contact-item:hover {
      color: var(--gold-primary);
      background: rgba(212, 175, 55, 0.1);
      transform: translateY(-3px);
    }

    .contact-item i {
      color: var(--gold-primary);
      font-size: 1.1rem;
    }

    /* Animaciones */
    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Elementos decorativos mejorados */
    .decoration {
      position: fixed;
      z-index: 0;
      opacity: 0.03;
      animation: floatDecor 15s ease-in-out infinite;
    }

    @keyframes floatDecor {
      0%, 100% { transform: translate(0, 0) rotate(0deg); }
      50% { transform: translate(30px, -30px) rotate(10deg); }
    }

    .decoration-1 {
      top: 10%;
      left: 5%;
      font-size: 200px;
      color: var(--gold-primary);
    }

    .decoration-2 {
      bottom: 10%;
      right: 5%;
      font-size: 200px;
      color: var(--gold-primary);
      animation-delay: -7s;
    }

    /* Responsividad mejorada */
    @media (max-width: 992px) {
      .content-wrapper {
        grid-template-columns: 1fr;
        max-width: 600px;
      }
      
      .welcome-header h1 {
        font-size: 2.8rem;
      }
      
      .logo-icon {
        font-size: 4rem;
      }
    }

    @media (max-width: 576px) {
      .modern-card {
        padding: 40px 25px;
      }
      
      .welcome-header h1 {
        font-size: 2.2rem;
      }
      
      .logo-icon {
        font-size: 3.5rem;
      }
      
      .feature-item {
        flex-direction: column;
        text-align: center;
        align-items: center;
      }
      
      .feature-icon {
        margin-right: 0;
        margin-bottom: 15px;
      }

      .footer-contact {
        flex-direction: column;
        gap: 15px;
      }

      .content-wrapper {
        grid-template-columns: 1fr;
      }
    }

    /* Animación de entrada escalonada */
    .modern-card:nth-child(1) {
      animation-delay: 0.2s;
    }

    .modern-card:nth-child(2) {
      animation-delay: 0.4s;
    }
  </style>
</head>
<body>

  <!-- Partículas animadas -->
  <div class="particles" id="particles"></div>

  <!-- Elementos decorativos -->
  <div class="decoration decoration-1">
    <i class="fas fa-wheat-awn"></i>
  </div>
  <div class="decoration decoration-2">
    <i class="fas fa-wheat-awn"></i>
  </div>

  <div class="welcome-container">
    <!-- Header con logo animado -->
    <div class="welcome-header">
      <div class="logo-container">
        <div class="logo-glow"></div>
        <i class="fas fa-wheat-awn logo-icon"></i>
      </div>
      <h1>Molino Los Sauces</h1>
      <p>Excelencia y tradición en molienda desde 1972. Sistema de gestión integral para control total de producción, inventario y operaciones comerciales.</p>
    </div>

    <!-- Contenido principal -->
    <div class="content-wrapper">
      <!-- Card de Acceso -->
      <div class="modern-card">
        <h2 class="card-title">
          <i class="fas fa-unlock-alt"></i> Acceso al Sistema
        </h2>
        <p class="card-subtitle">Gestión de producción, inventario y clientes en tiempo real</p>

        <a href="{{ route('login') }}" class="btn-ultra btn-primary-ultra">
          <i class="fas fa-sign-in-alt"></i>
          <span>Iniciar Sesión</span>
        </a>

        <a href="{{ route('register') }}" class="btn-ultra btn-outline-ultra">
          <i class="fas fa-user-plus"></i>
          <span>Registrarse</span>
        </a>
        
        <a href="#" class="password-link">
          <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
        </a>
      </div>

      <!-- Card de Servicios -->
      <div class="modern-card">
        <h2 class="card-title">
          <i class="fas fa-cogs"></i> Nuestros Servicios
        </h2>
        <p class="card-subtitle">Más de 50 años de experiencia en la industria molinera</p>
        
        <div class="feature-grid">
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-industry"></i>
            </div>
            <div class="feature-text">
              <h3>Molienda de Arroz</h3>
              <p>Proceso artesanal con tecnología de vanguardia para garantizar máxima calidad en cada grano.</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-award"></i>
            </div>
            <div class="feature-text">
              <h3>Control de Calidad</h3>
              <p>Rigurosos estándares de control en cada etapa para asegurar productos de excelencia superior.</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-truck-loading"></i>
            </div>
            <div class="feature-text">
              <h3>Distribución Nacional</h3>
              <p>Red logística eficiente que lleva nuestros productos frescos a todo el territorio nacional.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <div class="feature-text">
              <h3>Productos Orgánicos</h3>
              <p>Línea premium de harinas orgánicas certificadas para clientes que valoran lo natural.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer>
      <p style="margin-bottom: 20px; font-weight: 500;">
        © {{ date('Y') }} <span style="color: var(--gold-primary);">Molino Los Sauces S.A.</span> - Tradición y Calidad desde 1972
      </p>
      <div class="footer-contact">
        <div class="contact-item">
          <i class="fas fa-phone-alt"></i>
          <span>(011) 4567-8901</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>molinolossauces@gmail.com</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>Bolivia, Santa Cruz, Vallegrande</span>
        </div>
      </div>
    </footer>
  </div>

  <!-- Scripts de AdminLTE -->
  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  <script>
    // Crear partículas dinámicas
    const particlesContainer = document.getElementById('particles');
    const particleCount = 30;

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

    // Efecto parallax suave en movimiento del mouse
    document.addEventListener('mousemove', (e) => {
      const cards = document.querySelectorAll('.modern-card');
      const x = e.clientX / window.innerWidth;
      const y = e.clientY / window.innerHeight;
      
      cards.forEach((card, index) => {
        const speed = (index + 1) * 2;
        const xPos = (x - 0.5) * speed;
        const yPos = (y - 0.5) * speed;
        card.style.transform = `translate(${xPos}px, ${yPos}px)`;
      });
    });

    // Reset al salir
    document.addEventListener('mouseleave', () => {
      const cards = document.querySelectorAll('.modern-card');
      cards.forEach(card => {
        card.style.transform = 'translate(0, 0)';
      });
    });
  </script>
</body>
</html>