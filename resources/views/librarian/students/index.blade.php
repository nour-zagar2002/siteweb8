@extends('layouts.app')

@section('title', 'Gestion des Étudiants')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .students-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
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

    .students-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
    }

    .student-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
    }

    .student-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .student-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .student-avatar {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 28px;
        flex-shrink: 0;
    }

    .student-info h3 {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .student-info p {
        font-size: 13px;
        color: #666;
        margin-bottom: 3px;
    }

    .student-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
    }

    .meta-item {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 10px;
        text-align: center;
    }

    .meta-value {
        font-size: 24px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .meta-label {
        font-size: 11px;
        color: #666;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .student-status {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .status-active {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-inactive {
        background: #FFEBEE;
        color: #E53935;
    }

    .student-actions {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        flex: 1;
        padding: 12px;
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
    }

    .btn-toggle {
        background: #E3F2FD;
        color: #1E88E5;
    }

    .btn-toggle:hover {
        background: #1E88E5;
        color: white;
    }

    .btn-toggle.inactive {
        background: #FFEBEE;
        color: #E53935;
    }

    .btn-toggle.inactive:hover {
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
        .students-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="students-page">
    <div class="container">
        <a href="{{ route('librarian.dashboard') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h1>Gestion des Étudiants</h1>
            <p style="color: #666; font-size: 15px;">Liste de tous les étudiants inscrits</p>
        </div>

        @if($students->count() > 0)
            <div class="students-grid">
                @foreach($students as $student)
                    <div class="student-card">
                        <span class="student-status status-{{ $student->is_active ? 'active' : 'inactive' }}">
                            {{ $student->is_active ? 'Actif' : 'Désactivé' }}
                        </span>

                        <div class="student-header">
                            <div class="student-avatar">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                            <div class="student-info">
                                <h3>{{ $student->name }}</h3>
                                <p><i class="fas fa-envelope"></i> {{ $student->email }}</p>
                                <p><i class="fas fa-id-card"></i> {{ $student->student_number ?? 'N/A' }}</p>
                                <p><i class="fas fa-graduation-cap"></i> {{ $student->program ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="student-meta">
                            <div class="meta-item">
                                <div class="meta-value">{{ $student->user_borrows_count }}</div>
                                <div class="meta-label">Emprunts</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-value">
                                    {{ $student->created_at->format('d/m/Y') }}
                                </div>
                                <div class="meta-label">Inscrit le</div>
                            </div>
                        </div>

<div class="student-actions">
    <a href="{{ route('librarian.students.show', $student) }}" class="btn-action" style="background: #E3F2FD; color: #1E88E5; text-decoration: none;">
        <i class="fas fa-eye"></i>
        Voir Profil
    </a>
    <form action="{{ route('librarian.students.toggle', $student) }}" method="POST" style="flex: 1;">
        @csrf
        @method('PUT')
        <button 
            type="submit" 
            class="btn-action btn-toggle {{ $student->is_active ? '' : 'inactive' }}"
            onclick="return confirm('{{ $student->is_active ? 'Désactiver' : 'Activer' }} ce compte ?')"
            style="width: 100%;"
        >
            <i class="fas fa-{{ $student->is_active ? 'ban' : 'check' }}"></i>
            {{ $student->is_active ? 'Désactiver' : 'Activer' }}
        </button>
    </form>
</div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 30px; text-align: center;">
                {{ $students->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>Aucun étudiant</h3>
                <p>Les étudiants apparaîtront ici</p>
            </div>
        @endif

    </div>
</div>
@endsection