@extends('layouts.app')

@section('title', 'Gestion des Emprunts')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .borrows-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .page-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #FF7043, #FFA726);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0;
    }

    .page-title .icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FF7043, #FFA726);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .filter-tabs {
        display: flex;
        gap: 10px;
        background: white;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .tab-btn {
        padding: 12px 25px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tab-btn:hover {
        border-color: #FF7043;
        color: #FF7043;
    }

    .tab-btn.active {
        background: linear-gradient(135deg, #FF7043, #FFA726);
        color: white;
        border-color: #FF7043;
    }

    .borrows-table {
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
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e0e0e0;
    }

    td {
        padding: 20px 15px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        color: #1a1a1a;
    }

    tr:hover {
        background: #f8f9fa;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 16px;
    }

    .student-details h4 {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 3px;
    }

    .student-details p {
        font-size: 12px;
        color: #666;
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

    .days-left {
        font-weight: 700;
        margin-top: 5px;
        font-size: 12px;
    }

    .days-left.normal {
        color: #43A047;
    }

    .days-left.warning {
        color: #FB8C00;
    }

    .days-left.danger {
        color: #E53935;
    }

    .btn-action {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-return {
        background: #E3F2FD;
        color: #1E88E5;
    }

    .btn-return:hover {
        background: #1E88E5;
        color: white;
    }

    .btn-returned {
        background: #E8F5E9;
        color: #43A047;
        cursor: not-allowed;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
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
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 20px;
        }
        .filter-tabs {
            flex-wrap: wrap;
        }
        .borrows-table {
            overflow-x: scroll;
        }
    }
</style>
@endsection

@section('content')
<div class="borrows-page">
    <div class="container">
        <a href="{{ route('librarian.dashboard') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>
        
        <div class="page-header">
            <div class="page-title">
                <div class="icon">
                    <i class="fas fa-hand-holding-book"></i>
                </div>
                <h1>Gestion des Emprunts</h1>
            </div>
        </div>

        <div class="filter-tabs">
            <button class="tab-btn active" onclick="filterBorrows('all')">
                <i class="fas fa-list"></i>
                Tous
            </button>
            <button class="tab-btn" onclick="filterBorrows('active')">
                <i class="fas fa-clock"></i>
                Actifs
            </button>
            <button class="tab-btn" onclick="filterBorrows('returned')">
                <i class="fas fa-check"></i>
                Retournés
            </button>
            <button class="tab-btn" onclick="filterBorrows('overdue')">
                <i class="fas fa-exclamation-triangle"></i>
                En Retard
            </button>
        </div>

        <div class="borrows-table">
            @if($borrows->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Livre</th>
                            <th>Date Emprunt</th>
                            <th>Date Retour</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrows as $borrow)
                            @php
                                $isOverdue = $borrow->status === 'active' && now()->isAfter($borrow->due_date);
                                $daysLeft = now()->diffInDays($borrow->due_date, false);
                            @endphp
                            <tr class="borrow-row" data-status="{{ $isOverdue ? 'overdue' : $borrow->status }}">
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar">
                                            {{ strtoupper(substr($borrow->user->name, 0, 1)) }}
                                        </div>
                                        <div class="student-details">
                                            <h4>{{ $borrow->user->name }}</h4>
                                            <p>{{ $borrow->user->student_number ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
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
                                        <div class="days-left {{ $isOverdue ? 'danger' : ($daysLeft <= 2 ? 'warning' : 'normal') }}">
                                            @if($isOverdue)
                                                En retard de {{ abs($daysLeft) }} jour(s)
                                            @else
                                                {{ $daysLeft }} jour(s) restant(s)
                                            @endif
                                        </div>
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
                                <td>
                                    @if($borrow->status === 'active')
                                        <form action="{{ route('librarian.borrows.return', $borrow) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn-action btn-return" onclick="return confirm('Confirmer le retour ?')">
                                                <i class="fas fa-undo"></i>
                                                Retourner
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn-action btn-returned" disabled>
                                            <i class="fas fa-check"></i>
                                            Retourné
                                        </button>
                                    @endif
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
                    <i class="fas fa-inbox"></i>
                    <h3>Aucun emprunt</h3>
                    <p>Les emprunts apparaîtront ici</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function filterBorrows(filter) {
        // Retirer active de tous les boutons
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        
        // Ajouter active au bouton cliqué
        event.target.closest('.tab-btn').classList.add('active');
        
        // Filtrer les lignes
        const rows = document.querySelectorAll('.borrow-row');
        rows.forEach(row => {
            const status = row.dataset.status;
            if (filter === 'all' || status === filter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection