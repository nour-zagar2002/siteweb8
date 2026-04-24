@extends('layouts.app')

@section('title', 'Profil Étudiant')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .profile-page {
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

    .profile-header {
        background: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 48px;
        flex-shrink: 0;
        box-shadow: 0 10px 30px rgba(142, 36, 170, 0.3);
    }

    .profile-info h1 {
        font-size: 32px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .profile-detail {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        margin-bottom: 5px;
        font-size: 15px;
    }

    .profile-detail i {
        color: #8E24AA;
        width: 20px;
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
    .stat-card.green { --color-1: #43A047; --color-2: #66BB6A; }
    .stat-card.red { --color-1: #E53935; --color-2: #EF5350; }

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
        color: #8E24AA;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th {
        text-align: left;
        padding: 12px;
        background: #f8f9fa;
        font-weight: 700;
        font-size: 13px;
        color: #666;
        border-bottom: 2px solid #e0e0e0;
    }

    .history-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }

    .history-table tr:hover {
        background: #f8f9fa;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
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
    }

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="profile-page">
    <div class="container">

        <a href="{{ route('librarian.students') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour à la liste
        </a>

        <div class="profile-header">
            <div class="profile-avatar">
                {{ strtoupper(substr($student->name, 0, 1)) }}
            </div>
            <div class="profile-info">
                <h1>{{ $student->name }}</h1>
                <div class="profile-detail">
                    <i class="fas fa-envelope"></i>
                    {{ $student->email }}
                </div>
                <div class="profile-detail">
                    <i class="fas fa-id-card"></i>
                    {{ $student->student_number ?? 'N/A' }}
                </div>
                <div class="profile-detail">
                    <i class="fas fa-graduation-cap"></i>
                    {{ $student->program ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon"><i class="fas fa-books"></i></div>
                <div class="stat-value">{{ $borrows->count() }}</div>
                <div class="stat-label">Total Emprunts</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value">{{ $activeBorrows }}</div>
                <div class="stat-label">Emprunts Actifs</div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value">{{ $returnedBorrows }}</div>
                <div class="stat-label">Retournés</div>
            </div>

            <div class="stat-card red">
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-value">{{ $overdueBorrows }}</div>
                <div class="stat-label">En Retard</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">
                <i class="fas fa-history"></i>
                Historique des Emprunts
            </div>

            @if($borrows->count() > 0)
                <table class="history-table">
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
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $borrow->book->title }}</strong><br>
                                    <small style="color: #666;">{{ $borrow->book->author }}</small>
                                </td>
                                <td>{{ $borrow->borrowed_at->format('d/m/Y') }}</td>
                                <td>{{ $borrow->due_date->format('d/m/Y') }}</td>
                                <td>
                                    @if($borrow->returned_at)
                                        {{ $borrow->returned_at->format('d/m/Y') }}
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
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Aucun emprunt</h3>
                    <p>Cet étudiant n'a pas encore emprunté de livre</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection