@extends('layouts.app')

@section('title', 'Accueil')

@section('styles')
<style>
    /* Override de la police */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    /* Hero Section avec design en diagonale */
    .hero {
        padding: 80px 0 120px 0;
        background: linear-gradient(165deg, #FFF5F5 0%, #FFFFFF 50%, #F0F9FF 100%);
        position: relative;
        overflow: hidden;
    }

    /* Formes géométriques décoratives */
    .hero-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        overflow: hidden;
        z-index: 0;
    }

    .shape {
        position: absolute;
        opacity: 0.08;
    }

    .shape-1 {
        width: 600px;
        height: 600px;
        background: linear-gradient(135deg, #E53935, #FF7043);
        border-radius: 50%;
        top: -300px;
        right: -200px;
        animation: float-shape 20s ease-in-out infinite;
    }

    .shape-2 {
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, #FFD54F, #FFCA28);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        bottom: -150px;
        left: -100px;
        animation: float-shape 15s ease-in-out infinite reverse;
    }

    .shape-3 {
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        border-radius: 50%;
        top: 50%;
        left: 10%;
        animation: float-shape 25s ease-in-out infinite;
    }

    @keyframes float-shape {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(120deg); }
        66% { transform: translate(-20px, 20px) rotate(240deg); }
    }

    .hero-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 40px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    /* Colonne gauche - Contenu */
    .hero-content {
        text-align: left;
    }

    .hero-badge {
        display: inline-block;
        background: linear-gradient(135deg, #FFE5E5, #FFF0E5);
        color: #E53935;
        padding: 10px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 30px;
        border: 2px solid #FFD0D0;
        animation: slideInLeft 0.8s ease;
    }

    .hero-title {
        font-size: 68px;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 30px;
        color: #1A1A1A;
        animation: slideInLeft 0.8s ease 0.2s backwards;
        letter-spacing: -1px;
    }

    .hero-title .gradient-text {
        background: linear-gradient(135deg, #E53935, #FF7043, #FFD54F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: block;
    }

    .hero-description {
        font-size: 20px;
        line-height: 1.8;
        color: #555;
        margin-bottom: 45px;
        animation: slideInLeft 0.8s ease 0.4s backwards;
        font-weight: 400;
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        animation: slideInLeft 0.8s ease 0.6s backwards;
    }

    .hero-btn {
        padding: 18px 40px;
        font-size: 17px;
        font-weight: 700;
        border-radius: 15px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #E53935, #FF7043);
        color: white;
        box-shadow: 0 8px 25px rgba(229, 57, 53, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(229, 57, 53, 0.4);
    }

    .btn-secondary {
        background: white;
        color: #E53935;
        border: 2px solid #E53935;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .btn-secondary:hover {
        background: #FFF5F5;
        transform: translateY(-3px);
    }

    /* Colonne droite - Logo */
    .hero-visual {
        position: relative;
        animation: slideInRight 1s ease;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .logo-container {
        position: relative;
        width: 100%;
        max-width: 550px;
        margin: 0 auto;
    }

    .logo-main {
        width: 100%;
        height: auto;
        position: relative;
        z-index: 2;
        animation: gentle-bounce 4s ease-in-out infinite;
        filter: drop-shadow(0 20px 50px rgba(229, 57, 53, 0.2));
    }

    @keyframes gentle-bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* Cercle décoratif derrière le logo */
    .logo-bg-circle {
        position: absolute;
        width: 120%;
        height: 120%;
        top: -10%;
        left: -10%;
        background: linear-gradient(135deg, rgba(229, 57, 53, 0.08), rgba(255, 213, 79, 0.08));
        border-radius: 50%;
        z-index: 1;
        animation: rotate-slow 30s linear infinite;
    }

    @keyframes rotate-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Points décoratifs colorés */
    .decorative-dots {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .dot {
        position: absolute;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        animation: pulse-dot 3s ease-in-out infinite;
    }

    .dot-1 { background: #E53935; top: 10%; left: 5%; animation-delay: 0s; }
    .dot-2 { background: #FFD54F; top: 20%; right: 10%; animation-delay: 0.5s; }
    .dot-3 { background: #64B5F6; bottom: 15%; left: 15%; animation-delay: 1s; }
    .dot-4 { background: #9CCC65; bottom: 25%; right: 5%; animation-delay: 1.5s; }
    .dot-5 { background: #FF7043; top: 50%; right: 20%; animation-delay: 2s; }

    @keyframes pulse-dot {
        0%, 100% { transform: scale(1); opacity: 0.6; }
        50% { transform: scale(1.5); opacity: 1; }
    }

    /* Section Features */
    .features {
        padding: 100px 40px;
        background: white;
    }

    .section-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 80px;
    }

    .section-badge {
        display: inline-block;
        background: linear-gradient(135deg, #E5F3FF, #FFF9E5);
        color: #64B5F6;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 20px;
        border: 2px solid #D0EBFF;
    }

    .section-title {
        font-size: 48px;
        font-weight: 900;
        color: #1A1A1A;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .section-description {
        font-size: 18px;
        color: #666;
        line-height: 1.7;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 35px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .feature-card {
        background: white;
        padding: 45px 35px;
        border-radius: 25px;
        border: 2px solid #F5F5F5;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #E53935, #FF7043, #FFD54F);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .feature-card:hover {
        border-color: #E53935;
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(229, 57, 53, 0.15);
    }

    .feature-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, #FFF5F5, #FFE8E8);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        margin-bottom: 25px;
        transition: all 0.4s ease;
    }

    .feature-icon i {
        background: linear-gradient(135deg, #E53935, #FF7043);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .feature-card:nth-child(2) .feature-icon {
        background: linear-gradient(135deg, #E5F3FF, #D0EBFF);
    }

    .feature-card:nth-child(2) .feature-icon i {
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .feature-card:nth-child(3) .feature-icon {
        background: linear-gradient(135deg, #F1F8E9, #DCEDC8);
    }

    .feature-card:nth-child(3) .feature-icon i {
        background: linear-gradient(135deg, #9CCC65, #7CB342);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .feature-card:nth-child(4) .feature-icon {
        background: linear-gradient(135deg, #FFF9E5, #FFF3D0);
    }

    .feature-card:nth-child(4) .feature-icon i {
        background: linear-gradient(135deg, #FFD54F, #FFCA28);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .feature-title {
        font-size: 22px;
        font-weight: 700;
        color: #1A1A1A;
        margin-bottom: 15px;
    }

    .feature-description {
        font-size: 15px;
        color: #666;
        line-height: 1.7;
    }

    /* Section Stats */
    .stats {
        padding: 80px 40px;
        background: linear-gradient(135deg, #FFF5F5 0%, #F0F9FF 100%);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .stat-card {
        text-align: center;
        padding: 40px 30px;
        background: white;
        border-radius: 20px;
        border: 2px solid #F5F5F5;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    }

    .stat-number {
        font-size: 52px;
        font-weight: 900;
        background: linear-gradient(135deg, #E53935, #FF7043);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 15px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Responsive */
    @media (max-width: 968px) {
        .hero-container {
            grid-template-columns: 1fr;
            gap: 60px;
        }

        .hero-content {
            text-align: center;
        }

        .hero-title {
            font-size: 48px;
        }

        .hero-buttons {
            justify-content: center;
        }

        .logo-container {
            max-width: 400px;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="hero-container">
        <!-- Colonne Gauche - Contenu -->
        <div class="hero-content">
    
            
            <h1 class="hero-title">
                Bienvenue sur
                <span class="gradient-text">ISIMG QRBooks</span>
            </h1>
            
            <p class="hero-description">
                Découvrez votre bibliothèque universitaire intelligente nouvelle génération. 
                Recevez des recommandations personnalisées et profitez d'une expérience moderne et fluide.
            </p>
            
            <div class="hero-buttons">
                <a href="{{ route('register') }}" class="hero-btn btn-primary">
                    <i class="fas fa-rocket"></i>
                    <span>Créer un compte</span>
                </a>
                <a href="{{ route('login') }}" class="hero-btn btn-secondary">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Se connecter</span>
                </a>
            </div>
        </div>

        <!-- Colonne Droite - Logo -->
        <div class="hero-visual">
            <div class="logo-container">
                <div class="logo-bg-circle"></div>
                <div class="decorative-dots">
                    <div class="dot dot-1"></div>
                    <div class="dot dot-2"></div>
                    <div class="dot dot-3"></div>
                    <div class="dot dot-4"></div>
                    <div class="dot dot-5"></div>
                </div>
                <img src="{{ asset('images/logo.png') }}" alt="ISIMG QRBooks" class="logo-main">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="section-header">
        <span class="section-badge">✨ Nos Fonctionnalités</span>
        <h2 class="section-title">Tout ce dont vous avez besoin</h2>
        <p class="section-description">
            Une plateforme complète pensée pour simplifier votre expérience de bibliothèque
        </p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-qrcode"></i>
            </div>
            <h3 class="feature-title">QR Code Rapide</h3>
            <p class="feature-description">
                Visualisez instantanément les informations d'un livre en scannant son QR code unique.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-brain"></i>
            </div>
            <h3 class="feature-title">Recommandations IA</h3>
            <p class="feature-description">
                Découvrez de nouveaux livres grâce à notre système de recommandations intelligent et personnalisé.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-robot"></i>
            </div>
            <h3 class="feature-title">Assistant 24/7</h3>
            <p class="feature-description">
                Un chatbot toujours disponible pour répondre à vos questions et vous guider dans vos recherches.
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-bell"></i>
            </div>
            <h3 class="feature-title">Rappels Automatiques</h3>
            <p class="feature-description">
                Recevez des notifications personnalisées avant chaque date limite de retour de livre.
            </p>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats">
    <div class="stats-grid">
        <div class="stat-card">            
            <div class="stat-number">{{ $stats['books'] ?? '5000+' }}</div>
            <div class="stat-label">Livres Disponibles</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['students'] ?? '32' }}</div>
            <div class="stat-label">Étudiants Inscrits</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['categories'] ?? '15+' }}</div>
            <div class="stat-label">Catégories</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Accès en Ligne</div>
        </div>
    </div>
</section>
@endsection