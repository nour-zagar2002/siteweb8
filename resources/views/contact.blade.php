@extends('layouts.app')

@section('title', 'Contact')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .contact-page {
        padding: 60px 0;
        min-height: calc(100vh - 200px);
    }

    .page-header {
        background: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .page-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 50px;
        box-shadow: 0 10px 30px rgba(100, 181, 246, 0.3);
    }

    .page-header h1 {
        font-size: 36px;
        font-weight: 900;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }

    .page-header p {
        color: #666;
        font-size: 16px;
        line-height: 1.8;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .contact-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-align: center;
    }

    .contact-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    }

    .contact-card-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
    }

    .contact-card h3 {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .contact-card p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .contact-link {
        display: inline-block;
        padding: 12px 30px;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .contact-link:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(100, 181, 246, 0.4);
        color: white;
    }

    .info-section {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .info-section h2 {
        font-size: 28px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .info-section h2 i {
        color: #64B5F6;
    }

    .info-list {
        display: grid;
        gap: 20px;
    }

    .info-item {
        display: flex;
        align-items: start;
        gap: 20px;
        padding: 20px;
        background: #F5F9FF;
        border-radius: 12px;
        border-left: 4px solid #64B5F6;
    }

    .info-item-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        flex-shrink: 0;
    }

    .info-item-content h4 {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .info-item-content p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
        margin: 0;
    }
</style>
@endsection

@section('content')
<div class="contact-page">
    <div class="container">
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h1>Contactez-nous</h1>
            <p>
                Vous avez des questions ou besoin d'assistance ? Notre équipe est là pour vous aider !<br>
                N'hésitez pas à nous contacter par l'un des moyens suivants.
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>Téléphone</h3>
                <p>Appelez-nous du lundi au vendredi de 8h à 17h</p>
                <a href="tel:+21675392000" class="contact-link">
                    <i class="fas fa-phone-alt"></i> +216 75 392 000
                </a>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email</h3>
                <p>Envoyez-nous un email, nous répondons sous 24h</p>
                <a href="mailto:bibliotheque@isimg.tn" class="contact-link">
                    <i class="fas fa-paper-plane"></i> bibliotheque@isimg.tn
                </a>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Adresse</h3>
                <p>Venez nous rendre visite à la bibliothèque</p>
                <a href="https://goo.gl/maps/isimg" target="_blank" class="contact-link">
                    <i class="fas fa-map-marked-alt"></i> Voir sur Google Maps
                </a>
            </div>
        </div>

        <div class="info-section">
            <h2>
                <i class="fas fa-info-circle"></i>
                Informations Pratiques
            </h2>
            
            <div class="info-list">
                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-item-content">
                        <h4>Horaires d'ouverture</h4>
                        <p>
                            <strong>Lundi - Vendredi :</strong> 8h00 - 17h00<br>
                            <strong>Samedi :</strong> Fermé<br>
                            <strong>Dimanche :</strong> Fermé
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="info-item-content">
                        <h4>Adresse complète</h4>
                        <p>
                            Institut Supérieur d'Informatique et de Multimédia de Gabès<br>
                            Rue Omar Ibn El Khattab, 6029 Gabès, Tunisie
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="info-item-content">
                        <h4>Questions fréquentes</h4>
                        <p>
                            Consultez notre page d'aide pour trouver des réponses aux questions les plus fréquentes sur l'utilisation de QRBooks.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection