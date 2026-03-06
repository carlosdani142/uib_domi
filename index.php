<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UIB DOMI - Plataforma de Delivery | Restaurantes, Farmacia y Supermercado</title>

    <meta name="description" content="UIB DOMI es la plataforma de delivery más rápida y confiable.">
    <meta name="keywords" content="delivery, comida, farmacia, supermercado, restaurantes">
    <meta name="author" content="UIB DOMI">

    <link rel="icon" type="image/jpeg" href="assets/images/logofinal.jpeg">

    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/auth.css?v=2">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/new-components.css">
    <link rel="stylesheet" href="assets/css/glass-modals.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.344.0/lucide.min.css" rel="stylesheet">

    <!-- glass-modals.css ya cargado arriba -->

</head>


<body>

    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">

                <div class="logo">
                    <img src="assets/images/logofinal.jpeg" alt="UIB DOMI" class="logo-img">
                    <h1>UIB DOMI</h1>
                </div>

                <!-- Búsqueda Global -->

                <nav class="desktop-nav">
                    <a href="pages/restaurants.php" class="nav-link">Restaurantes</a>
                    <a href="pages/pharmacy.php" class="nav-link">Farmacia</a>
                    <a href="pages/supermarket.php" class="nav-link">Súper</a>
                </nav>

                <div class="desktop-cta">
                    <button class="btn-login">Iniciar sesión</button>
                    <button class="btn-register" style="margin-left:10px;">Registrarse</button>
                    <button class="btn-download">Descargar App</button>
                </div>

                <div class="mobile-menu-btn">
                    <button id="menuToggle" class="menu-toggle">
                        <i data-lucide="menu" class="menu-icon"></i>
                        <i data-lucide="x" class="close-icon hidden"></i>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="mobile-menu hidden">
                <div class="mobile-menu-content">
                    <a href="pages/restaurants.php" class="mobile-nav-link">Restaurantes</a>
                    <a href="pages/pharmacy.php" class="mobile-nav-link">Farmacia</a>
                    <a href="pages/supermarket.php" class="mobile-nav-link">Súper</a>
                    <div class="mobile-cta">

                        <button class="mobile-btn-register">Registrarse</button>
                        <button class="mobile-btn-download">Descargar App</button>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- ========================================================= -->
    <!-- 🟧 MODAL LOGIN - Glass -->
    <!-- ========================================================= -->

    <div id="modalLoginChoice" class="glass-modal">
        <div class="glass-content animate-pop">
            <h2 class="glass-title">¿Cómo quieres iniciar sesión?</h2>

            <div class="glass-options">
                <a href="api/registro_cliente/login_cliente.php" class="glass-btn">🧑 Cliente</a>
                <a href="api/registro_domiciliario/login_domi.php" class="glass-btn">🚴 Domiciliario</a>
                <a href="api/registro_negocios/login_negocio.php" class="glass-btn">🏪 Negocio</a>
            </div>

            <button class="glass-close" onclick="closeModal('modalLoginChoice')">Cerrar</button>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- 🟧 MODAL REGISTRO - Glass -->
    <!-- ========================================================= -->

    <div id="modalRegisterChoice" class="glass-modal">
        <div class="glass-content animate-pop">
            <h2 class="glass-title">¿Cómo quieres registrarte?</h2>

            <div class="glass-options">
                <a href="api/registro_cliente/registro_cliente.php" class="glass-btn">🧑 Cliente</a>
                <a href="api/registro_domiciliario/registro_domiciliarios.php" class="glass-btn">🚴 Domiciliario</a>
                <a href="api/registro_negocios/registro_negocio.php" class="glass-btn">🏪 Negocio</a>
            </div>

            <button class="glass-close" onclick="closeModal('modalRegisterChoice')">Cerrar</button>
        </div>
    </div>


    <!-- ========================================================= -->
    <!-- 🔥 SCRIPTS PARA MOSTRAR MODALES -->
    <!-- ========================================================= -->
    <script>
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove('show');
                document.body.style.overflow = '';
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            const btnLogin = document.querySelector('.btn-login');
            const btnRegister = document.querySelector('.btn-register');
            const mobileBtnLogin = document.querySelector('.mobile-btn-login');
            const mobileBtnRegister = document.querySelector('.mobile-btn-register');
            if (btnLogin) btnLogin.onclick = () => openModal('modalLoginChoice');
            if (btnRegister) btnRegister.onclick = () => openModal('modalRegisterChoice');
            if (mobileBtnLogin) mobileBtnLogin.onclick = () => openModal('modalLoginChoice');
            if (mobileBtnRegister) mobileBtnRegister.onclick = () => openModal('modalRegisterChoice');
        });
    </script>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-title">
                        <h1>Todo lo que necesitas, <span class="text-orange">en minutos</span></h1>
                        <p>Miles de restaurantes, farmacias y tiendas esperándote.</p>
                    </div>

                    <!-- Address Search -->
                    <div class="address-search">
                        <h3>¿A dónde quieres que lleguemos?</h3>
                        <div class="search-form">
                            <div class="input-container">
                                <i data-lucide="map-pin" class="input-icon"></i>
                                <input type="text" placeholder="Ingresa tu dirección" class="address-input">
                            </div>
                            <button class="search-btn">
                                <i data-lucide="search"></i> Buscar
                            </button>
                        </div>
                    </div>

                    <!-- App Download -->
                    <div class="app-download">
                        <button class="download-btn ios">
                            <i data-lucide="smartphone"></i> Descargar para iOS
                        </button>
                        <button class="download-btn android">
                            <i data-lucide="smartphone"></i> Descargar para Android
                        </button>
                    </div>
                </div>

                <div class="hero-image">
                    <div class="app-preview">
                        <div class="app-icon">
                            <i data-lucide="utensils-crossed"></i>
                        </div>
                        <h3>App UIB DOMI</h3>
                        <p>Más de 1 millón de descargas</p>
                        <div class="rating">
                            <div class="stars">
                                <i data-lucide="star" class="star"></i>
                                <i data-lucide="star" class="star"></i>
                                <i data-lucide="star" class="star"></i>
                                <i data-lucide="star" class="star"></i>
                                <i data-lucide="star" class="star"></i>
                            </div>
                            <span class="rating-text">4.8 (50k reseñas)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <div class="section-header">
                <h2>¿Qué quieres pedir hoy?</h2>
                <p>Explora todas nuestras categorías disponibles</p>
            </div>

            <div class="services-grid">
                <div class="service-card" data-service="restaurants">
                    <div class="service-icon bg-red">
                        <i data-lucide="utensils-crossed"></i>
                    </div>
                    <h3>Restaurantes</h3>
                    <p>Comida de tus lugares favoritos</p>
                    <span class="service-info">1500+ restaurantes</span>
                </div>

                <div class="service-card" data-service="pharmacy">
                    <div class="service-icon bg-green">
                        <i data-lucide="pill"></i>
                    </div>
                    <h3>Farmacia</h3>
                    <p>Medicamentos y productos de salud</p>
                    <span class="service-info">24/7 disponible</span>
                </div>

                <div class="service-card" data-service="supermarket">
                    <div class="service-icon bg-blue">
                        <i data-lucide="shopping-cart"></i>
                    </div>
                    <h3>Súper</h3>
                    <p>Todo lo que necesitas del mercado</p>
                    <span class="service-info">Más de 10,000 productos</span>
                </div>

                <div class="service-card" data-service="drinks">
                    <div class="service-icon bg-yellow">
                        <i data-lucide="coffee"></i>
                    </div>
                    <h3>Bebidas</h3>
                    <p>Café, jugos y bebidas especiales</p>
                    <span class="service-info">Entrega en 15 min</span>
                </div>

                <div class="service-card" data-service="gifts">
                    <div class="service-icon bg-purple">
                        <i data-lucide="gift"></i>
                    </div>
                    <h3>Regalos</h3>
                    <p>Sorprende a quien más quieres</p>
                    <span class="service-info">Envío express</span>
                </div>

                <div class="service-card" data-service="shipping">
                    <div class="service-icon bg-orange">
                        <i data-lucide="truck"></i>
                    </div>
                    <h3>Envíos</h3>
                    <p>Enviamos lo que necesites</p>
                    <span class="service-info">En toda la ciudad</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits">
        <div class="container">
            <div class="section-header">
                <h2>¿Por qué elegir UIB DOMI?</h2>
                <p>La mejor experiencia de delivery en tu ciudad</p>
            </div>

            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i data-lucide="clock"></i>
                    </div>
                    <h3>Entrega Rápida</h3>
                    <p>Recibe tus pedidos en tiempo récord</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i data-lucide="shield"></i>
                    </div>
                    <h3>Pago Seguro</h3>
                    <p>Transacciones 100% protegidas</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i data-lucide="star"></i>
                    </div>
                    <h3>Calidad Garantizada</h3>
                    <p>Solo trabajamos con los mejores</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>¿Listo para comenzar?</h2>
                <p>Descarga la app y haz tu primer pedido hoy</p>
                <div class="cta-buttons">
                    <button class="cta-btn white">
                        <i data-lucide="smartphone"></i>
                        Descargar App Store
                    </button>
                    <button class="cta-btn black">
                        <i data-lucide="smartphone"></i>
                        Descargar Google Play
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <img src="assets/images/logofinal.jpeg" alt="UIB DOMI" class="footer-logo">
                    <h3>UIB DOMI</h3>
                    <p>La plataforma de delivery más rápida y confiable de la ciudad.</p>
                    <div class="social-links">
                        <div class="social-icon"></div>
                        <div class="social-icon"></div>
                        <div class="social-icon"></div>
                    </div>
                </div>

                <div class="footer-column">
                    <h4>Servicios</h4>
                    <ul>
                        <li><a href="pages/restaurants.php">Restaurantes</a></li>
                        <li><a href="pages/pharmacy.php">Farmacia</a></li>
                        <li><a href="pages/supermarket.php">Súper</a></li>
                        <li><a href="#">Envíos</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Empresa</h4>
                    <ul>
                        <li><a href="#">Acerca de</a></li>
                        <li><a href="#">Carreras</a></li>
                        <li><a href="#">Prensa</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Ayuda</h4>
                    <ul>
                        <li><a href="#">Centro de ayuda</a></li>
                        <li><a href="#">Contacto</a></li>
                        <li><a href="#">Términos</a></li>
                        <li><a href="#">Privacidad</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 <a href="pages/admin-login.html" style="color: inherit; text-decoration: none;">UIB
                        DOMI</a>.
                    Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>

    <!-- Error Handling & Logging -->
    <script src="assets/js/services/ErrorHandler.js" defer></script>
    <script src="assets/js/services/Logger.js" defer></script>

    <!-- Core Services -->
    <script src="assets/js/cache.js?v=2" defer></script>
    <script src="assets/js/lazy-load.js?v=2" defer></script>
    <script src="assets/js/validation.js?v=2" defer></script>
    <script src="assets/js/notifications.js?v=4" defer></script>
    <script src="assets/js/loader.js?v=2" defer></script>
    <script src="assets/js/auth.js"></script>
    <script src="assets/js/glass-modals.js"></script>

    <script src="assets/js/common.js?v=2" defer></script>

    <!-- Service Worker Registration -->
    <script>
        // Registrar Service Worker para PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then((registration) => {
                        console.log('✅ Service Worker registrado:', registration.scope);

                        // Detectar actualizaciones
                        registration.addEventListener('updatefound', () => {
                            const newWorker = registration.installing;
                            newWorker.addEventListener('statechange', () => {
                                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                    // Hay una nueva versión disponible
                                    if (confirm('¡Hay una nueva versión disponible! ¿Deseas actualizar?')) {
                                        newWorker.postMessage({
                                            type: 'SKIP_WAITING'
                                        });
                                        window.location.reload();
                                    }
                                }
                            });
                        });
                    })
                    .catch((error) => {
                        console.error('❌ Error al registrar Service Worker:', error);
                    });
            });
        }
    </script>
</body>

</html>