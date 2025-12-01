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
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --dark-bg: #0f172a;
      --dark-card: #1e293b;
      --gold-primary: #d4af37;
      --gold-secondary: #f7ef8a;
      --accent-light: #cbd5e1;
      --text-light: #f8fafc;
    }
    
    body {
      background: linear-gradient(135deg, var(--dark-bg), #1a202c);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-light);
      font-family: 'Montserrat', sans-serif;
      position: relative;
      overflow-x: hidden;
    }

    /* Fondo con patrón sutil */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: 
        radial-gradient(circle at 15% 50%, rgba(212, 175, 55, 0.03) 0%, transparent 25%),
        radial-gradient(circle at 85% 30%, rgba(212, 175, 55, 0.03) 0%, transparent 25%);
      z-index: -1;
    }

    .welcome-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 100%;
      max-width: 1200px;
      padding: 20px;
    }

    .welcome-header {
      text-align: center;
      margin-bottom: 50px;
      animation: fadeInDown 1s ease;
      position: relative;
      padding: 0 20px;
    }

    .welcome-header::after {
      content: '';
      position: absolute;
      width: 150px;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold-primary), transparent);
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
    }

    .welcome-header h1 {
      font-family: 'Cinzel', serif;
      font-size: 3rem;
      font-weight: 600;
      margin-bottom: 15px;
      letter-spacing: 1px;
    }

    .welcome-header p {
      font-size: 1.2rem;
      color: var(--accent-light);
      max-width: 700px;
      margin: 20px auto 0;
      line-height: 1.6;
      font-weight: 300;
    }

    .company-name {
      color: var(--gold-primary);
      position: relative;
      display: inline-block;
    }

    .company-name::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 1px;
      background: var(--gold-secondary);
      bottom: -2px;
      left: 0;
      transform: scaleX(0);
      transform-origin: right;
      transition: transform 0.4s ease;
    }

    .company-name:hover::after {
      transform: scaleX(1);
      transform-origin: left;
    }

    .content-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 50px;
      width: 100%;
    }

    .welcome-box {
      background: var(--dark-card);
      border-radius: 12px;
      padding: 50px 40px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.05);
      max-width: 450px;
      width: 100%;
      transition: all 0.4s ease;
      animation: fadeInUp 1s ease 0.2s both;
      position: relative;
      overflow: hidden;
    }

    .welcome-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--gold-primary), var(--gold-secondary));
    }

    .welcome-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    }

    .features-box {
      background: var(--dark-card);
      border-radius: 12px;
      padding: 50px 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.05);
      max-width: 450px;
      width: 100%;
      animation: fadeInUp 1s ease 0.4s both;
      position: relative;
      overflow: hidden;
    }

    .features-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--gold-primary), var(--gold-secondary));
    }

    .box-title {
      font-family: 'Cinzel', serif;
      text-align: center;
      margin-bottom: 35px;
      font-size: 1.8rem;
      font-weight: 600;
      position: relative;
      padding-bottom: 15px;
    }

    .box-title::after {
      content: '';
      position: absolute;
      width: 50px;
      height: 2px;
      background: var(--gold-primary);
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
    }

    .feature-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 25px;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      padding: 20px;
      border-radius: 8px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.03);
    }

    .feature-item:hover {
      background: rgba(255, 255, 255, 0.06);
      transform: translateX(5px);
    }

    .feature-icon {
      background: rgba(212, 175, 55, 0.1);
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 20px;
      flex-shrink: 0;
      color: var(--gold-primary);
      font-size: 1.2rem;
      border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .feature-text h3 {
      margin: 0 0 8px 0;
      font-size: 1.1rem;
      font-weight: 500;
      color: var(--text-light);
    }

    .feature-text p {
      margin: 0;
      color: var(--accent-light);
      font-size: 0.9rem;
      line-height: 1.5;
      font-weight: 300;
    }

    .btn-custom {
      border-radius: 30px;
      font-weight: 500;
      width: 100%;
      margin-bottom: 20px;
      transition: all 0.4s ease;
      padding: 14px;
      position: relative;
      overflow: hidden;
      z-index: 1;
      border: none;
      letter-spacing: 0.5px;
      font-size: 1rem;
    }

    .btn-custom::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s;
      z-index: -1;
    }

    .btn-custom:hover::before {
      left: 100%;
    }

    .btn-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 7px 20px rgba(0, 0, 0, 0.3);
    }

    .btn-primary-custom {
      background: linear-gradient(135deg, var(--gold-primary), #b8941f);
      color: #1a202c;
      font-weight: 600;
    }

    .btn-primary-custom:hover {
      background: linear-gradient(135deg, #b8941f, var(--gold-primary));
      color: #1a202c;
    }

    .btn-outline-custom {
      background: transparent;
      border: 1.5px solid var(--gold-primary);
      color: var(--gold-primary);
    }

    .btn-outline-custom:hover {
      background: var(--gold-primary);
      color: #1a202c;
    }

    .password-link {
      display: block;
      text-align: center;
      margin-top: 25px;
      color: var(--accent-light);
      font-size: 0.9rem;
      transition: color 0.3s ease;
      text-decoration: none;
    }

    .password-link:hover {
      color: var(--gold-primary);
    }

    footer {
      margin-top: 60px;
      text-align: center;
      color: var(--accent-light);
      font-size: 0.9rem;
      animation: fadeIn 1s ease 0.6s both;
      padding: 25px 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.05);
      width: 100%;
      max-width: 900px;
    }

    .footer-contact {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      margin-top: 15px;
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--accent-light);
      font-size: 0.9rem;
    }

    .contact-item i {
      color: var(--gold-primary);
    }

    /* Animaciones */
    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    /* Elementos decorativos */
    .decoration {
      position: absolute;
      z-index: -1;
      opacity: 0.03;
    }

    .decoration-1 {
      top: 5%;
      left: 5%;
      font-size: 150px;
      color: var(--gold-primary);
    }

    .decoration-2 {
      bottom: 5%;
      right: 5%;
      font-size: 150px;
      color: var(--gold-primary);
    }

    /* Responsividad */
    @media (max-width: 992px) {
      .content-wrapper {
        flex-direction: column;
        align-items: center;
      }
      
      .welcome-header h1 {
        font-size: 2.5rem;
      }
      
      .welcome-header p {
        font-size: 1.1rem;
      }
      
      .decoration {
        display: none;
      }
      
      .footer-contact {
        flex-direction: column;
        gap: 10px;
      }
    }

    @media (max-width: 576px) {
      .welcome-box, .features-box {
        padding: 40px 25px;
      }
      
      .welcome-header h1 {
        font-size: 2rem;
      }
      
      .feature-item {
        flex-direction: column;
        text-align: center;
      }
      
      .feature-icon {
        margin-right: 0;
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>

  <!-- Elementos decorativos -->
  <div class="decoration decoration-1">
    <i class="fas fa-wheat"></i>
  </div>
  <div class="decoration decoration-2">
    <i class="fas fa-wheat"></i>
  </div>

  <div class="welcome-container">
    <div class="welcome-header">
      <h1><span class="company-name">Molino Los Sauces</span></h1>
      <p>Excelencia y tradición en molienda desde 1972. Sistema de gestión integral</p>
    </div>

    <div class="content-wrapper">
      <div class="welcome-box">
        <h2 class="box-title">Acceso al Sistema</h2>
        <p class="mb-4" style="color: var(--accent-light); font-weight: 300;">Gestión de producción, inventario y clientes</p>

        <a href="{{ route('login') }}" class="btn btn-primary-custom btn-custom">
          <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
        </a>

        <a href="{{ route('register') }}" class="btn btn-outline-custom btn-custom">
          <i class="fas fa-user-plus mr-2"></i> Registrarse
        </a>
        
        <a href="#" class="password-link">
          <i class="fas fa-key mr-1"></i> ¿Olvidaste tu contraseña?
        </a>
      </div>

      <div class="features-box">
        <h2 class="box-title">Nuestros Servicios</h2>
        
        <div class="feature-grid">
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-industry"></i>
            </div>
            <div class="feature-text">
              <h3>Molienda de Arroz</h3>
              <p>Proceso artesanal con la más avanzada tecnología para garantizar la mejor calidad.</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-award"></i>
            </div>
            <div class="feature-text">
              <h3>Control de Calidad</h3>
              <p>Rigurosos controles en cada etapa del proceso para asegurar productos de excelencia.</p>
            </div>
          </div>
          
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-truck-loading"></i>
            </div>
            <div class="feature-text">
              <h3>Distribución Nacional</h3>
              <p>Llegamos a todos los rincones del país con nuestros productos frescos y de calidad.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <div class="feature-text">
              <h3>Productos Orgánicos</h3>
              <p>Línea especial de harinas para clientes que buscan lo más natural.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <footer>
      <p>© {{ date('Y') }} Molino Los Sauces S.A. - Tradición y Calidad desde 1972</p>
      <div class="footer-contact">
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <span>(011) 4567-8901</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>molinolossauces@gmail.com</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>Boliva, Santa Cruz, Vallegrande</span>
        </div>
      </div>
    </footer>
  </div>

  <!-- Scripts de AdminLTE -->
  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
</body>
</html>