@extends('layouts.app')

@section('title', 'Mon Dashboard')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
    }

    .dashboard {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .dashboard-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
    }

    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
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

    .header-actions {
        display: flex;
        gap: 10px;
    }

    .btn-icon {
        width: 45px;
        height: 45px;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
    }

    .btn-icon:hover {
        border-color: #1E88E5;
        color: #1E88E5;
        transform: translateY(-2px);
    }

    .btn-icon .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #E53935;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
    }

    .btn-settings {
        padding: 12px 20px;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        text-decoration: none;
        color: #666;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        position: relative; /* Ajout pour positionner le badge */
    }

    .btn-settings:hover {
        border-color: #43A047;
        color: #43A047;
        transform: translateY(-2px);
    }

    .quick-actions {
        display: flex;
        gap: 15px;
    }

    .quick-btn {
        flex: 1;
        padding: 12px 24px;
        border-radius: 12px;
        border: none;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        position: relative;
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
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
    }

    .quick-btn-secondary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    .quick-btn-suggestions {
        background: linear-gradient(135deg, #FB8C00, #FFA726);
        color: white;
        box-shadow: 0 8px 20px rgba(251, 140, 0, 0.3);
    }

    .quick-btn-suggestions:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(251, 140, 0, 0.4);
    }

    .quick-btn .badge {
        position: absolute;
        top: -7px;
        right: -7px;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #E53935;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(229, 57, 53, 0.35);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, var(--color-1), var(--color-2));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .stat-card.blue { --color-1: #1E88E5; --color-2: #42A5F5; }
    .stat-card.orange { --color-1: #FB8C00; --color-2: #FFA726; }
    .stat-card.red { --color-1: #E53935; --color-2: #EF5350; }
    .stat-card.purple { --color-1: #8E24AA; --color-2: #AB47BC; }

    .stat-value {
        font-size: 32px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 13px;
        color: #666;
        font-weight: 600;
    }

    .section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #1E88E5;
    }

    .borrow-card {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        border-left: 5px solid var(--status-color);
    }

    .borrow-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .borrow-card.normal { --status-color: #43A047; }
    .borrow-card.warning { --status-color: #FB8C00; }
    .borrow-card.danger { --status-color: #E53935; }

    .book-info h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .book-info p {
        font-size: 14px;
        color: #666;
        margin-bottom: 8px;
    }

    .date-info {
        display: flex;
        gap: 20px;
        font-size: 13px;
    }

    .date-item {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #666;
    }

    .days-left {
        text-align: center;
        padding: 15px;
        background: white;
        border-radius: 12px;
        min-width: 100px;
    }

    .days-number {
        font-size: 28px;
        font-weight: 900;
        margin-bottom: 3px;
    }

    .days-number.normal { color: #43A047; }
    .days-number.warning { color: #FB8C00; }
    .days-number.danger { color: #E53935; }

    .days-label {
        font-size: 11px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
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
        color: #666;
        margin-bottom: 10px;
        font-size: 20px;
        font-weight: 700;
    }

    .empty-state p {
        color: #999;
        margin-bottom: 20px;
    }

    .section-footer {
        margin-top: 20px;
        text-align: center;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .section-footer p {
        color: #666;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .section-footer a {
        color: #1E88E5;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .section-footer a:hover {
        color: #1565C0;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .header-top {
            flex-direction: column;
            gap: 15px;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .borrow-card {
            flex-direction: column;
            gap: 15px;
        }
        .quick-actions {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard">
    <div class="container">
        
        <div class="dashboard-header">
            <div class="header-top">
                <div class="welcome-section">
                    <h1>👋 Bonjour, {{ Auth::user()->name }} !</h1>
                    <p>Bienvenue sur votre espace personnel</p>
                </div>
            </div>

            <div class="quick-actions">
                <a href="{{ route('student.scan') }}" class="quick-btn quick-btn-primary">
                    <i class="fas fa-qrcode"></i>
                    Scanner un Livre
                </a>
                <a href="{{ route('student.catalog') }}" class="quick-btn" style="background: linear-gradient(135deg, #43A047, #66BB6A); color: white; box-shadow: 0 8px 20px rgba(67, 160, 71, 0.3);">
                    <i class="fas fa-book"></i>
                    Catalogue
                </a>
                <a href="{{ route('student.suggest-book') }}" class="quick-btn quick-btn-secondary">
                    <i class="fas fa-lightbulb"></i>
                    Proposer un Livre
                </a>
                <a href="{{ route('student.my-suggestions') }}" class="quick-btn quick-btn-suggestions">
                    <i class="fas fa-list-check"></i>
                    Mes propositions
                    @if($stats['pending_suggestions'] > 0)
                        <span class="badge">{{ $stats['pending_suggestions'] }}</span>
                    @endif
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <div class="stat-value">{{ $stats['active_borrows'] }}</div>
                <div class="stat-label">Emprunts Actifs</div>
            </div>

            <a href="{{ route('student.history') }}" class="stat-card orange">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value">{{ $stats['total_borrows'] }}</div>
                <div class="stat-label">Total Emprunts</div>
            </a>


            
            <a href="{{ route('student.overdue') }}" class="stat-card red">
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-value">{{ $stats['overdue_borrows'] }}</div>
                <div class="stat-label">En Retard</div>
            </a>

            <a href="{{ route('student.my-suggestions') }}" class="stat-card purple">
                <div class="stat-icon"><i class="fas fa-lightbulb"></i></div>
                <div class="stat-value">{{ $stats['pending_suggestions'] }}</div>
                <div class="stat-label">Propositions En Cours</div>
            </a>
        </div>

        <div class="section">
            <div class="section-title">
                <i class="fas fa-books"></i>
                Mes Emprunts en Cours
            </div>

            @if($borrows->count() > 0)
                @foreach($borrows as $borrow)
                    @php
                        $daysLeft = now()->diffInDays($borrow->due_date, false);
                        $isOverdue = $daysLeft < 0;
                        $statusClass = $isOverdue ? 'danger' : ($daysLeft <= 2 ? 'warning' : 'normal');
                    @endphp

                    <div class="borrow-card {{ $statusClass }}">
                        <div class="book-info">
                            <h3>{{ $borrow->book->title }}</h3>
                            <p>{{ $borrow->book->author }}</p>
                            <div class="date-info">
                                <div class="date-item">
                                    <i class="fas fa-calendar"></i>
                                    Emprunté le {{ $borrow->borrowed_at->format('d/m/Y') }}
                                </div>
                                <div class="date-item">
                                    <i class="fas fa-calendar-check"></i>
                                    À rendre le {{ $borrow->due_date->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="days-left">
                            <div class="days-number {{ $statusClass }}">
                                @if($isOverdue)
                                    {{ abs($daysLeft) }}
                                @else
                                    {{ $daysLeft }}
                                @endif
                            </div>
                            <div class="days-label">
                                @if($isOverdue)
                                    Jour(s) de retard
                                @else
                                    Jour(s) restant(s)
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="section-footer">
                    <p style="color: #666; font-size: 14px; margin-bottom: 10px;">
                        💡 Veuillez retourner vos livres à temps pour éviter les pénalités
                    </p>
                    <a href="{{ route('student.history') }}">
                        Voir tout l'historique →
                    </a>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <h3>Aucun emprunt en cours</h3>
                    <p>Scannez un livre pour emprunter</p>
                    <a href="{{ route('student.scan') }}" class="quick-btn quick-btn-primary" style="display: inline-flex; margin-top: 20px;">
                        <i class="fas fa-qrcode"></i>
                        Scanner un Livre
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
