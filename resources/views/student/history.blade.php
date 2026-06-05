@extends('layouts.app')

@section('title', 'Historique des Emprunts')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
    }

    .history-page {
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
        color: var(--primary-orange);
    }

    [data-theme="dark"] .back-btn:hover {
        color: var(--primary-orange);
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
        background: linear-gradient(135deg, #FB8C00, #FFA726);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(251, 140, 0, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #FB8C00, #FFA726);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .history-table {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #f8f9fa;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 700;
        font-size: 13px;
        color: var(--gray-text);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-color);
    }

    td {
        padding: 20px 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--dark-text);
    }

    tr:hover {
        background: var(--light-gray);
    }

    .book-title {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 3px;
    }

    .book-author {
        font-size: 12px;
        color: #666;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-active {
        background: #E3F2FD;
        color: #1E88E5;
    }

    .status-returned {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-overdue {
        background: #FFEBEE;
        color: #E53935;
    }

    .date-info {
        font-size: 13px;
        color: #666;
    }

    .days-info {
        font-weight: 700;
        margin-top: 5px;
        font-size: 12px;
    }

    .days-info.normal {
        color: #43A047;
    }

    .days-info.warning {
        color: #FB8C00;
    }

    .days-info.danger {
        color: #E53935;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .empty-state i, .empty-state svg {
        font-size: 80px;
        color: var(--primary-blue);
        margin-bottom: 25px;
    }

    .empty-state h3 {
        font-size: 24px;
        font-weight: 800;
        color: var(--dark-text);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--gray-text);
        margin-bottom: 25px;
    }

    .btn-suggest {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        background: linear-gradient(135deg, var(--primary-blue), #42A5F5);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
    }

    .btn-suggest:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(30, 136, 229, 0.4);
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

    @media (max-width: 768px) {
        .history-table {
            overflow-x: scroll;
        }
    }
</style>
    @endsection

    @section('content')
    <div class="history-page">
        <div class="container">
            
            <a href="{{ route('student.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour au Dashboard
            </a>

            <div class="page-header">
                <div class="page-icon">
                    <i class="fas fa-history"></i>
                </div>
                <h1>Historique des Emprunts</h1>
                <p style="color: var(--gray-text); font-size: 15px;">Tous vos emprunts passés et actuels</p>
            </div>

            <div class="history-table" id="history-table">
                @if($borrows->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Livre</th>
                            <th>Date Emprunt</th>
                            <th>Date Retour Prévue</th>
                            <th>Date Retour Réelle</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrows as $borrow)
                            @php
                                $isOverdue = $borrow->status === 'active' && now()->isAfter($borrow->due_date);
                                $daysLeft = now()->diffInDays($borrow->due_date, false);
                            @endphp
                            <tr>
                                <td>
                                    <div class="book-title">{{ $borrow->book->title }}</div>
                                    <div class="book-author">{{ $borrow->book->author }}</div>
                                </td>
                                <td>
                                    <div class="date-info">
                                        {{ $borrow->borrowed_at->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="date-info">
                                        {{ $borrow->due_date->format('d/m/Y') }}
                                    </div>
                                    @if($borrow->status === 'active')
                                        <div class="days-info {{ $isOverdue ? 'danger' : ($daysLeft <= 2 ? 'warning' : 'normal') }}">
                                            @if($isOverdue)
                                                Retard de {{ abs($daysLeft) }} jour(s)
                                            @else
                                                {{ $daysLeft }} jour(s) restant(s)
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($borrow->returned_at)
                                        <div class="date-info">
                                            {{ $borrow->returned_at->format('d/m/Y') }}
                                        </div>
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $isOverdue ? 'overdue' : $borrow->status }}">
                                        @if($isOverdue)
                                            En Retard
                                        @elseif($borrow->status === 'active')
                                            Actif
                                        @else
                                            Retourné
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="margin-top: 30px;">
                    {{ $borrows->links() }}
                </div>
            @else
                <div class="empty-state">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--primary-blue); margin-bottom: 20px;">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        <path d="M8 7h8"></path>
                        <path d="M8 11h6"></path>
                    </svg>
                    <h3>Aucun emprunt</h3>
                    <p style="color: var(--gray-text);">Vous n'avez pas encore emprunté de livre</p>
                    <a href="{{ route('student.catalog') }}" class="btn-suggest" style="margin-top: 20px; display: inline-flex;">
                        <i class="fas fa-search"></i>
                        Découvrir le Catalogue
                    </a>
                </div>
            @endif

        </div>
    </div>

    {{-- Skeleton Loading --}}
    <div class="history-table" id="skeleton-history" style="display: none;">
        @for($i = 0; $i < 5; $i++)
            <div style="padding: 20px 15px; border-bottom: 1px solid var(--border-color);">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div class="skeleton" style="width: 100px; height: 140px; border-radius: 12px; flex-shrink: 0;"></div>
                    <div style="flex: 1;">
                        <div class="skeleton skeleton-title" style="width: 60%; margin-bottom: 15px;"></div>
                        <div class="skeleton skeleton-text" style="width: 40%;"></div>
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px;">
                            <div class="skeleton skeleton-text"></div>
                            <div class="skeleton skeleton-text"></div>
                            <div class="skeleton" style="height: 24px; width: 80px; border-radius: 20px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    // You can add JS here if needed
});
</script>