@extends('layouts.app')

@section('title', 'Propositions de Livres')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .suggestions-page {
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

    .filter-tabs {
        display: flex;
        gap: 10px;
        background: white;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        justify-content: center;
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
    }

    .tab-btn:hover {
        border-color: #8E24AA;
        color: #8E24AA;
    }

    .tab-btn.active {
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        border-color: #8E24AA;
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
    }

    .status-pending {
        background: #FFF3E0;
        color: #F57C00;
    }

    .status-approved {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-rejected {
        background: #FFEBEE;
        color: #E53935;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .student-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 20px;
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

    .book-info h3 {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .book-details {
        margin-bottom: 15px;
    }

    .detail-item {
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .detail-label {
        font-weight: 700;
        color: #666;
        min-width: 80px;
    }

    .detail-value {
        color: #1a1a1a;
    }

    .reason-box {
        background: #F3E5F5;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .reason-box h4 {
        font-size: 13px;
        font-weight: 700;
        color: #8E24AA;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .reason-box p {
        font-size: 14px;
        color: #666;
        line-height: 1.5;
    }

    .admin-note {
        background: #E3F2FD;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .admin-note h4 {
        font-size: 13px;
        font-weight: 700;
        color: #1E88E5;
        margin-bottom: 8px;
    }

    .admin-note p {
        font-size: 14px;
        color: #666;
    }

    .suggestion-actions {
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

    .btn-approve {
        background: #E8F5E9;
        color: #43A047;
    }

    .btn-approve:hover {
        background: #43A047;
        color: white;
    }

    .btn-reject {
        background: #FFEBEE;
        color: #E53935;
    }

    .btn-reject:hover {
        background: #E53935;
        color: white;
    }

    .btn-add-book {
        background: #E3F2FD;
        color: #1E88E5;
    }

    .btn-add-book:hover {
        background: #1E88E5;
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

    .date-info {
        font-size: 12px;
        color: #999;
        margin-top: 15px;
        text-align: center;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: white;
        padding: 40px;
        border-radius: 20px;
        max-width: 500px;
        width: 90%;
    }

    .modal-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .modal-header h3 {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .form-textarea {
        width: 100%;
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 14px;
        min-height: 100px;
        font-family: 'Outfit', sans-serif;
        resize: vertical;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #8E24AA;
    }

    .modal-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    @media (max-width: 768px) {
        .suggestions-grid {
            grid-template-columns: 1fr;
        }
        .filter-tabs {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')
<div class="suggestions-page">
    <div class="container">
        <a href="{{ route('librarian.dashboard') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <h1>Propositions de Livres</h1>
            <p style="color: #666; font-size: 15px;">Livres suggérés par les étudiants</p>
        </div>

        <div class="filter-tabs">
            <button class="tab-btn active" onclick="filterSuggestions('all')">
                Toutes ({{ $suggestions->total() }})
            </button>
            <button class="tab-btn" onclick="filterSuggestions('pending')">
                En attente ({{ $suggestions->where('status', 'pending')->count() }})
            </button>
            <button class="tab-btn" onclick="filterSuggestions('approved')">
                Approuvées ({{ $suggestions->where('status', 'approved')->count() }})
            </button>
            <button class="tab-btn" onclick="filterSuggestions('rejected')">
                Rejetées ({{ $suggestions->where('status', 'rejected')->count() }})
            </button>
        </div>

        @if($suggestions->count() > 0)
            <div class="suggestions-grid">
                @foreach($suggestions as $suggestion)
                    <div class="suggestion-card" data-status="{{ $suggestion->status }}">
                        <span class="status-badge status-{{ $suggestion->status }}">
                            @if($suggestion->status === 'pending')
                                En attente
                            @elseif($suggestion->status === 'approved')
                                Approuvée
                            @else
                                Rejetée
                            @endif
                        </span>

                        <div class="student-info">
                            <div class="student-avatar">
                                {{ strtoupper(substr($suggestion->user->name, 0, 1)) }}
                            </div>
                            <div class="student-details">
                                <h4>{{ $suggestion->user->name }}</h4>
                                <p>{{ $suggestion->user->student_number ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="book-info">
                            <h3>{{ $suggestion->title }}</h3>
                            <div class="book-details">
                                <div class="detail-item">
                                    <span class="detail-label">Auteur:</span>
                                    <span class="detail-value">{{ $suggestion->author }}</span>
                                </div>
                                @if($suggestion->isbn)
                                    <div class="detail-item">
                                        <span class="detail-label">ISBN:</span>
                                        <span class="detail-value">{{ $suggestion->isbn }}</span>
                                    </div>
                                @endif
                                @if($suggestion->category)
                                    <div class="detail-item">
                                        <span class="detail-label">Catégorie:</span>
                                        <span class="detail-value">{{ $suggestion->category }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($suggestion->description)
                                <div class="reason-box">
                                    <h4>Description</h4>
                                    <p>{{ $suggestion->description }}</p>
                                </div>
                            @endif

                            @if($suggestion->reason)
                                <div class="reason-box">
                                    <h4>Pourquoi ce livre ?</h4>
                                    <p>{{ $suggestion->reason }}</p>
                                </div>
                            @endif

                            @if($suggestion->admin_note)
                                <div class="admin-note">
                                    <h4>Note du bibliothécaire</h4>
                                    <p>{{ $suggestion->admin_note }}</p>
                                </div>
                            @endif
                        </div>

                        @if($suggestion->status === 'pending')
                            <div class="suggestion-actions">
                                <button onclick="openApproveModal({{ $suggestion->id }})" class="btn-action btn-approve">
                                    <i class="fas fa-check"></i>
                                    Approuver
                                </button>
                                <button onclick="openRejectModal({{ $suggestion->id }})" class="btn-action btn-reject">
                                    <i class="fas fa-times"></i>
                                    Rejeter
                                </button>
                            </div>
                        @elseif($suggestion->status === 'approved')
                            <div class="suggestion-actions">
                                <a href="{{ route('librarian.books.create') }}?from_suggestion={{ $suggestion->id }}" class="btn-action btn-add-book">
                                    <i class="fas fa-plus"></i>
                                    Ajouter au catalogue
                                </a>
                            </div>
                        @endif

                        <div class="date-info">
                            Proposé le {{ $suggestion->created_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 30px; text-align: center;">
                {{ $suggestions->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-lightbulb"></i>
                <h3>Aucune proposition</h3>
                <p>Les propositions des étudiants apparaîtront ici</p>
            </div>
        @endif

    </div>
</div>

<!-- Modal Approuver -->
<div id="approveModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>✅ Approuver cette proposition</h3>
            <p style="color: #666; font-size: 14px;">Vous pouvez ajouter une note (optionnel)</p>
        </div>
        <form id="approveForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Note (optionnel)</label>
                <textarea name="admin_note" class="form-textarea" placeholder="Ex: Excellent choix, nous allons commander ce livre..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModal('approveModal')" class="btn-action btn-reject">
                    Annuler
                </button>
                <button type="submit" class="btn-action btn-approve">
                    Approuver
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Rejeter -->
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>❌ Rejeter cette proposition</h3>
            <p style="color: #666; font-size: 14px;">Expliquez pourquoi (obligatoire)</p>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Raison du rejet *</label>
                <textarea name="admin_note" class="form-textarea" placeholder="Ex: Ce livre existe déjà dans notre catalogue..." required></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModal('rejectModal')" class="btn-action btn-approve">
                    Annuler
                </button>
                <button type="submit" class="btn-action btn-reject">
                    Rejeter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function filterSuggestions(status) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        const cards = document.querySelectorAll('.suggestion-card');
        cards.forEach(card => {
            if (status === 'all' || card.dataset.status === status) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function openApproveModal(id) {
        const form = document.getElementById('approveForm');
        form.action = `/librarian/suggestions/${id}/approve`;
        document.getElementById('approveModal').classList.add('show');
    }

    function openRejectModal(id) {
        const form = document.getElementById('rejectForm');
        form.action = `/librarian/suggestions/${id}/reject`;
        document.getElementById('rejectModal').classList.add('show');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('show');
    }

    // Fermer modal en cliquant dehors
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    });
</script>
@endsection