@extends('layouts.app')

@section('title', 'Gestion des Bibliothécaires')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .librarians-page {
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
        color: #E53935;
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

    .page-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        box-shadow: 0 8px 20px rgba(229, 57, 53, 0.3);
    }

    .page-title h1 {
        font-size: 28px;
        font-weight: 900;
        color: #1a1a1a;
        margin: 0;
    }

    .add-btn {
        padding: 12px 24px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(229, 57, 53, 0.3);
    }

    .add-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(229, 57, 53, 0.4);
    }

    .librarians-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .librarian-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .librarian-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .librarian-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .librarian-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 24px;
        flex-shrink: 0;
    }

    .librarian-info h3 {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 3px;
    }

    .librarian-info p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .librarian-details {
        margin-bottom: 20px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .detail-item i {
        color: #E53935;
        width: 20px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-active {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-inactive {
        background: #FFEBEE;
        color: #E53935;
    }

    .librarian-actions {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-edit {
        background: #E3F2FD;
        color: #1E88E5;
    }

    .btn-edit:hover {
        background: #1E88E5;
        color: white;
    }

    .btn-toggle {
        background: #FFF3E0;
        color: #FB8C00;
    }

    .btn-toggle:hover {
        background: #FB8C00;
        color: white;
    }

    .btn-toggle.inactive {
        background: #E8F5E9;
        color: #43A047;
    }

    .btn-toggle.inactive:hover {
        background: #43A047;
        color: white;
    }

    .btn-delete {
        background: #FFEBEE;
        color: #E53935;
    }

    .btn-delete:hover {
        background: #E53935;
        color: white;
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

    @media (max-width: 768px) {
        .librarians-grid {
            grid-template-columns: 1fr;
        }
        .page-header {
            flex-direction: column;
            gap: 20px;
        }
    }
</style>
@endsection

@section('content')
<div class="librarians-page">
    <div class="container">
        
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div class="page-title">
                <div class="page-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h1>Gestion des Bibliothécaires</h1>
                    <p style="color: #666; font-size: 14px; margin: 5px 0 0 0;">{{ $librarians->total() }} bibliothécaire(s)</p>
                </div>
            </div>
            <a href="{{ route('admin.librarians.create') }}" class="add-btn">
                <i class="fas fa-plus"></i>
                Ajouter un Bibliothécaire
            </a>
        </div>

        @if($librarians->count() > 0)
            <div class="librarians-grid">
                @foreach($librarians as $librarian)
                    <div class="librarian-card">
                        <div class="librarian-header">
                            <div class="librarian-avatar">
                                {{ strtoupper(substr($librarian->name, 0, 1)) }}
                            </div>
                            <div class="librarian-info">
                                <h3>{{ $librarian->name }}</h3>
                                <span class="status-badge {{ $librarian->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $librarian->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </div>
                        </div>

                        <div class="librarian-details">
                            <div class="detail-item">
                                <i class="fas fa-envelope"></i>
                                {{ $librarian->email }}
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i>
                                Inscrit le {{ $librarian->created_at->format('d/m/Y') }}
                            </div>
                        </div>

                        <div class="librarian-actions">
                            <a href="{{ route('admin.librarians.edit', $librarian) }}" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                                Modifier
                            </a>

                            <form action="{{ route('admin.librarians.toggle', $librarian) }}" method="POST" style="flex: 1;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn-action btn-toggle {{ $librarian->is_active ? '' : 'inactive' }}" style="width: 100%;">
                                    <i class="fas fa-{{ $librarian->is_active ? 'ban' : 'check' }}"></i>
                                    {{ $librarian->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>

                            <form action="{{ route('admin.librarians.delete', $librarian) }}" method="POST" onsubmit="return confirm('Supprimer ce bibliothécaire ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 30px;">
                {{ $librarians->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>Aucun bibliothécaire</h3>
                <p>Ajoutez votre premier bibliothécaire</p>
            </div>
        @endif

    </div>
</div>
@endsection