@extends('layouts.app')

@section('title', 'Livres en Retard')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
    }

    .overdue-page {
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
        color: var(--primary-red);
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
        background: linear-gradient(135deg, var(--primary-red), #EF5350);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(229, 57, 53, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, var(--primary-red), #EF5350);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .page-header p {
        color: var(--gray-text);
        font-size: 15px;
    }

    .overdue-list {
        display: grid;
        gap: 20px;
    }

    .overdue-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border-left: 5px solid var(--primary-red);
        transition: all 0.3s ease;
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .overdue-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: var(--light-gray);
        border-radius: 10px;
        border: 1px solid var(--border-color);
    }

    .detail-item:hover {
        background: rgba(229, 57, 53, 0.1);
    }

    .warning-box {
        background: rgba(229, 57, 53, 0.1);
        border-left: 4px solid var(--primary-red);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .warning-box h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 800;
        color: var(--primary-red);
        margin-bottom: 10px;
    }

    .warning-box p {
        color: var(--dark-text);
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .overdue-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px var(--shadow-color);
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: var(--light-gray);
        border-radius: 10px;
        border: 1px solid var(--border-color);
    }

    .warning-box {
        background: rgba(229, 57, 53, 0.1);
        border-left: 4px solid var(--primary-red);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        border: 1px solid rgba(229, 57, 53, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 80px;
        color: var(--primary-green);
        margin-bottom: 25px;
    }

    .book-image {
        width: 100px;
        height: 140px;
        border-radius: 12px;
        object-fit: cover;
        flex-shrink: 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .book-placeholder {
        width: 100px;
        height: 140px;
        border-radius: 12px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        flex-shrink: 0;
    }

    .overdue-info {
        flex: 1;
    }

    .book-title {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .book-author {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .book-author i {
        color: #E53935;
    }

    .overdue-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: var(--light-gray);
        border-radius: 10px;
        border: 1px solid var(--border-color);
        transition: background 0.2s;
    }

    .detail-item:hover {
        background: rgba(229, 57, 53, 0.1);
    }

    .detail-icon {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, var(--primary-red), #EF5350);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
    }

    .detail-text {
        flex: 1;
    }

    .detail-label {
        font-size: 11px;
        color: var(--gray-text);
        font-weight: 600;
        text-transform: uppercase;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary-red);
    }

    .book-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--dark-text);
        margin-bottom: 8px;
    }

    .book-author {
        font-size: 14px;
        color: var(--gray-text);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .book-author i {
        color: var(--primary-red);
    }

    .warning-box h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 800;
        color: var(--primary-red);
        margin-bottom: 10px;
    }

    .warning-box p {
        color: var(--dark-text);
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 80px;
        color: #66BB6A;
        margin-bottom: 25px;
    }

    .empty-state h3 {
        font-size: 24px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        font-size: 15px;
    }

    @media (max-width: 768px) {
        .overdue-card {
            flex-direction: column;
            text-align: center;
        }
        .overdue-details {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="overdue-page">
    <div class="container">
        
        <a href="{{ route('student.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1>Livres en Retard</h1>
            <p>{{ $overdueBooks->count() }} livre(s) à retourner d'urgence</p>
        </div>

        @if($overdueBooks->count() > 0)
            <div class="warning-box">
                <h3>
                    <i class="fas fa-info-circle"></i>
                    Attention !
                </h3>
                <p>
                    Vous avez <strong>{{ $overdueBooks->count() }} livre(s) en retard</strong>. 
                    Veuillez les retourner au plus vite à la bibliothèque pour éviter toute pénalité. 
                    Pour toute question, contactez un bibliothécaire.
                </p>
            </div>

            <div class="overdue-list">
                @foreach($overdueBooks as $borrow)
                    <div class="overdue-card">
                        @if($borrow->book->image)
                            <img src="{{ asset($borrow->book->image) }}" alt="{{ $borrow->book->title }}" class="book-image">
                        @else
                            <div class="book-placeholder">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif

                        <div class="overdue-info">
                            <h3 class="book-title">{{ $borrow->book->title }}</h3>
                            <div class="book-author">
                                <i class="fas fa-user"></i>
                                {{ $borrow->book->author }}
                            </div>

                            <div class="overdue-details">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="detail-text">
                                        <div class="detail-label">Emprunté le</div>
                                        <div class="detail-value">{{ $borrow->borrowed_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="detail-text">
                                        <div class="detail-label">Date limite</div>
                                        <div class="detail-value">{{ $borrow->due_date->format('d/m/Y') }}</div>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="detail-text">
                                        <div class="detail-label">Retard</div>
                                        <div class="detail-value">
                                            {{ abs(Carbon\Carbon::now()->diffInDays($borrow->due_date, false)) }} jour(s)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--primary-green); margin-bottom: 20px;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <h3>Aucun livre en retard !</h3>
                <p style="color: var(--gray-text);">Bravo ! Vous êtes à jour avec tous vos emprunts.</p>
            </div>
        @endif

    </div>
</div>
@endsection