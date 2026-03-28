<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Finanzas App - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- PWA -->
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#667eea">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Finanzas">
<link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">





    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Sidebar responsive */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        /* Cards responsive */
        .card-stats {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            cursor: pointer;
        }
        
        .card-stats:hover {
            transform: translateY(-5px);
        }
        
        .income-card {
            border-left: 4px solid #28a745;
        }
        
        .expense-card {
            border-left: 4px solid #dc3545;
        }
        
        .balance-card {
            border-left: 4px solid #17a2b8;
        }
        
        /* Botón de menú móvil */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                position: fixed;
                left: -100%;
                top: 0;
                width: 80%;
                max-width: 300px;
                z-index: 999;
                transition: left 0.3s ease;
                overflow-y: auto;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .main-content {
                padding: 60px 15px 15px 15px !important;
            }
            
            .card-stats {
                margin-bottom: 15px;
            }
            
            /* Ajustar tablas para móvil */
            .table-responsive {
                font-size: 14px;
            }
            
            .table td, .table th {
                padding: 8px;
            }
            
            /* Botones más pequeños en móvil */
            .btn {
                padding: 6px 12px;
                font-size: 14px;
            }
            
            /* Títulos más pequeños */
            h1 {
                font-size: 1.5rem;
            }
            
            h3 {
                font-size: 1.2rem;
            }
        }
        
        /* Tablets */
        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar {
                position: fixed;
                left: -100%;
                top: 0;
                width: 250px;
                z-index: 999;
                transition: left 0.3s ease;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .main-content {
                width: 100% !important;
                padding: 60px 20px 20px 20px !important;
            }
        }
        
        /* Overlay para móvil */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }
        
        .overlay.active {
            display: block;
        }
        
        /* Animaciones */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Mejoras para formularios en móvil */
        @media (max-width: 768px) {
            .form-control, .form-select {
                font-size: 16px; /* Evita zoom en iOS */
                padding: 10px;
            }
            
            .modal-dialog {
                margin: 10px;
            }
        }
        
        /* Scroll suave */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <!-- Botón menú móvil -->
    <button class="menu-toggle" onclick="toggleMenu()">
        <i class="fas fa-bars"></i> Menú
    </button>
    
    <!-- Overlay -->
    <div class="overlay" onclick="toggleMenu()"></div>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 col-lg-2 d-md-block sidebar p-3" id="sidebar">
                <div class="position-sticky">
                    <div class="text-center mb-4">
                        <i class="fas fa-coins fa-3x mb-2"></i>
                        <h4 class="d-none d-md-block">Finanzas App</h4>
                    </div>


                  <!-- Agrega esto dentro del sidebar, antes del menú -->



                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-white bg-opacity-25 rounded' : '' }}">
                                <i class="fas fa-chart-line me-2"></i> <span class="d-none d-md-inline">Dashboard</span>
                                <span class="d-md-none">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="{{ route('transactions.index') }}" class="nav-link text-white {{ request()->routeIs('transactions.*') ? 'active bg-white bg-opacity-25 rounded' : '' }}">
                                <i class="fas fa-exchange-alt me-2"></i> <span class="d-none d-md-inline">Transacciones</span>
                                <span class="d-md-none">Transacciones</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="{{ route('categories.index') }}" class="nav-link text-white {{ request()->routeIs('categories.*') ? 'active bg-white bg-opacity-25 rounded' : '' }}">
                                <i class="fas fa-tags me-2"></i> <span class="d-none d-md-inline">Categorías</span>
                                <span class="d-md-none">Categorías</span>
                            </a>
                        </li>


                           <li class="nav-item mb-2">
    <a href="{{ route('budgets.index') }}" class="nav-link text-white {{ request()->routeIs('budgets.*') ? 'active bg-white bg-opacity-25 rounded' : '' }}">
        <i class="fas fa-chart-pie me-2"></i> <span class="d-none d-md-inline">Presupuestos</span>
        <span class="d-md-none">Presupuestos</span>
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('budgets.summary') }}" class="nav-link text-white">
        <i class="fas fa-chart-bar me-2"></i> <span class="d-none d-md-inline">Resumen Anual</span>
        <span class="d-md-none">Resumen</span>
    </a>
</li>



                        @auth
                        <li class="nav-item mt-4 pt-3 border-top border-light">
                            <a href="{{ route('logout') }}" class="nav-link text-white" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> <span class="d-none d-md-inline">Cerrar Sesión</span>
                                <span class="d-md-none">Salir</span>
                            </a>




                            
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                        @endauth
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 py-4 main-content" id="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Función para toggle del menú en móvil
        function toggleMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            // Cerrar menú al hacer clic en un enlace
            if (sidebar.classList.contains('active')) {
                document.querySelectorAll('#sidebar a').forEach(link => {
                    link.addEventListener('click', () => {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                    });
                });
            }
        }
        
        // Cerrar menú al redimensionar a desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.querySelector('.overlay');
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
        
        // Animación de entrada
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.main-content').classList.add('fade-in');
        });
    </script>
    @stack('scripts')

<!-- Service Worker -->
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/service-worker.js')
            .then(function(reg) {
                console.log('Service Worker registrado!', reg);
            })
            .catch(function(err) {
                console.log('Error al registrar Service Worker:', err);
            });
    });
}

// Botón de instalación
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    const installBtn = document.getElementById('installBtn');
    if (installBtn) {
        installBtn.style.display = 'block';
        installBtn.onclick = () => {
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(() => {
                deferredPrompt = null;
                installBtn.style.display = 'none';
            });
        };
    }
});
</script>

<!-- Botón de instalación flotante -->
<button id="installBtn" style="display: none; position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: #28a745; color: white; border: none; border-radius: 50px; padding: 12px 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); cursor: pointer;">
    <i class="fas fa-download"></i> Instalar App
</button>




</body>
</html>