<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            --dark-text: #1A1A1A;
            --gray-text: #666;
            --light-gray: #F5F5F5;
            --border-color: #E0E0E0;
        }

        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #FFFFFF;
            color: var(--dark-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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
            transition: transform 0.3s ease;
        }

        .logo-nav:hover {
            transform: scale(1.02);
        }

        .logo-nav img {
            width: 50px;
            height: 50px;
            object-fit: contain;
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

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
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
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="logo-nav">
                <img src="{{ asset('images/logo.png') }}" alt="ISIMG QRBooks">
                <div class="logo-text-nav">
                    <h1>ISIMG QRBooks</h1>
                    <p>Bibliothèque Intelligente</p>
                </div>
            </a>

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
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="user-details">
                            <h4>{{ Auth::user()->name }}</h4>
                            <p>{{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                    </div>
                    
                    {{-- Notifications pour Bibliothécaire, Admin et Étudiant --}}
                    @if(Auth::user()->role === 'librarian' || Auth::user()->role === 'admin' || Auth::user()->role === 'student')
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
            <div class="footer-logo">
                <img src="{{ asset('images/logo.png') }}" alt="ISIMG QRBooks">
            </div>
            <p>&copy; {{ now()->year }} ISIMG QRBooks - Institut Supérieur d'Informatique et de Multimédia de Gabès</p>
            <div class="footer-links">
                <a href="{{ route('about') }}">À propos</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('help') }}">Aide</a>
                <a href="{{ route('privacy') }}">Confidentialité</a>
            </div>
        </div>
    </footer>

    <!-- Font Awesome JS (pour icônes dynamiques) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
    
    @yield('scripts')

    <!-- Chatbot (uniquement pour utilisateurs connectés) -->
    @auth
        @include('components.chatbot')
    @endauth

    <!-- Font Awesome JS (pour icônes dynamiques) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
    
    @yield('scripts')
</body>
</html>
</body>
</html>