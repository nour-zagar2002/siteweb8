@extends('layouts.app')

@section('title', 'Gestion des Livres')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .books-page {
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0;
    }

    .page-title .icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .add-btn {
        padding: 12px 28px;
        background: linear-gradient(135deg, #43A047, #66BB6A);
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
        box-shadow: 0 8px 20px rgba(67, 160, 71, 0.3);
    }

    .add-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(67, 160, 71, 0.4);
    }

    .search-section {
        background: white;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .search-box {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .search-wrapper {
        position: relative;
        flex: 1;
    }

    .search-input {
        width: 100%;
        padding: 15px 20px;
        padding-left: 50px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #1E88E5;
        box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 18px;
    }

    .filter-btn {
        padding: 15px 25px;
        background: #1E88E5;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
    }

    .filter-btn:hover {
        background: #1565C0;
    }

    .books-content-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
        align-items: start;
    }

    .filters-sidebar {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 100px;
    }

    .filters-title {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 20px;
        color: #1a1a1a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-group {
        margin-bottom: 25px;
    }

    .filter-group:last-child {
        margin-bottom: 0;
    }

    .filter-group-title {
        font-size: 14px;
        font-weight: 700;
        color: #666;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .category-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .category-filter {
        padding: 10px 15px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
        background: #f5f5f5;
        color: #1a1a1a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-filter.active,
    .category-filter:hover {
        background: linear-gradient(135deg, #1E88E5, #43A047);
        color: white;
    }

    .availability-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 8px 0;
        font-size: 14px;
        font-weight: 500;
        color: #1a1a1a;
    }

    .availability-filter input {
        width: 18px;
        height: 18px;
        accent-color: #43A047;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    .book-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .book-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 64px;
        position: relative;
    }

    .book-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-available {
        background: #4CAF50;
        color: white;
    }

    .status-unavailable {
        background: #F44336;
        color: white;
    }

    .book-content {
        padding: 25px;
    }

    .book-title {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 14px;
        color: #666;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .book-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        padding-top: 15px;
        border-top: 2px solid #f5f5f5;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #666;
    }

    .meta-item i {
        color: #1E88E5;
    }

    .book-actions {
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

    .btn-delete {
        background: #FFEBEE;
        color: #E53935;
    }

    .btn-delete:hover {
        background: #E53935;
        color: white;
    }

    .btn-qr {
        background: #F3E5F5;
        color: #8E24AA;
    }

    .btn-qr:hover {
        background: #8E24AA;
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

    .empty-state h3 {
        font-size: 24px;
        font-weight: 800;
        color: #666;
        margin-bottom: 12px;
    }

    .empty-state p {
        color: #999;
        font-size: 15px;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 20px;
        }
        .books-content-layout {
            grid-template-columns: 1fr;
        }
        .filters-sidebar {
            position: static;
        }
        .books-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="books-page">
    <div class="container">
        <a href="{{ route('librarian.dashboard') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>
        
<div class="page-header">
    <div class="page-title">
        <div class="icon">
            <i class="fas fa-books"></i>
        </div>
        <h1>Gestion des Livres</h1>
    </div>
    <div style="display: flex; gap: 15px;">
        <a href="{{ route('librarian.qrcodes.print') }}" class="add-btn" style="background: linear-gradient(135deg, #8E24AA, #AB47BC);">
            <i class="fas fa-print"></i>
            Imprimer QR Codes
        </a>
        <a href="{{ route('librarian.books.create') }}" class="add-btn">
            <i class="fas fa-plus"></i>
            Ajouter un Livre
        </a>
    </div>
</div>

        <div class="books-content-layout">
            <aside class="filters-sidebar">
                <form action="{{ route('librarian.books') }}" method="GET" id="filters-form">
                    @if($search !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif

                    <h3 class="filters-title">
                        <i class="fas fa-filter" style="color: #1E88E5;"></i>
                        Filtres
                    </h3>

                    <div class="filter-group">
                        <h4 class="filter-group-title">Catégories</h4>
                        <div class="category-list">
                            <a href="{{ route('librarian.books', array_filter(['search' => $search, 'available' => $availableOnly ? 1 : null])) }}"
                               class="category-filter {{ !$category ? 'active' : '' }}">
                                <i class="fas fa-th"></i>
                                Toutes
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('librarian.books', array_filter(['category' => $cat, 'search' => $search, 'available' => $availableOnly ? 1 : null])) }}"
                                   class="category-filter {{ $category == $cat ? 'active' : '' }}">
                                    <i class="fas fa-tag"></i>
                                    {{ $cat }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-group">
                        <h4 class="filter-group-title">Disponibilité</h4>
                        @if($category)
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        <label class="availability-filter">
                            <input type="checkbox" name="available" value="1"
                                   {{ $availableOnly ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <span>Livres disponibles seulement</span>
                        </label>
                    </div>
                </form>
            </aside>

            <main>
        <div class="search-section">
            <form method="GET" action="{{ route('librarian.books') }}">
                <div class="search-box">
                    <div class="search-wrapper">
                        <i class="fas fa-search search-icon"></i>
<input 
    type="text" 
    name="search" 
    class="search-input" 
    placeholder="Rechercher par titre, auteur, ISBN ou code QR..."
                            value="{{ request('search') }}"
                        >
                        @if($category)
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        @if($availableOnly)
                            <input type="hidden" name="available" value="1">
                        @endif
                    </div>
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-filter"></i>
                        Rechercher
                    </button>
                </div>
            </form>
        </div>

        @if($books->count() > 0)
            <div class="books-grid">
                @foreach($books as $book)
                    <div class="book-card">
                        <div class="book-image">
                            @if($book->image)
                                <img src="{{ asset($book->image) }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fas fa-book"></i>
                            @endif
                            <span class="book-status {{ $book->available > 0 ? 'status-available' : 'status-unavailable' }}">
                                {{ $book->available > 0 ? 'Disponible' : 'Emprunté' }}
                            </span>
                        </div>
                        <div class="book-content">
                            <h3 class="book-title">{{ $book->title }}</h3>
                            <div class="book-author">
                                <i class="fas fa-user"></i>
                                {{ $book->author }}
                            </div>
<div class="book-meta">
    <div class="meta-item">
        <i class="fas fa-tag"></i>
        {{ $book->category }}
    </div>
    <div class="meta-item">
        <i class="fas fa-layer-group"></i>
        {{ $book->available }}/{{ $book->quantity }}
    </div>
</div>
<div class="book-qr-code" style="padding: 8px; background: #f8f9fa; border-radius: 8px; margin-bottom: 15px; text-align: center;">
    <div style="font-size: 10px; color: #999; font-weight: 600; margin-bottom: 3px;">CODE QR</div>
    <div style="font-family: 'Courier New', monospace; font-size: 11px; color: #8E24AA; font-weight: 700;">{{ $book->qr_code }}</div>
</div>
                            <div class="book-actions">
                                <a href="{{ route('librarian.books.edit', $book) }}" class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                    Modifier
                                </a>
                                <button onclick="showQRCode('{{ $book->qr_code }}', '{{ $book->title }}')" class="btn-action btn-qr">
                                    <i class="fas fa-qrcode"></i>
                                    QR
                                </button>
                                <form action="{{ route('librarian.books.delete', $book) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Supprimer ce livre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" style="width: 100%;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>Aucun livre trouvé</h3>
                <p>Essayez avec d'autres criteres de recherche</p>
            </div>
        @endif

                <div style="margin-top: 35px;">
                    {{ $books->links() }}
                </div>
            </main>
        </div>

    </div>
</div>

<!-- Modal QR Code -->
<div id="qrModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; max-width: 450px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: linear-gradient(135deg, #8E24AA, #AB47BC); border-radius: 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(142, 36, 170, 0.3);">
            <i class="fas fa-qrcode" style="font-size: 40px; color: white;"></i>
        </div>
        <h3 style="margin-bottom: 10px; font-size: 24px; font-weight: 800; color: #1a1a1a;">QR Code du Livre</h3>
        <p id="qrBookTitle" style="color: #666; margin-bottom: 25px; font-size: 15px;"></p>
        <div id="qrCodeContainer" style="background: #f5f5f5; padding: 30px; border-radius: 15px; margin-bottom: 25px;"></div>
        <p id="qrCodeText" style="font-family: 'Courier New', monospace; color: #8E24AA; font-weight: 700; font-size: 14px; margin-bottom: 25px; background: #F3E5F5; padding: 12px; border-radius: 10px;"></p>
        <div style="display: flex; gap: 15px;">
            <button onclick="downloadQR()" style="flex: 1; padding: 15px; background: linear-gradient(135deg, #8E24AA, #AB47BC); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i class="fas fa-download"></i>
                Télécharger
            </button>
            <button onclick="closeQRModal()" style="flex: 1; padding: 15px; background: #f5f5f5; color: #666; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <i class="fas fa-times"></i>
                Fermer
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentQRCode = '';
let currentBookTitle = '';

function showQRCode(qrCode, bookTitle = '') {
    currentQRCode = qrCode;
    currentBookTitle = bookTitle;
    
    const modal = document.getElementById('qrModal');
    const container = document.getElementById('qrCodeContainer');
    const titleElement = document.getElementById('qrBookTitle');
    const codeText = document.getElementById('qrCodeText');
    
    titleElement.textContent = bookTitle;
    codeText.textContent = qrCode;
    container.innerHTML = `<img src="/qrcodes/${qrCode}.svg" alt="QR Code" style="width: 250px; height: 250px; display: block; margin: 0 auto;">`;
    modal.style.display = 'flex';
}

function closeQRModal() {
    document.getElementById('qrModal').style.display = 'none';
}

function downloadQR() {
    const link = document.createElement('a');
    link.href = `/qrcodes/${currentQRCode}.svg`;
    link.download = `QRCode_${currentQRCode}.svg`;
    link.click();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQRModal();
    }
});
</script>
@endsection
