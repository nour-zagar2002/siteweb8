@extends('layouts.app')

@section('title', 'À propos')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .about-page {
        padding: 60px 0;
        min-height: calc(100vh - 200px);
    }

    .hero-section {
        background: white;
        border-radius: 20px;
        padding: 60px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .hero-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 50px;
        box-shadow: 0 10px 30px rgba(229, 57, 53, 0.3);
    }

    .hero-section h1 {
        font-size: 42px;
        font-weight: 900;
        background: linear-gradient(135deg, #E53935, #EF5350);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
    }

    .hero-section p {
        font-size: 18px;
        color: #666;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.8;
    }

    .content-section {
        background: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-size: 28px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-title i {
        color: #E53935;
        font-size: 32px;
    }

    .content-section p {
        font-size: 16px;
        color: #666;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .feature-card {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
    }

    .feature-card h3 {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .feature-card p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .stat-box {
        background: linear-gradient(135deg, #E53935, #EF5350);
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        color: white;
    }

    .stat-number {
        font-size: 42px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
    }
</style>
@endsection

@section('content')
<div class="about-page">
    <div class="container">

        <div class="hero-section">
            <div class="hero-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <h1>À propos d'ISIMG QRBooks</h1>
            <p>
                ISIMG QRBooks est une plateforme moderne de gestion de bibliothèque développée pour l'Institut Supérieur d'Informatique et de Multimédia de Gabès. Notre mission est de simplifier la gestion des livres et d'améliorer l'expérience des étudiants grâce à la technologie QR Code.
            </p>
        </div>

        <div class="content-section">
            <div class="section-title">
                <i class="fas fa-lightbulb"></i>
                Notre Vision
            </div>
            <p>
                Nous croyons que l'accès à la connaissance doit être simple, rapide et accessible à tous. C'est pourquoi nous avons créé ISIMG QRBooks, une solution complète qui combine un site web intuitif et une application mobile dédiée aux étudiants.
            </p>
            <p>
                En utilisant la technologie QR Code, nous avons réduit le temps d'emprunt de 5 minutes à moins de 10 secondes, tout en offrant aux étudiants la possibilité de consulter la disponibilité des livres en temps réel depuis leur smartphone.
            </p>
        </div>

        <div class="content-section">
            <div class="section-title">
                <i class="fas fa-rocket"></i>
                Nos Fonctionnalités
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h3>QR Code Intelligent</h3>
                    <p>Scannez et empruntez un livre en quelques secondes</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Application Mobile</h3>
                    <p>Consultez le catalogue depuis votre smartphone</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifications Automatiques</h3>
                    <p>Recevez des rappels pour vos dates de retour</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Propositions de Livres</h3>
                    <p>Suggérez de nouveaux livres à acheter</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Statistiques Avancées</h3>
                    <p>Suivez l'utilisation de la bibliothèque</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Historique Complet</h3>
                    <p>Consultez tous vos emprunts passés</p>
                </div>
            </div>
        </div>

        <div class="content-section">
            <div class="section-title">
                <i class="fas fa-users"></i>
                Pour Qui ?
            </div>
            <p>
                ISIMG QRBooks s'adresse à trois catégories d'utilisateurs :
            </p>
            <div class="features-grid" style="margin-top: 25px;">
                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #1E88E5, #42A5F5);">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Étudiants</h3>
                    <p>Consultez le catalogue, empruntez des livres et proposez de nouveaux ouvrages</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #43A047, #66BB6A);">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Bibliothécaires</h3>
                    <p>Gérez facilement les livres, les emprunts et les étudiants</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon" style="background: linear-gradient(135deg, #8E24AA, #AB47BC);">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3>Administrateurs</h3>
                    <p>Supervisez le système et configurez les paramètres</p>
                </div>
            </div>
        </div>

        <div class="content-section">
            <div class="section-title">
                <i class="fas fa-code"></i>
                Technologies Utilisées
            </div>
            <p>
                ISIMG QRBooks est développé avec les technologies les plus modernes :
            </p>
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">Laravel 11</div>
                    <div class="stat-label">Framework Backend</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">Flutter</div>
                    <div class="stat-label">Application Mobile</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">MySQL</div>
                    <div class="stat-label">Base de Données</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">QR Code SVG</div>
                    <div class="stat-label">Technologie QR</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection