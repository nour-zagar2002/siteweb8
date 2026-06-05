<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - ISIMG QRBooks</title>

    <!-- Google Fonts - Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-red: #E53935;
            --primary-orange: #FF7043;
            --primary-yellow: #FFD54F;
            --primary-blue: #64B5F6;
            --primary-green: #9CCC65;
            --primary-purple: #8E24AA;
            --dark-text: #1A1A1A;
            --gray-text: #666;
            --light-gray: #F5F5F5;
            --border-color: #E0E0E0;
            --bg-primary: #FFFFFF;
            --card-bg: #FFFFFF;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--dark-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Page Transitions */
        .main-content > * {
            animation: fadeInUp 0.4s ease forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stagger children animations */
        .books-grid .book-card,
        .suggestions-grid .suggestion-card,
        .overdue-list .overdue-card {
            animation: fadeInUp 0.4s ease forwards;
            opacity: 0;
        }

        .books-grid .book-card:nth-child(1) { animation-delay: 0.05s; }
        .books-grid .book-card:nth-child(2) { animation-delay: 0.1s; }
        .books-grid .book-card:nth-child(3) { animation-delay: 0.15s; }
        .books-grid .book-card:nth-child(4) { animation-delay: 0.2s; }
        .books-grid .book-card:nth-child(5) { animation-delay: 0.25s; }
        .books-grid .book-card:nth-child(6) { animation-delay: 0.3s; }
        .books-grid .book-card:nth-child(7) { animation-delay: 0.35s; }
        .books-grid .book-card:nth-child(8) { animation-delay: 0.4s; }

        /* Navbar Moderne */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-nav {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo-nav img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .logo-nav:hover {
            opacity: 0.8;
        }

        .logo-text-nav h1 {
            font-size: 22px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .logo-text-nav p {
            font-size: 11px;
            color: var(--gray-text);
            margin: 0;
            font-weight: 500;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-btn {
            padding: 12px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .nav-btn-primary {
            background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
            color: white;
            box-shadow: 0 4px 15px rgba(229, 57, 53, 0.25);
        }

        .nav-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(229, 57, 53, 0.35);
        }

        .nav-btn-secondary {
            background: white;
            color: var(--primary-red);
            border: 2px solid var(--primary-red);
        }

        .nav-btn-secondary:hover {
            background: #FFF5F5;
        }

        /* User Info in Navbar */
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 20px;
            background: var(--light-gray);
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .user-info:hover {
            background: #FFF5F5;
            transform: translateY(-2px);
        }

        [data-theme="dark"] .user-info:hover {
            background: rgba(229, 57, 53, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        .user-details h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark-text);
            margin: 0;
        }

        .user-details p {
            font-size: 12px;
            color: var(--gray-text);
            margin: 0;
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex: 1;
        }

        /* Alerts */
        .alert {
            padding: 16px 24px;
            border-radius: 12px;
            margin: 20px 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #E8F5E9;
            border-left: 4px solid var(--primary-green);
            color: #2E7D32;
        }

        .alert-error {
            background: #FFEBEE;
            border-left: 4px solid var(--primary-red);
            color: #C62828;
        }

        .alert i {
            font-size: 20px;
        }

        /* Footer */
        .footer {
            background: var(--light-gray);
            padding: 40px 0;
            margin-top: 80px;
            border-top: 1px solid var(--border-color);
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            text-align: center;
        }

        .footer-logo {
            margin-bottom: 20px;
        }

        .footer-logo img {
            width: 60px;
            height: 60px;
            opacity: 0.8;
        }

        .footer p {
            color: var(--gray-text);
            font-size: 14px;
            margin: 10px 0;
            font-weight: 500;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
        }

        .footer-links a {
            color: var(--gray-text);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
            font-weight: 600;
        }

        .footer-links a:hover {
            color: var(--primary-red);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
        }

        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid var(--border-color);
            z-index: 9999;
            padding: 8px 0;
        }

        .mobile-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px;
            text-decoration: none;
            color: var(--gray-text);
            font-size: 11px;
            font-weight: 600;
            transition: all 0.2s ease;
            position: relative;
        }

        .mobile-nav-item i {
            font-size: 20px;
            transition: transform 0.2s ease;
        }

        .mobile-nav-item.active {
            color: var(--primary-blue);
        }

        .mobile-nav-item.active i {
            transform: translateY(-2px);
        }

        .mobile-nav-badge {
            position: absolute;
            top: 0;
            right: 50%;
            transform: translateX(10px);
            background: var(--primary-red);
            color: white;
            font-size: 9px;
            min-width: 16px;
            height: 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .mobile-bottom-nav {
                display: flex;
            }
            
            .main-content {
                margin-bottom: 60px;
            }
            
            .user-details {
                display: none;
            }
        }

        /* Theme Toggle */
        #theme-toggle:hover {
            transform: rotate(15deg) scale(1.1);
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            background: var(--card-bg);
            color: var(--dark-text);
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 40px var(--shadow-color);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            max-width: 400px;
            pointer-events: auto;
            animation: slideInRight 0.3s ease, fadeOut 0.3s ease 2.7s forwards;
            border-left: 4px solid var(--primary-green);
        }

        .toast.error {
            border-left-color: var(--primary-red);
        }

        .toast.warning {
            border-left-color: var(--primary-yellow);
        }

        .toast.info {
            border-left-color: var(--primary-blue);
        }

        .toast-icon {
            font-size: 20px;
        }

        .toast-message {
            flex: 1;
            font-weight: 500;
            font-size: 14px;
        }

        .toast-close {
            background: none;
            border: none;
            color: var(--gray-text);
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            line-height: 1;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }

        /* Ripple Effect */
        .ripple {
            position: relative;
            overflow: hidden;
        }

        .ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .ripple:active::after {
            width: 300px;
            height: 300px;
        }

        /* Magnetic Button Hover */
        .magnetic-btn {
            transition: transform 0.2s ease-out;
        }

        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, var(--light-gray) 25%, rgba(0,0,0,0.1) 50%, var(--light-gray) 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
            border-radius: 8px;
        }

        .skeleton-text {
            height: 16px;
            margin-bottom: 8px;
        }

        .skeleton-title {
            height: 24px;
            width: 70%;
            margin-bottom: 12px;
        }

        .skeleton-card {
            height: 300px;
            border-radius: 20px;
        }

        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        [data-theme="dark"] .skeleton {
            background: linear-gradient(90deg, #2a2a2a 25%, #3a3a3a 50%, #2a2a2a 75%);
            background-size: 200% 100%;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 20px;
            }

            .logo-nav img {
                width: 40px;
                height: 40px;
            }

            .logo-text-nav h1 {
                font-size: 18px;
            }

            .nav-menu {
                gap: 10px;
            }

            .nav-btn {
                padding: 10px 20px;
                font-size: 13px;
            }

            .user-info {
                padding: 6px 15px;
            }

            .user-details {
                display: none;
            }

            /* Bottom Navigation Mobile */
            .mobile-bottom-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: var(--card-bg);
                border-top: 1px solid var(--border-color);
                z-index: 999;
                padding: 8px 0;
                backdrop-filter: blur(10px);
                background: rgba(var(--card-bg), 0.95);
                transition: background-color 0.3s ease, border-color 0.3s ease;
            }

            .mobile-nav-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                padding: 8px;
                text-decoration: none;
                color: var(--gray-text);
                font-size: 11px;
                font-weight: 600;
                transition: all 0.2s ease;
                position: relative;
            }

            .mobile-nav-item i {
                font-size: 20px;
                transition: transform 0.2s ease;
            }

            .mobile-nav-item.active {
                color: var(--primary-blue);
            }

            .mobile-nav-item.active i {
                transform: translateY(-2px);
            }

            .mobile-nav-item:hover {
                color: var(--primary-blue);
            }

            .mobile-nav-badge {
                position: absolute;
                top: 2px;
                right: 50%;
                transform: translateX(12px);
                background: var(--primary-red);
                color: white;
                font-size: 9px;
                min-width: 16px;
                height: 16px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0 4px;
                font-weight: 700;
            }

            /* Adjust main content margin for mobile bottom nav */
            .main-content {
                margin-bottom: 60px;
            }

            /* Hide default user details on mobile */
            .user-details {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .mobile-bottom-nav {
                display: none !important;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            @php
                $currentRoute = request()->route() ? request()->route()->getName() : null;
                $isDashboard = in_array($currentRoute, ['admin.dashboard', 'librarian.dashboard', 'student.dashboard']);
            @endphp

            @if(!$isDashboard)
                <a href="{{ route('home') }}" class="logo-nav">
            @else
                <div class="logo-nav">
            @endif
                <img src="{{ asset('images/logo.png') }}" alt="ISIMG QRBooks">
                <div class="logo-text-nav">
                    <h1>ISIMG QRBooks</h1>
                    <p>Bibliothèque Intelligente</p>
                </div>
            @if(!$isDashboard)
                </a>
            @else
                </div>
            @endif

            <div class="nav-menu">
                @guest
                    <a href="{{ route('login') }}" class="nav-btn nav-btn-secondary">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion</span>
                    </a>
                    <a href="{{ route('register') }}" class="nav-btn nav-btn-primary">
                        <i class="fas fa-user-plus"></i>
                        <span>Inscription</span>
                    </a>
                @else
                        @php
                            $dashboardRoute = match (Auth::user()->role) {
                                'admin' => route('admin.dashboard'),
                                'librarian' => route('librarian.dashboard'),
                                'student' => route('student.dashboard'),
                                default => route('home'),
                            };

                            $userInfoRoute = Auth::user()->role === 'student'
                                ? route('student.settings')
                                : $dashboardRoute;
                        @endphp

                        <a href="{{ $userInfoRoute }}" class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="user-details">
                                <h4>{{ Auth::user()->name }}</h4>
                                <p>{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                        </a>
                        
                        {{-- Notifications pour Bibliothécaire, Admin et Étudiant --}}
                        @if(in_array(Auth::user()->role, ['librarian', 'admin', 'student']))
                            @include('notifications')
                        @endif
                        
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-btn nav-btn-secondary">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
        <footer class="footer">
            <div class="footer-container">
                @php
                    $currentRoute = request()->route() ? request()->route()->getName() : null;
                    $isDashboard = in_array($currentRoute, ['admin.dashboard', 'librarian.dashboard', 'student.dashboard']);
                @endphp

                @if(!$isDashboard)
                    <a href="{{ route('home') }}" class="footer-logo">
                @else
                    <div class="footer-logo">
                @endif
                    <img src="{{ asset('images/logo.png') }}" alt="ISIMG QRBooks">
                @if(!$isDashboard)
                    </a>
                @else
                    </div>
                @endif
                <p>&copy; {{ now()->year }} ISIMG QRBooks - Institut Supérieur d'Informatique et de Multimédia de Gabès</p>
                <div class="footer-links">
                    <a href="{{ route('about') }}">À propos</a>
                    <a href="{{ route('contact') }}">Contact</a>
                    <a href="{{ route('help') }}">Aide</a>
                    <a href="{{ route('privacy') }}">Confidentialité</a>
                </div>
            </div>
        </footer>

    @yield('scripts')

    <!-- Font Awesome SVG rendering: avoids empty square icons when webfonts fail. -->
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>

    <!-- Toast Notifications System -->
    <script>
        class ToastManager {
            constructor() {
                this.container = null;
                this.init();
            }

            init() {
                // Create container if it doesn't exist
                if (!document.querySelector('.toast-container')) {
                    this.container = document.createElement('div');
                    this.container.className = 'toast-container';
                    document.body.appendChild(this.container);
                } else {
                    this.container = document.querySelector('.toast-container');
                }
            }

            show(message, type = 'success', duration = 3000) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-circle',
                    warning: 'fa-exclamation-triangle',
                    info: 'fa-info-circle'
                };

                toast.innerHTML = `
                    <i class="fas ${icons[type] || icons.info} toast-icon"></i>
                    <span class="toast-message">${message}</span>
                    <button class="toast-close">&times;</button>
                `;

                this.container.appendChild(toast);

                // Close on click
                toast.querySelector('.toast-close').addEventListener('click', () => {
                    this.dismiss(toast);
                });

                // Auto dismiss
                setTimeout(() => {
                    this.dismiss(toast);
                }, duration);
            }

            dismiss(toast) {
                toast.style.animation = 'fadeOut 0.3s ease forwards';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }
        }

        // Initialize global toast manager
        window.toast = new ToastManager();

        // Convert Laravel session alerts to toasts on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Success alerts
            @if(session('success'))
                window.toast.show('{{ session("success") }}', 'success', 4000);
            @endif

            // Error alerts
            @if(session('error'))
                window.toast.show('{{ session("error") }}', 'error', 5000);
            @endif

            // Multiple errors
            @if($errors->any())
                @foreach($errors->all() as $error)
                    window.toast.show('{{ $error }}', 'error', 5000);
                @endforeach
            @endif
        });
    </script>

    <!-- Chatbot (pour tous les utilisateurs connectes) -->
    @auth
        @include('components.chatbot')
    @endauth
</body>
</html>
