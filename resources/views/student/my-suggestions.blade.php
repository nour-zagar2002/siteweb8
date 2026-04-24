@extends('layouts.app')

@section('title', 'Mes Propositions')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .suggestions-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: white;
        color: #666;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 30px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .back-btn:hover {
        transform: translateX(-5px);
        color: #8E24AA;
    }

    .page-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .page-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(142, 36, 170, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .suggestions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .suggestion-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
    }

    .suggestion-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .status-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-pending {
        background: #FFF3E0;
        color: #F57C00;
    }

    .status-approved {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-rejected {
        background: #FFEBEE;
        color: #E53935;
    }

    .book-info h3 {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 10px;
        padding-right: 100px;
    }

    .book-details {
        margin-bottom: 15px;
    }

    .detail-item {
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .detail-label {
        font-weight: 700;
        color: #666;
        min-width: 80px;
    }

    .detail-value {
        color: #1a1a1a;
    }

    .reason-box {
        background: #F3E5F5;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .reason-box h4 {
        font-size: 13px;
        font-weight: 700;
        color: #8E24AA;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .reason-box p {
        font-size: 14px;
        color: #666;
        line-height: 1.5;
        margin: 0;
    }

    .admin-note {
        background: #E3F2FD;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .admin-note h4 {
        font-size: 13px;
        font-weight: 700;
        color: #1E88E5;
        margin-bottom: 8px;
    }

    .admin-note p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .date-info {
        font-size: 12px;
        color: #999;
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 25px;
    }

    .empty-state h3 {
        font-size: 24px;
        font-weight: 800;
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
        margin-bottom: 25px;
    }

    .btn-suggest {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
    }

    .btn-suggest:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    @media (max-width: 768px) {
        .suggestions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="suggestions-page">
    <div class="container">
        
        <a href="{{ route('student.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <h1>Mes Propositions</h1>
            <p style="color: #666; font-size: 15px;">Suivez l'état de vos suggestions de livres</p>
        </div>

        @if($suggestions->count() > 0)
            <div class="suggestions-grid">
                @foreach($suggestions as $suggestion)
                    <div class="suggestion-card">
                        <span class="status-badge status-{{ $suggestion->status }}">
                            @if($suggestion->status === 'pending')
                                En attente
                            @elseif($suggestion->status === 'approved')
                                Approuvée ✓
                            @else
                                Rejetée
                            @endif
                        </span>

                        <div class="book-info">
                            <h3>{{ $suggestion->title }}</h3>
                            <div class="book-details">
                                <div class="detail-item">
                                    <span class="detail-label">Auteur:</span>
                                    <span class="detail-value">{{ $suggestion->author }}</span>
                                </div>
                                @if($suggestion->category)
                                    <div class="detail-item">
                                        <span class="detail-label">Catégorie:</span>
                                        <span class="detail-value">{{ $suggestion->category }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($suggestion->reason)
                                <div class="reason-box">
                                    <h4>Votre justification</h4>
                                    <p>{{ $suggestion->reason }}</p>
                                </div>
                            @endif

                            @if($suggestion->admin_note)
                                <div class="admin-note">
                                    <h4>
                                        @if($suggestion->status === 'approved')
                                            <i class="fas fa-check-circle"></i> Réponse du bibliothécaire
                                        @else
                                            <i class="fas fa-times-circle"></i> Raison du rejet
                                        @endif
                                    </h4>
                                    <p>{{ $suggestion->admin_note }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="date-info">
                            Proposé le {{ $suggestion->created_at->format('d/m/Y à H:i') }}
                            @if($suggestion->processed_at)
                                • Traité le {{ $suggestion->processed_at->format('d/m/Y') }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-lightbulb"></i>
                <h3>Aucune proposition</h3>
                <p>Vous n'avez pas encore proposé de livre</p>
                <a href="{{ route('student.suggest-book') }}" class="btn-suggest">
                    <i class="fas fa-plus"></i>
                    Proposer un Livre
                </a>
            </div>
        @endif

    </div>
</div>
@endsection