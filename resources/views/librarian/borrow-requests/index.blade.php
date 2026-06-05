@extends('layouts.app')

@section('title', 'Demandes d\'emprunt')

@section('styles')
<style>
    .requests-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
        background: var(--bg-primary);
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
        gap: 20px;
    }

    .page-header h1 {
        font-size: 30px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 6px;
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
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .requests-table-wrap {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow-x: auto;
    }

    .requests-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .requests-table th,
    .requests-table td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
        vertical-align: middle;
    }

    .requests-table th {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .student-main,
    .book-main {
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 4px;
    }

    .muted {
        color: #666;
        font-size: 13px;
    }

    .qr-img {
        width: 76px;
        height: 76px;
        display: block;
        margin-bottom: 6px;
    }

    .qr-code {
        font-family: "Courier New", monospace;
        font-size: 11px;
        font-weight: 800;
        color: #8E24AA;
    }

    .status-badge {
        display: inline-flex;
        padding: 7px 12px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 12px;
    }

    .status-pending {
        background: #FFF3E0;
        color: #FB8C00;
    }

    .status-approved {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-rejected {
        background: #FFEBEE;
        color: #E53935;
    }

    .approve-btn {
        border: none;
        border-radius: 10px;
        padding: 11px 16px;
        font-weight: 800;
        color: white;
        cursor: pointer;
        background: linear-gradient(135deg, #43A047, #66BB6A);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #777;
    }
</style>
@endsection

@section('content')
<div class="requests-page">
    <div class="container">
        <a href="{{ route('librarian.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div>
                <h1>Demandes d'emprunt</h1>
                <p class="muted">Validez les demandes envoyées depuis le catalogue étudiant.</p>
            </div>
            <div class="status-badge status-pending">
                {{ $requests->where('status', 'pending')->count() }} en attente sur cette page
            </div>
        </div>

        <div class="requests-table-wrap">
            @if($requests->count() > 0)
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Livre</th>
                            <th>QR Code</th>
                            <th>Disponibilité</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $requestItem)
                            <tr>
                                <td>
                                    <div class="student-main">{{ $requestItem->user->name }}</div>
                                    <div class="muted">{{ $requestItem->user->email }}</div>
                                    <div class="muted">{{ $requestItem->user->student_number ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div class="book-main">{{ $requestItem->book->title }}</div>
                                    <div class="muted">{{ $requestItem->book->author }}</div>
                                </td>
                                <td>
                                    <img src="{{ asset('qrcodes/' . $requestItem->book->qr_code . '.svg') }}" alt="{{ $requestItem->book->qr_code }}" class="qr-img">
                                    <div class="qr-code">{{ $requestItem->book->qr_code }}</div>
                                </td>
                                <td>
                                    <strong>{{ $requestItem->book->available }}</strong>
                                    <span class="muted">exemplaire(s)</span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $requestItem->status }}">
                                        {{ $requestItem->status === 'pending' ? 'En attente' : ($requestItem->status === 'approved' ? 'Validée' : 'Rejetée') }}
                                    </span>
                                </td>
                                <td class="muted">{{ $requestItem->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($requestItem->status === 'pending')
                                        <form action="{{ route('librarian.borrow-requests.approve', $requestItem) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="approve-btn">
                                                <i class="fas fa-check"></i>
                                                Emprunter
                                            </button>
                                        </form>
                                    @else
                                        <span class="muted">Traitée</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="margin-top: 25px;">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox" style="font-size: 54px; color: #ddd; margin-bottom: 15px;"></i>
                    <h3>Aucune demande d'emprunt</h3>
                    <p>Les demandes envoyées par les étudiants apparaîtront ici.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
