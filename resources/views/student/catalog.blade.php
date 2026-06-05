@extends('layouts.app')

@section('title', 'Catalogue des Livres')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
    }

    .catalog-page {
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
        color: #1E88E5;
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(30, 136, 229, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .search-form {
        position: relative;
        max-width: 100%;
        margin-bottom: 0;
    }

    .search-input {
        width: 100%;
        padding: 20px 60px 20px 30px;
        border: 2px solid var(--border-color);
        border-radius: 15px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: var(--card-bg);
        color: var(--dark-text);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
    }

    .search-button {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(135deg, var(--primary-blue), #42A5F5);
        color: white;
        border: none;
        border-radius: 10px;
        width: 45px;
        height: 45px;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .search-button:hover {
        transform: translateY(-50%) scale(1.05);
    }

    .book-card:hover .book-image {
        transform: scale(1.05) rotate(2deg);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }

    .category-filter.active {
        box-shadow: 0 5px 15px rgba(30, 136, 229, 0.3);
    }

    .category-filter:hover {
        transform: translateX(5px);
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .book-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .book-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-blue), var(--primary-green));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .book-card:hover::before {
        opacity: 1;
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    }

    .book-image {
        width: 150px;
        height: 210px;
        border-radius: 12px;
        object-fit: cover;
        margin: 0 auto 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .book-card:hover .book-image {
        transform: scale(1.05) rotate(2deg);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }

    .book-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--dark-text);
        margin-bottom: 5px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 14px;
        color: var(--gray-text);
        margin-bottom: 15px;
    }

    .book-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .book-action-buttons {
        display: grid;
        gap: 10px;
        margin-top: 12px;
    }

    .book-action-btn {
        width: 100%;
        padding: 11px 14px;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        text-decoration: none;
    }

    .book-action-btn:hover {
        transform: translateY(-2px);
    }

    .btn-show-qr {
        background: #F3E5F5;
        color: #8E24AA;
    }

    .btn-request-borrow {
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 8px 18px rgba(30, 136, 229, 0.25);
    }

    .btn-request-borrow:disabled {
        background: #e0e0e0;
        color: #888;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .favorite-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 2px solid var(--border-color);
        background: var(--card-bg);
        color: var(--gray-text);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .favorite-btn:hover {
        border-color: var(--primary-red);
        color: var(--primary-red);
        transform: scale(1.1);
    }

    .favorite-btn.active {
        background: var(--primary-red);
        border-color: var(--primary-red);
        color: white;
    }

    .book-status {
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
    }

    .status-available {
        background: rgba(76, 175, 80, 0.15);
        color: #43A047;
    }

    .status-unavailable {
        background: rgba(229, 57, 53, 0.15);
        color: #E53935;
    }

    /* Skeleton loading for book cards */
    /* Skeleton loading for book cards */
    .skeleton-book-card {
        background: white;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
    }

    .skeleton-book-image {
        width: 150px;
        height: 210px;
        border-radius: 12px;
        margin: 0 auto 20px;
        background: linear-gradient(90deg, #f0f0f0 25%, rgba(0,0,0,0.1) 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
    }

    .skeleton-book-title {
        height: 20px;
        width: 80%;
        margin: 0 auto 10px;
        background: linear-gradient(90deg, #f0f0f0 25%, rgba(0,0,0,0.1) 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
        border-radius: 8px;
    }

    .skeleton-book-author {
        height: 14px;
        width: 60%;
        margin: 0 auto 15px;
        background: linear-gradient(90deg, #f0f0f0 25%, rgba(0,0,0,0.1) 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
        border-radius: 8px;
    }

    .skeleton-book-status {
        height: 24px;
        width: 80px;
        margin: 0 auto;
        border-radius: 20px;
        background: linear-gradient(90deg, #f0f0f0 25%, rgba(0,0,0,0.1) 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
    }

</style>
@endsection

@section('content')
<div class="catalog-page">
    <div class="container">
        
        <a href="{{ route('student.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="page-header">
            <div class="page-icon"><i class="fas fa-book-open"></i></div>
            <h1>Catalogue des Livres</h1>
            <p style="color: var(--gray-text); font-size: 15px;">Explorez notre collection et trouvez votre prochaine lecture</p>
        </div>

        <div style="display: grid; grid-template-columns: 280px 1fr; gap: 30px; align-items: start;">
            {{-- Sidebar Filters --}}
            <aside class="filters-sidebar" style="background: var(--card-bg); border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px var(--shadow-color); border: 1px solid var(--border-color); position: sticky; top: 100px;">
                <form action="{{ route('student.catalog') }}" method="GET" id="filters-form">
                    @if($search !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    @if($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif

                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; color: var(--dark-text);">
                    <i class="fas fa-filter" style="color: var(--primary-blue); margin-right: 8px;"></i>
                    Filtres
                </h3>

                {{-- Categories --}}
                <div style="margin-bottom: 25px;">
                    <h4 style="font-size: 14px; font-weight: 700; color: var(--gray-text); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Catégories
                    </h4>
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <a href="{{ route('student.catalog', array_filter(['search' => $search, 'available' => $availableOnly ? 1 : null, 'favorites' => $favoritesOnly ? 1 : null])) }}"
                           class="category-filter {{ !$category ? 'active' : '' }}"
                           style="padding: 10px 15px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.2s ease; {{ !$category ? 'background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); color: white;' : 'background: var(--light-gray); color: var(--dark-text);' }}">
                            <i class="fas fa-th"></i> Toutes
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('student.catalog', array_filter(['category' => $cat, 'search' => $search, 'available' => $availableOnly ? 1 : null, 'favorites' => $favoritesOnly ? 1 : null])) }}"
                               class="category-filter {{ $category == $cat ? 'active' : '' }}"
                               style="padding: 10px 15px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.2s ease; {{ $category == $cat ? 'background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); color: white;' : 'background: var(--light-gray); color: var(--dark-text);' }}">
                                <i class="fas fa-tag"></i> {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Availability --}}
                <div style="margin-bottom: 25px;">
                    <h4 style="font-size: 14px; font-weight: 700; color: var(--gray-text); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Disponibilité
                    </h4>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 8px 0;">
                        <input type="checkbox" id="available-only" name="available" value="1"
                               {{ $availableOnly ? 'checked' : '' }}
                               onchange="this.form.submit()"
                               style="width: 18px; height: 18px; accent-color: var(--primary-green);">
                        <span style="font-size: 14px; font-weight: 500; color: var(--dark-text);">
                            Disponibles seulement
                        </span>
                    </label>
                </div>

                {{-- Favorites --}}
                <div>
                    <h4 style="font-size: 14px; font-weight: 700; color: var(--gray-text); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Favoris
                    </h4>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 8px 0;">
                        <input type="checkbox" id="favorites-only" name="favorites" value="1"
                               {{ $favoritesOnly ? 'checked' : '' }}
                               onchange="this.form.submit()"
                               style="width: 18px; height: 18px; accent-color: var(--primary-red);">
                        <span style="font-size: 14px; font-weight: 500; color: var(--dark-text);">
                            Favoris seulement
                        </span>
                    </label>
                </div>
                </form>
            </aside>

            {{-- Main Content --}}
            <main>
                <form action="{{ route('student.catalog') }}" method="GET" class="search-form" style="margin-bottom: 25px;">
                    <input type="text" name="search" class="search-input" 
                           placeholder="Rechercher par titre, auteur, catégorie..." 
                           value="{{ $search }}">
                    @if($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    @if($availableOnly)
                        <input type="hidden" name="available" value="1">
                    @endif
                    @if($favoritesOnly)
                        <input type="hidden" name="favorites" value="1">
                    @endif
                    <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
                </form>

        <div class="books-grid" id="books-grid">
            @forelse($books as $book)
                <div class="book-card" data-book-id="{{ $book->id }}">
                    <form action="{{ route('student.favorites.toggle', $book) }}" method="POST" class="favorite-form" onsubmit="toggleFavorite(event, this)">
                        @csrf
                        <button type="submit"
                                class="favorite-btn @if($book->isFavoritedBy(Auth::id())) active @endif"
                                data-book-id="{{ $book->id }}"
                                title="Ajouter aux favoris">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                    
                    <img src="{{ asset($book->image ?? 'images/default-book.png') }}" 
                         alt="{{ $book->title }}" 
                         class="book-image"
                         loading="lazy">
                    
                    <h3 class="book-title">{{ $book->title }}</h3>
                    <p class="book-author">{{ $book->author }}</p>
                    
                    <div class="book-actions">
                        <span class="book-status {{ $book->available > 0 ? 'status-available' : 'status-unavailable' }}">
                            {{ $book->available > 0 ? 'Disponible' : 'Non disponible' }}
                        </span>
                    </div>

                    <div class="book-action-buttons">
                        <a href="{{ asset('qrcodes/' . $book->qr_code . '.svg') }}"
                           class="book-action-btn btn-show-qr js-show-qr"
                           data-qr="{{ $book->qr_code }}"
                           data-qr-src="{{ asset('qrcodes/' . $book->qr_code . '.svg') }}"
                           data-title="{{ $book->title }}"
                           onclick="event.preventDefault(); showCatalogQRCode(this.dataset.qr, this.dataset.title, this.dataset.qrSrc)">
                            <i class="fas fa-qrcode"></i>
                            QR Code
                        </a>

                        <form action="{{ route('student.borrow-requests.store', $book) }}" method="POST">
                            @csrf
                            <button type="submit" class="book-action-btn btn-request-borrow" {{ $book->available <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-paper-plane"></i>
                                Demander l'emprunt
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: #ddd; margin-bottom: 20px;">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <h3>Aucun livre trouvé</h3>
                    <p style="color: var(--gray-text);">Essayez avec d'autres critères de recherche</p>
                </div>
            @endforelse
        </div>

        {{-- Skeleton Loading (caché par défaut) --}}
        <div class="books-grid" id="skeleton-grid" style="display: none;">
            @for($i = 0; $i < 8; $i++)
                <div class="skeleton-book-card">
                    <div class="skeleton skeleton-book-image"></div>
                    <div class="skeleton skeleton-book-title"></div>
                    <div class="skeleton skeleton-book-author"></div>
                    <div class="skeleton skeleton-book-status"></div>
                </div>
            @endfor
        </div>

        <div style="margin-top: 40px;">
            {{ $books->appends(request()->query())->links() }}
        </div>
            </main>
        </div>
    </div>
</div>

<div id="catalogQrModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.78); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; width: min(420px, 100%); border-radius: 20px; padding: 30px; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.25);">
        <div style="width: 70px; height: 70px; margin: 0 auto 16px; background: linear-gradient(135deg, #8E24AA, #AB47BC); border-radius: 18px; display: flex; align-items: center; justify-content: center; color: white; font-size: 34px;">
            <i class="fas fa-qrcode"></i>
        </div>
        <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 8px;">QR Code du livre</h3>
        <p id="catalogQrTitle" style="color: #666; margin-bottom: 20px;"></p>
        <div id="catalogQrImage" style="background: #f8f9fa; border-radius: 15px; padding: 24px; margin-bottom: 15px;"></div>
        <div id="catalogQrCode" style="font-family: 'Courier New', monospace; color: #8E24AA; font-weight: 800; background: #F3E5F5; border-radius: 10px; padding: 12px; margin-bottom: 18px;"></div>
        <button type="button" onclick="closeCatalogQRCode()" class="book-action-btn" style="background: #f5f5f5; color: #555;">
            <i class="fas fa-times"></i>
            Fermer
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const searchForm = document.querySelector('.search-form');
    const booksGrid = document.getElementById('books-grid');
    const skeletonGrid = document.getElementById('skeleton-grid');
    let debounceTimer;

    // Debounced search
    if (searchInput && searchForm) {
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                searchForm.submit();
            }, 500);
        });
    }

    // Skeleton loading on search
    if (searchForm) {
        searchForm.addEventListener('submit', function() {
            if (booksGrid && skeletonGrid) {
                booksGrid.style.display = 'none';
                skeletonGrid.style.display = 'grid';
            }
        });
    }

});

async function toggleFavorite(event, form) {
    event.preventDefault();

    const button = form.querySelector('.favorite-btn');
    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
            },
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Erreur');
        }

        button.classList.toggle('active', data.is_favorited);

        if (window.toast) {
            window.toast.show(data.message, 'success', 2000);
        }

        if (new URL(window.location.href).searchParams.get('favorites') === '1' && !data.is_favorited) {
            window.location.reload();
        }
    } catch (error) {
        form.submit();
    } finally {
        button.disabled = false;
    }
}

function showCatalogQRCode(qrCode, bookTitle, qrSrc) {
    document.getElementById('catalogQrTitle').textContent = bookTitle;
    document.getElementById('catalogQrCode').textContent = qrCode;
    document.getElementById('catalogQrImage').innerHTML = `<img src="${qrSrc}" alt="QR Code" style="width: 250px; height: 250px; display: block; margin: 0 auto;">`;
    document.getElementById('catalogQrModal').style.display = 'flex';
}

function closeCatalogQRCode() {
    document.getElementById('catalogQrModal').style.display = 'none';
}
</script>
@endsection
