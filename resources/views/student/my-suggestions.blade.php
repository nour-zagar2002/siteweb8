@extends('layouts.app')

@section('title', 'Mes Propositions')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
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
        color: var(--primary-purple, #8E24AA);
    }

    .page-header {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px var(--shadow-color);
        text-align: center;
        border: 1px solid var(--border-color);
    }

    .page-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, var(--primary-purple, #8E24AA), #AB47BC);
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
        background: linear-gradient(135deg, var(--primary-purple, #8E24AA), #AB47BC);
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
        border: 1px solid var(--border-color);
    }

    .status-pending {
        background: rgba(255, 159, 28, 0.15);
        color: #FF9800;
        border-color: rgba(255, 159, 28, 0.3);
    }

    .status-approved {
        background: rgba(76, 175, 80, 0.15);
        color: #43A047;
        border-color: rgba(76, 175, 80, 0.3);
    }

    .status-rejected {
        background: rgba(229, 57, 53, 0.15);
        color: #E53935;
        border-color: rgba(229, 57, 53, 0.3);
    }

    .book-info h3 {
        font-size: 20px;
        font-weight: 800;
        color: var(--dark-text);
        margin-bottom: 10px;
        padding-right: 100px;
    }

    .detail-label {
        font-weight: 700;
        color: var(--gray-text);
        min-width: 80px;
    }

    .detail-value {
        color: var(--dark-text);
    }

    .reason-box {
        background: rgba(142, 36, 170, 0.1);
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        border-left: 3px solid var(--primary-purple);
    }

    .reason-box h4 {
        font-size: 13px;
        font-weight: 700;
        color: var(--primary-purple);
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .reason-box p {
        font-size: 14px;
        color: var(--gray-text);
        line-height: 1.5;
        margin: 0;
    }

    .admin-note {
        background: rgba(30, 136, 229, 0.1);
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        border-left: 3px solid var(--primary-blue);
    }

    .admin-note h4 {
        font-size: 13px;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 8px;
    }

    .admin-note p {
        font-size: 14px;
        color: var(--gray-text);
        margin: 0;
    }

    .date-info {
        font-size: 12px;
        color: var(--gray-text);
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid var(--border-color);
    }

    .btn-suggest {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        background: linear-gradient(135deg, var(--primary-purple), #AB47BC);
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
            <p style="color: var(--gray-text); font-size: 15px;">Suivez l'état de vos suggestions de livres</p>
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
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--primary-purple); margin-bottom: 20px;">
                    <path d="M9 18h6"></path>
                    <path d="M10 22h4"></path>
                    <path d="M15.09 14.71c-1.52-1.52-3.99-1.52-5.51 0L6.5 19l2-2 3.09 3.09 7.59-7.59"></path>
                </svg>
                <h3>Aucune proposition</h3>
                <p style="color: var(--gray-text);">Vous n'avez pas encore proposé de livre</p>
                <a href="{{ route('student.suggest-book') }}" class="btn-suggest" style="margin-top: 20px; display: inline-flex;">
                    <i class="fas fa-plus"></i>
                    Proposer un Livre
                </a>
            </div>
        @endif

    </div>
</div>
@endsection