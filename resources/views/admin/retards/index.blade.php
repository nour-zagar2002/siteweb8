@extends('layouts.app')

@section('title', 'Gestion des Retards')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .retards-page {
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
        background: linear-gradient(135deg, #E53935, #EF5350);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0;
    }

    .page-title .icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .stats-bar {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        background: #FFEBEE;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        color: #E53935;
    }

    .stat-pill i {
        font-size: 16px;
    }

    .retards-table {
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
        background: #fff5f5;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #E53935, #EF5350);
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

    .status-overdue {
        background: #FFEBEE;
        color: #E53935;
    }

    .date-info {
        font-size: 13px;
        color: #666;
    }

    .days-overdue {
        font-weight: 700;
        margin-top: 5px;
        font-size: 12px;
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

    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        .stats-bar {
            flex-wrap: wrap;
            justify-content: center;
        }
        .retards-table {
            overflow-x: scroll;
        }
    }
</style>
@endsection

@section('content')
<div class="retards-page">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div class="page-title">
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h1>Gestion des Retards</h1>
            </div>
            <div class="stats-bar">
                <span class="stat-pill">
                    <i class="fas fa-clock"></i>
                    {{ $overdueBorrows->total() }} emprunt(s) en retard
                </span>
            </div>
        </div>

        <div class="retards-table">
            @if($overdueBorrows->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Étudiant</th>
                            <th>Livre</th>
                            <th>Date Emprunt</th>
                            <th>Date Limite</th>
                            <th>Jours de Retard</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueBorrows as $index => $borrow)
                            @php
                                $daysOverdue = Carbon\Carbon::now()->diffInDays($borrow->due_date);
                            @endphp
                            <tr>
                                <td>{{ $overdueBorrows->firstItem() + $index }}</td>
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
                                </td>
                                <td>
                                    <div class="days-overdue">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $daysOverdue }} jour(s)
                                    </div>
                                </td>
                                <td>
                                    <form action="{{ route('librarian.borrows.return', $borrow) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-action btn-return" onclick="return confirm('Confirmer le retour de ce livre ?')">
                                            <i class="fas fa-undo"></i>
                                            Marquer retourné
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $overdueBorrows->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>Aucun retard !</h3>
                    <p>Tous les emprunts sont à jour. 🎉</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Confirmation avant retour
    document.querySelectorAll('.btn-return').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Confirmer le retour de ce livre ?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection