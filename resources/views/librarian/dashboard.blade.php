@extends('layouts.app')

@section('title', 'Dashboard Bibliothécaire')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .dashboard {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    /* Header moderne */
    .dashboard-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-section h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 5px;
    }

    .welcome-section p {
        color: #666;
        font-size: 14px;
    }

    .quick-actions {
        display: flex;
        gap: 15px;
    }

    .quick-btn {
        padding: 12px 24px;
        border-radius: 12px;
        border: none;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .quick-btn-primary {
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
    }

    .quick-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(30, 136, 229, 0.4);
    }

    .quick-btn-secondary {
        background: white;
        color: #1E88E5;
        border: 2px solid #1E88E5;
    }

    .quick-btn-secondary:hover {
        background: #f0f8ff;
    }

    /* Cartes de statistiques modernes */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--card-color-1), var(--card-color-2));
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .stat-card.blue {
        --card-color-1: #1E88E5;
        --card-color-2: #42A5F5;
    }

    .stat-card.green {
        --card-color-1: #43A047;
        --card-color-2: #66BB6A;
    }

    .stat-card.red {
        --card-color-1: #E53935;
        --card-color-2: #EF5350;
    }

    .stat-card.orange {
        --card-color-1: #FB8C00;
        --card-color-2: #FFA726;
    }

    .stat-card.purple {
        --card-color-1: #8E24AA;
        --card-color-2: #AB47BC;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
        color: white;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-value {
        font-size: 36px;
        font-weight: 900;
        color: var(--dark-text);
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Sections d'onglets */
    .tabs {
        background: white;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .tabs-header {
        display: flex;
        gap: 15px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }

    .tab-btn {
        padding: 12px 30px;
        border: none;
        background: transparent;
        font-weight: 700;
        font-size: 15px;
        color: #666;
        cursor: pointer;
        border-radius: 10px;
        transition: all 0.3s ease;
        position: relative;
    }

    .tab-btn.active {
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 5px 15px rgba(30, 136, 229, 0.3);
    }

    .tab-btn:hover:not(.active) {
        background: #f0f8ff;
        color: #1E88E5;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Section Recent Activity */
    .recent-activity {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--dark-text);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #1E88E5;
    }

    .activity-item {
        padding: 20px;
        border-radius: 12px;
        background: #f8f9fa;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: #e3f2fd;
        transform: translateX(5px);
    }

    .activity-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .activity-details h4 {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark-text);
        margin-bottom: 3px;
    }

    .activity-details p {
        font-size: 13px;
        color: #666;
    }

    .activity-date {
        font-size: 12px;
        color: #999;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 20px;
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .quick-actions {
            flex-direction: column;
            width: 100%;
        }

        .quick-btn {
            justify-content: center;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .tabs-header {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard">
    <div class="container">
        
        <!-- Header -->
        <div class="dashboard-header">
            <div class="welcome-section">
                <h1>👋 Bonjour, {{ Auth::user()->name }} !</h1>
                <p>Bienvenue sur votre espace bibliothécaire</p>
            </div>
<div class="quick-actions">
    <a href="{{ route('librarian.scan') }}" class="quick-btn quick-btn-primary">
        <i class="fas fa-qrcode"></i>
        Scanner QR Code
    </a>
    <a href="{{ route('librarian.books.create') }}" class="quick-btn quick-btn-secondary">
        <i class="fas fa-plus"></i>
        Ajouter Livre
    </a>
    <a href="{{ route('librarian.suggestions') }}" class="quick-btn" style="background: linear-gradient(135deg, #8E24AA, #AB47BC); color: white; box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);">
        <i class="fas fa-lightbulb"></i>
        Propositions
    </a>
</div>
        </div>

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-books"></i>
                </div>
                <div class="stat-value">{{ $stats['total_books'] }}</div>
                <div class="stat-label">Total Livres</div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value">{{ $stats['available_books'] }}</div>
                <div class="stat-label">Disponibles</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-hand-holding-book"></i>
                </div>
                <div class="stat-value">{{ $stats['active_borrows'] }}</div>
                <div class="stat-label">Emprunts Actifs</div>
            </div>

            <div class="stat-card red">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value">{{ $stats['overdue_borrows'] }}</div>
                <div class="stat-label">En Retard</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-value">{{ $stats['total_students'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
        </div>

        <!-- Onglets de navigation -->
        <div class="tabs">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="activity">
                    <i class="fas fa-history"></i> Activité Récente
                </button>
                <button class="tab-btn" data-tab="books">
                    <i class="fas fa-books"></i> Livres
                </button>
                <button class="tab-btn" data-tab="borrows">
                    <i class="fas fa-hand-holding"></i> Emprunts
                </button>
                <button class="tab-btn" data-tab="students">
                    <i class="fas fa-users"></i> Étudiants
                </button>
            </div>

            <!-- Tab: Activity -->
            <div class="tab-content active" id="activity">
                <div class="section-title">
                    <i class="fas fa-clock"></i>
                    Derniers Emprunts
                </div>

                @if($recent_borrows->count() > 0)
                    @foreach($recent_borrows as $borrow)
                        <div class="activity-item">
                            <div class="activity-info">
                                <div class="activity-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="activity-details">
                                    <h4>{{ $borrow->book->title }}</h4>
                                    <p>Emprunté par {{ $borrow->user->name }}</p>
                                </div>
                            </div>
                            <div class="activity-date">
                                {{ $borrow->borrowed_at->format('d/m/Y') }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>Aucune activité récente</h3>
                        <p>Les emprunts apparaîtront ici</p>
                    </div>
                @endif
            </div>

            <!-- Tab: Books -->
            <div class="tab-content" id="books">
                <div class="section-title">
                    <i class="fas fa-books"></i>
                    Gestion des Livres
                </div>
                <div style="text-align: center; padding: 40px;">
                    <a href="{{ route('librarian.books') }}" class="quick-btn quick-btn-primary" style="display: inline-flex;">
                        <i class="fas fa-arrow-right"></i>
                        Voir Tous les Livres
                    </a>
                </div>
            </div>

            <!-- Tab: Borrows -->
            <div class="tab-content" id="borrows">
                <div class="section-title">
                    <i class="fas fa-hand-holding"></i>
                    Gestion des Emprunts
                </div>
                <div style="text-align: center; padding: 40px;">
                    <a href="{{ route('librarian.borrows') }}" class="quick-btn quick-btn-primary" style="display: inline-flex;">
                        <i class="fas fa-arrow-right"></i>
                        Voir Tous les Emprunts
                    </a>
                </div>
            </div>

            <!-- Tab: Students -->
            <div class="tab-content" id="students">
                <div class="section-title">
                    <i class="fas fa-users"></i>
                    Gestion des Étudiants
                </div>
                <div style="text-align: center; padding: 40px;">
                    <a href="{{ route('librarian.students') }}" class="quick-btn quick-btn-primary" style="display: inline-flex;">
                        <i class="fas fa-arrow-right"></i>
                        Voir Tous les Étudiants
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Système d'onglets
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Retirer active de tous les boutons et contenus
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Ajouter active au bouton cliqué et son contenu
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
</script>
@endsection