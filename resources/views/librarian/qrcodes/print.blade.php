@extends('layouts.app')

@section('title', 'Imprimer QR Codes')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .print-page {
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

    .controls {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .control-group {
        margin-bottom: 20px;
    }

    .control-label {
        display: block;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 14px;
        color: #1a1a1a;
    }

    .search-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #8E24AA;
        box-shadow: 0 0 0 4px rgba(142, 36, 170, 0.1);
    }

    .books-selection {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .selection-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .selection-header h3 {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
    }

    .select-all-btn {
        padding: 10px 20px;
        background: #E3F2FD;
        color: #1E88E5;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.3s ease;
    }

    .select-all-btn:hover {
        background: #1E88E5;
        color: white;
    }

    .books-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
        max-height: 500px;
        overflow-y: auto;
        padding: 10px;
    }

    .book-checkbox {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .book-checkbox:hover {
        background: #E3F2FD;
        border-color: #1E88E5;
    }

    .book-checkbox input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .book-checkbox.selected {
        background: #E3F2FD;
        border-color: #1E88E5;
    }

    .book-info {
        flex: 1;
    }

    .book-info strong {
        display: block;
        font-size: 14px;
        color: #1a1a1a;
        margin-bottom: 3px;
    }

    .book-info small {
        font-size: 12px;
        color: #666;
    }

    .print-actions {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .selected-count {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .selected-count span {
        color: #8E24AA;
        font-size: 24px;
    }

    .btn-print {
        padding: 18px 40px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-print:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    .btn-print:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Print Styles */
    @media print {
        body * {
            visibility: hidden;
        }
        .qr-print-area, .qr-print-area * {
            visibility: visible;
        }
        .qr-print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }

    .qr-print-area {
        display: none;
    }

    .qr-print-area.active {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        padding: 40px;
    }

    .qr-item {
        text-align: center;
        page-break-inside: avoid;
        border: 2px dashed #e0e0e0;
        padding: 20px;
        border-radius: 15px;
    }

    .qr-item img {
        width: 200px;
        height: 200px;
        margin: 0 auto 15px;
        display: block;
    }

    .qr-item .book-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .qr-item .book-code {
        font-size: 14px;
        font-family: 'Courier New', monospace;
        color: #8E24AA;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .qr-item .book-author {
        font-size: 12px;
        color: #666;
    }

    @media (max-width: 768px) {
        .books-list {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="print-page">
    <div class="container">
        
        <div class="page-header">
            <div class="page-icon">
                <i class="fas fa-print"></i>
            </div>
            <h1>Imprimer QR Codes</h1>
            <p style="color: #666; font-size: 15px;">Sélectionnez les livres dont vous voulez imprimer les QR Codes</p>
        </div>

        <div class="controls">
            <div class="control-group">
                <label class="control-label">
                    <i class="fas fa-search"></i>
                    Rechercher un livre
                </label>
                <input 
                    type="text" 
                    id="searchInput" 
                    class="search-input" 
                    placeholder="Titre, auteur, ISBN ou code QR..."
                    onkeyup="filterBooks()"
                >
            </div>
        </div>

        <div class="books-selection">
            <div class="selection-header">
                <h3>Livres disponibles ({{ $books->count() }})</h3>
                <button onclick="toggleSelectAll()" class="select-all-btn" id="selectAllBtn">
                    <i class="fas fa-check-square"></i>
                    Tout sélectionner
                </button>
            </div>

            <div class="books-list" id="booksList">
                @foreach($books as $book)
                    <label class="book-checkbox" data-search="{{ strtolower($book->title . ' ' . $book->author . ' ' . $book->isbn . ' ' . $book->qr_code) }}">
                        <input 
                            type="checkbox" 
                            class="book-select" 
                            value="{{ $book->id }}"
                            data-title="{{ $book->title }}"
                            data-author="{{ $book->author }}"
                            data-qr="{{ $book->qr_code }}"
                            onchange="updateCount()"
                        >
                        <div class="book-info">
                            <strong>{{ $book->title }}</strong>
                            <small>{{ $book->author }} • {{ $book->qr_code }}</small>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="print-actions">
            <div class="selected-count">
                <span id="selectedCount">0</span> livre(s) sélectionné(s)
            </div>
            <button onclick="printQRCodes()" class="btn-print" id="printBtn" disabled>
                <i class="fas fa-print"></i>
                Imprimer les QR Codes
            </button>
        </div>

    </div>
</div>

<!-- Zone d'impression cachée -->
<div class="qr-print-area" id="printArea"></div>
@endsection

@section('scripts')
<script>
    let allSelected = false;

    function filterBooks() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const bookItems = document.querySelectorAll('.book-checkbox');
        
        bookItems.forEach(item => {
            const searchData = item.getAttribute('data-search');
            if (searchData.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('.book-select');
        const visibleCheckboxes = Array.from(checkboxes).filter(cb => 
            cb.closest('.book-checkbox').style.display !== 'none'
        );
        
        allSelected = !allSelected;
        visibleCheckboxes.forEach(cb => cb.checked = allSelected);
        
        document.getElementById('selectAllBtn').innerHTML = allSelected 
            ? '<i class="fas fa-times"></i> Tout désélectionner'
            : '<i class="fas fa-check-square"></i> Tout sélectionner';
        
        updateCount();
    }

    function updateCount() {
        const selected = document.querySelectorAll('.book-select:checked').length;
        document.getElementById('selectedCount').textContent = selected;
        document.getElementById('printBtn').disabled = selected === 0;
        
        // Mettre à jour l'apparence des cartes sélectionnées
        document.querySelectorAll('.book-checkbox').forEach(label => {
            const checkbox = label.querySelector('input[type="checkbox"]');
            if (checkbox.checked) {
                label.classList.add('selected');
            } else {
                label.classList.remove('selected');
            }
        });
    }

    function printQRCodes() {
        const selected = document.querySelectorAll('.book-select:checked');
        if (selected.length === 0) {
            alert('Veuillez sélectionner au moins un livre');
            return;
        }

        const printArea = document.getElementById('printArea');
        printArea.innerHTML = '';
        
        selected.forEach(checkbox => {
            const qrCode = checkbox.dataset.qr;
            const title = checkbox.dataset.title;
            const author = checkbox.dataset.author;
            
            const qrItem = document.createElement('div');
            qrItem.className = 'qr-item';
            qrItem.innerHTML = `
                <img src="/qrcodes/${qrCode}.svg" alt="${qrCode}">
                <div class="book-title">${title}</div>
                <div class="book-code">${qrCode}</div>
                <div class="book-author">${author}</div>
            `;
            printArea.appendChild(qrItem);
        });
        
        printArea.classList.add('active');
        
        setTimeout(() => {
            window.print();
            printArea.classList.remove('active');
        }, 500);
    }

    // Initialiser le compteur au chargement
    updateCount();
</script>
@endsection