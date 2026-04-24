@extends('layouts.app')

@section('title', 'Aide')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .aide-page {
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
        background: linear-gradient(135deg, #9CCC65, #7CB342);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 50px;
        box-shadow: 0 10px 30px rgba(156, 204, 101, 0.3);
    }

    .page-header h1 {
        font-size: 36px;
        font-weight: 900;
        background: linear-gradient(135deg, #9CCC65, #7CB342);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 15px;
    }

    .page-header p {
        color: #666;
        font-size: 16px;
        line-height: 1.8;
    }

    .faq-section {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
    }

    .faq-section h2 {
        font-size: 28px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .faq-section h2 i {
        color: #9CCC65;
    }

    .faq-item {
        margin-bottom: 25px;
        background: #F5F9FF;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        border-color: #9CCC65;
    }

    .faq-question {
        padding: 20px 25px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: white;
    }

    .faq-question h3 {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin: 0;
        flex: 1;
    }

    .faq-question i {
        color: #9CCC65;
        font-size: 20px;
        transition: transform 0.3s ease;
    }

    .faq-answer {
        padding: 0 25px 20px 25px;
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        display: none;
    }

    .faq-item.active .faq-answer {
        display: block;
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .guide-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    .guide-card {
        background: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .guide-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    }

    .guide-card-icon {
        width: 70px;
        height: 70px;
        margin-bottom: 20px;
        background: linear-gradient(135deg, #9CCC65, #7CB342);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
    }

    .guide-card h3 {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 15px;
    }

    .guide-card p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
    }
</style>
@endsection

@section('content')
<div class="aide-page">
    <div class="container">
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <h1>Centre d'Aide</h1>
            <p>
                Trouvez des réponses à vos questions sur l'utilisation de ISIMG QRBooks.<br>
                Si vous ne trouvez pas ce que vous cherchez, n'hésitez pas à nous contacter !
            </p>
        </div>

        <div class="faq-section">
            <h2>
                <i class="fas fa-comments"></i>
                Questions Fréquemment Posées
            </h2>

            <div class="faq-item active">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>Comment emprunter un livre ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Pour emprunter un livre, rendez-vous à la bibliothèque avec votre carte étudiante. 
                    Le bibliothécaire scannera le QR Code du livre et votre numéro étudiant. 
                    Le livre sera automatiquement enregistré dans votre compte avec une date de retour de 14 jours.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>Combien de livres puis-je emprunter en même temps ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Vous pouvez emprunter jusqu'à 3 livres simultanément. Pour emprunter un nouveau livre, 
                    vous devez d'abord retourner l'un de vos emprunts en cours si vous avez atteint la limite.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>Quelle est la durée d'emprunt ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    La durée standard d'emprunt est de 14 jours. Vous recevrez une notification 
                    2 jours avant la date limite de retour. En cas de retard, veuillez retourner 
                    le livre au plus vite pour éviter les pénalités.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>Comment proposer un nouveau livre ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Depuis votre dashboard, cliquez sur "Proposer un livre". Remplissez le formulaire 
                    avec les informations du livre (titre, auteur, ISBN, etc.) et une justification. 
                    Vous serez notifié lorsque votre proposition sera approuvée ou rejetée.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>Comment scanner un QR Code ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Depuis votre dashboard, cliquez sur "Scanner QR Code". Autorisez l'accès à votre caméra 
                    et pointez-la vers le QR Code collé sur le livre. Vous verrez instantanément si le livre 
                    est disponible ou emprunté.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <h3>J'ai oublié mon mot de passe, que faire ?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Allez dans "Paramètres" > "Changer le mot de passe". Vous devrez entrer votre mot de passe actuel, 
                    puis votre nouveau mot de passe. Si vous avez complètement oublié votre mot de passe, 
                    contactez un bibliothécaire qui pourra le réinitialiser.
                </div>
            </div>
        </div>

        <div class="guide-grid">
            <div class="guide-card">
                <div class="guide-card-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>Guide Étudiant</h3>
                <p>
                    Découvrez toutes les fonctionnalités disponibles pour les étudiants : 
                    emprunts, scan QR, propositions de livres, historique et notifications.
                </p>
            </div>

            <div class="guide-card">
                <div class="guide-card-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <h3>Utiliser les QR Codes</h3>
                <p>
                    Apprenez à scanner les QR Codes pour vérifier la disponibilité des livres 
                    en temps réel sans avoir à chercher dans le catalogue.
                </p>
            </div>

            <div class="guide-card">
                <div class="guide-card-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Notifications</h3>
                <p>
                    Restez informé avec nos notifications automatiques : rappels d'échéance, 
                    alertes de retard, et réponses à vos propositions de livres.
                </p>
            </div>
        </div>

    </div>
</div>

<script>
function toggleFaq(element) {
    const faqItem = element.parentElement;
    const allFaqItems = document.querySelectorAll('.faq-item');
    
    // Fermer tous les autres items
    allFaqItems.forEach(item => {
        if (item !== faqItem) {
            item.classList.remove('active');
        }
    });
    
    // Toggle l'item cliqué
    faqItem.classList.toggle('active');
}
</script>
@endsection