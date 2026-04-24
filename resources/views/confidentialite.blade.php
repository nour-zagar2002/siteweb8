@extends('layouts.app')

@section('title', 'Politique de Confidentialité')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .privacy-page {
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
        background: linear-gradient(135deg, #FF7043, #F4511E);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 50px;
        box-shadow: 0 10px 30px rgba(255, 112, 67, 0.3);
    }

    .page-header h1 {
        font-size: 36px;
        font-weight: 900;
        background: linear-gradient(135deg, #FF7043, #F4511E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }

    .page-header p {
        color: #666;
        font-size: 16px;
        line-height: 1.8;
    }

    .privacy-content {
        background: white;
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .privacy-section {
        margin-bottom: 40px;
    }

    .privacy-section:last-child {
        margin-bottom: 0;
    }

    .privacy-section h2 {
        font-size: 26px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .privacy-section h2 i {
        color: #FF7043;
    }

    .privacy-section p {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .privacy-section ul {
        margin: 15px 0;
        padding-left: 25px;
    }

    .privacy-section li {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 10px;
    }

    .highlight-box {
        background: #FFF3E0;
        border-left: 4px solid #FF7043;
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
    }

    .highlight-box p {
        color: #F4511E;
        font-weight: 600;
        margin: 0;
    }

    .update-date {
        text-align: center;
        color: #999;
        font-size: 14px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 2px solid #f0f0f0;
    }
</style>
@endsection

@section('content')
<div class="privacy-page">
    <div class="container">
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1>Politique de Confidentialité</h1>
            <p>
                Nous attachons une grande importance à la protection de vos données personnelles.<br>
                Cette politique explique comment nous collectons, utilisons et protégeons vos informations.
            </p>
        </div>

        <div class="privacy-content">
            
            <div class="privacy-section">
                <h2>
                    <i class="fas fa-info-circle"></i>
                    Introduction
                </h2>
                <p>
                    L'Institut Supérieur d'Informatique et de Multimédia de Gabès (ISIMG) s'engage à 
                    protéger la confidentialité et la sécurité des données personnelles de ses utilisateurs. 
                    Cette politique de confidentialité décrit nos pratiques concernant la collecte, l'utilisation, 
                    le stockage et la protection de vos informations personnelles dans le cadre de l'utilisation 
                    de la plateforme ISIMG QRBooks.
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-database"></i>
                    Données Collectées
                </h2>
                <p>Nous collectons les informations suivantes :</p>
                <ul>
                    <li><strong>Informations d'identification :</strong> nom complet, adresse email, numéro étudiant, programme d'études</li>
                    <li><strong>Données de connexion :</strong> adresse IP, date et heure de connexion, pages visitées</li>
                    <li><strong>Historique d'emprunts :</strong> livres empruntés, dates d'emprunt et de retour</li>
                    <li><strong>Propositions de livres :</strong> suggestions d'acquisition soumises par les utilisateurs</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-bullseye"></i>
                    Utilisation des Données
                </h2>
                <p>Vos données personnelles sont utilisées pour :</p>
                <ul>
                    <li>Gérer votre compte utilisateur et votre authentification</li>
                    <li>Enregistrer et suivre vos emprunts de livres</li>
                    <li>Vous envoyer des notifications concernant vos emprunts (rappels, retards)</li>
                    <li>Traiter vos propositions d'acquisition de nouveaux livres</li>
                    <li>Générer des statistiques anonymisées sur l'utilisation de la bibliothèque</li>
                    <li>Améliorer nos services et l'expérience utilisateur</li>
                </ul>
            </div>

            <div class="highlight-box">
                <p>
                    <i class="fas fa-lock"></i> 
                    Vos mots de passe sont cryptés et ne sont jamais stockés en clair dans notre base de données.
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-share-alt"></i>
                    Partage des Données
                </h2>
                <p>
                    Nous ne vendons, n'échangeons ni ne louons vos informations personnelles à des tiers. 
                    Vos données peuvent être partagées uniquement dans les cas suivants :
                </p>
                <ul>
                    <li><strong>Personnel autorisé :</strong> bibliothécaires et administrateurs de l'ISIMG pour la gestion de la bibliothèque</li>
                    <li><strong>Obligations légales :</strong> si la loi nous y oblige</li>
                    <li><strong>Protection :</strong> pour protéger nos droits, notre sécurité ou celle d'autrui</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-shield-alt"></i>
                    Sécurité des Données
                </h2>
                <p>
                    Nous mettons en œuvre des mesures de sécurité appropriées pour protéger vos données personnelles :
                </p>
                <ul>
                    <li>Cryptage des mots de passe avec des algorithmes sécurisés (bcrypt)</li>
                    <li>Connexion sécurisée HTTPS pour toutes les communications</li>
                    <li>Accès restreint aux données par authentification et autorisation</li>
                    <li>Sauvegardes régulières de la base de données</li>
                    <li>Surveillance et journalisation des accès au système</li>
                </ul>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-user-shield"></i>
                    Vos Droits
                </h2>
                <p>Conformément à la législation en vigueur, vous disposez des droits suivants :</p>
                <ul>
                    <li><strong>Droit d'accès :</strong> consulter les données personnelles que nous détenons sur vous</li>
                    <li><strong>Droit de rectification :</strong> corriger vos informations inexactes ou incomplètes</li>
                    <li><strong>Droit à l'effacement :</strong> demander la suppression de vos données (sous certaines conditions)</li>
                    <li><strong>Droit de limitation :</strong> limiter le traitement de vos données dans certains cas</li>
                    <li><strong>Droit d'opposition :</strong> vous opposer au traitement de vos données pour certaines finalités</li>
                </ul>
                <p>
                    Pour exercer ces droits, veuillez contacter le bibliothécaire ou l'administrateur de l'ISIMG 
                    à l'adresse : <strong>bibliotheque@isimg.tn</strong>
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-clock"></i>
                    Conservation des Données
                </h2>
                <p>
                    Vos données personnelles sont conservées pendant toute la durée de votre scolarité à l'ISIMG, 
                    puis pendant une période de 2 ans après votre départ pour des raisons d'archivage et de gestion. 
                    Vos historiques d'emprunts peuvent être conservés de manière anonymisée à des fins statistiques.
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-cookie-bite"></i>
                    Cookies
                </h2>
                <p>
                    Notre site utilise des cookies essentiels pour assurer le bon fonctionnement de la plateforme, 
                    notamment pour :
                </p>
                <ul>
                    <li>Maintenir votre session de connexion</li>
                    <li>Mémoriser vos préférences</li>
                    <li>Améliorer la sécurité</li>
                </ul>
                <p>
                    Nous n'utilisons pas de cookies de suivi publicitaire. Vous pouvez configurer votre navigateur 
                    pour refuser les cookies, mais certaines fonctionnalités du site pourraient ne pas fonctionner correctement.
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-edit"></i>
                    Modifications de cette Politique
                </h2>
                <p>
                    Nous nous réservons le droit de modifier cette politique de confidentialité à tout moment. 
                    Les modifications entreront en vigueur dès leur publication sur cette page. Nous vous encourageons 
                    à consulter régulièrement cette page pour rester informé de nos pratiques en matière de confidentialité.
                </p>
            </div>

            <div class="privacy-section">
                <h2>
                    <i class="fas fa-envelope"></i>
                    Nous Contacter
                </h2>
                <p>
                    Pour toute question concernant cette politique de confidentialité ou pour exercer vos droits, 
                    veuillez nous contacter :
                </p>
                <ul>
                    <li><strong>Email :</strong> bibliotheque@isimg.tn</li>
                    <li><strong>Téléphone :</strong> +216 75 392 000</li>
                    <li><strong>Adresse :</strong> ISIMG, Rue Omar Ibn El Khattab, 6029 Gabès, Tunisie</li>
                </ul>
            </div>

            <div class="update-date">
                <i class="fas fa-calendar-alt"></i> 
                Dernière mise à jour : {{ date('d/m/Y') }}
            </div>

        </div>

    </div>
</div>
@endsection