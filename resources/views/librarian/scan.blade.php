@extends('layouts.app')

@section('title', 'Scanner QR Code')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .scan-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .scan-container {
        max-width: 900px;
        margin: 0 auto;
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

    .page-header p {
        color: #666;
        font-size: 15px;
    }

    .scan-methods {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .method-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .method-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .method-card h3 {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .method-card h3 i {
        color: #8E24AA;
    }

    .camera-container {
        background: #1a1a1a;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 20px;
        position: relative;
        min-height: 400px;
    }

    #reader {
        width: 100% !important;
        border: none !important;
    }

    .camera-status {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(142, 36, 170, 0.9);
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 14px;
        z-index: 10;
    }

    .btn-start-camera, .btn-stop-camera {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-start-camera {
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
    }

    .btn-start-camera:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    .btn-stop-camera {
        background: #f5f5f5;
        color: #666;
        display: none;
    }

    .btn-stop-camera:hover {
        background: #e0e0e0;
    }

    .manual-input {
        margin-top: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #8E24AA;
        box-shadow: 0 0 0 4px rgba(142, 36, 170, 0.1);
    }

    .btn-manual-scan {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
    }

    .btn-manual-scan:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(30, 136, 229, 0.4);
    }

    .result-container {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-top: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        display: none;
    }

    .result-container.show {
        display: block;
        animation: slideUp 0.4s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .result-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .result-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #43A047, #66BB6A);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 30px;
    }

    .result-icon.unavailable {
        background: linear-gradient(135deg, #E53935, #EF5350);
    }

    .result-title {
        font-size: 24px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .result-subtitle {
        font-size: 14px;
        color: #666;
    }

    .book-details {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 700;
        color: #666;
        font-size: 14px;
    }

    .detail-value {
        font-weight: 600;
        color: #1a1a1a;
        font-size: 14px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-available {
        background: #E8F5E9;
        color: #43A047;
    }

    .status-unavailable {
        background: #FFEBEE;
        color: #E53935;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
    }

    .btn-action {
        flex: 1;
        padding: 15px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-borrow {
        background: linear-gradient(135deg, #43A047, #66BB6A);
        color: white;
        box-shadow: 0 8px 20px rgba(67, 160, 71, 0.3);
    }

    .btn-borrow:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(67, 160, 71, 0.4);
    }

    .btn-cancel {
        background: #f5f5f5;
        color: #666;
    }

    .btn-cancel:hover {
        background: #e0e0e0;
    }

    @media (max-width: 768px) {
        .scan-methods {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="scan-page">
    <div class="container">
        <div class="scan-container">

            <a href="{{ route('librarian.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour au Dashboard
            </a>

            <style>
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
            </style>
            
            <div class="page-header">
                <div class="page-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <h1>Scanner un QR Code</h1>
                <p>Scannez le QR Code du livre pour emprunter ou retourner</p>
            </div>

            <div class="scan-methods">
                
                <div class="method-card">
                    <h3>
                        <i class="fas fa-camera"></i>
                        Scanner avec Caméra
                    </h3>
                    
                    <div class="camera-container">
                        <div id="reader"></div>
                        <div class="camera-status" id="cameraStatus">Caméra désactivée</div>
                    </div>

                    <button id="btnStartCamera" class="btn-start-camera">
                        <i class="fas fa-video"></i>
                        Activer la Caméra
                    </button>
                    <button id="btnStopCamera" class="btn-stop-camera">
                        <i class="fas fa-stop"></i>
                        Arrêter la Caméra
                    </button>
                </div>

                <div class="method-card">
                    <h3>
                        <i class="fas fa-keyboard"></i>
                        Saisie Manuelle
                    </h3>
                    
                    <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
                        Si vous n'avez pas de caméra, entrez le code manuellement
                    </p>

                    <form id="manualScanForm">
                        <div class="form-group">
                            <label class="form-label">Code QR du Livre</label>
                            <input 
                                type="text" 
                                id="manualCode" 
                                class="form-input" 
                                placeholder="Ex: BOOK-ABC123XYZ"
                                required
                            >
                        </div>
                        <button type="submit" class="btn-manual-scan">
                            <i class="fas fa-search"></i>
                            Rechercher le Livre
                        </button>
                    </form>
                </div>
            </div>

            <div class="result-container" id="resultContainer">
                <div class="result-header">
                    <div class="result-icon" id="resultIcon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h2 class="result-title" id="resultTitle">Livre Trouvé !</h2>
                    <p class="result-subtitle" id="resultSubtitle">Détails du livre scanné</p>
                </div>

                <div class="book-details" id="bookDetails"></div>

                <div class="action-buttons" id="actionButtons"></div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Emprunt -->
<div id="borrowModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 40px; border-radius: 20px; max-width: 500px; width: 90%;">
        <h3 style="margin-bottom: 20px; font-size: 24px; font-weight: 800; text-align: center;">Emprunter ce Livre</h3>
        
        <form id="borrowForm">
            <input type="hidden" id="borrowBookId" name="book_id">
            
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-user"></i>
                    Numéro d'Inscription Étudiant
                </label>
                <input 
                    type="text" 
                    id="studentNumber" 
                    name="student_number" 
                    class="form-input" 
                    placeholder="Ex: 2024001"
                    required
                >
            </div>

            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="button" onclick="closeBorrowModal()" class="btn-action btn-cancel">
                    <i class="fas fa-times"></i>
                    Annuler
                </button>
                <button type="submit" class="btn-action btn-borrow">
                    <i class="fas fa-check"></i>
                    Confirmer Emprunt
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrCode;
    let scanning = false;

    document.getElementById('btnStartCamera').addEventListener('click', async function() {
        html5QrCode = new Html5Qrcode("reader");
        
        try {
            await html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                (decodedText) => {
                    document.getElementById('cameraStatus').textContent = '✅ QR Code détecté !';
                    html5QrCode.stop();
                    document.getElementById('btnStartCamera').style.display = 'flex';
                    document.getElementById('btnStopCamera').style.display = 'none';
                    processQRCode(decodedText);
                },
                (error) => {
                    // Continue scanning
                }
            );
            
            document.getElementById('cameraStatus').textContent = '📷 Caméra active - Scannez le QR Code';
            document.getElementById('btnStartCamera').style.display = 'none';
            document.getElementById('btnStopCamera').style.display = 'flex';
            scanning = true;
        } catch (error) {
            alert('Impossible d\'accéder à la caméra. Utilisez la saisie manuelle.');
            console.error(error);
        }
    });

    document.getElementById('btnStopCamera').addEventListener('click', async function() {
        if (html5QrCode) {
            await html5QrCode.stop();
            scanning = false;
            document.getElementById('cameraStatus').textContent = 'Caméra désactivée';
            document.getElementById('btnStartCamera').style.display = 'flex';
            document.getElementById('btnStopCamera').style.display = 'none';
        }
    });

    document.getElementById('manualScanForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const code = document.getElementById('manualCode').value.trim();
        if (code) {
            processQRCode(code);
        }
    });

    async function processQRCode(qrCode) {
        try {
            const response = await fetch('{{ route("librarian.scan.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ qr_code: qrCode })
            });

            const data = await response.json();

            if (data.success) {
                displayBookResult(data.book, data.available);
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            console.error(error);
            alert('Erreur de connexion au serveur');
        }
    }

    function displayBookResult(book, available) {
        const container = document.getElementById('resultContainer');
        const icon = document.getElementById('resultIcon');
        const title = document.getElementById('resultTitle');
        const subtitle = document.getElementById('resultSubtitle');
        const details = document.getElementById('bookDetails');
        const actions = document.getElementById('actionButtons');

        if (available) {
            icon.innerHTML = '<i class="fas fa-check"></i>';
            icon.classList.remove('unavailable');
            title.textContent = 'Livre Disponible';
            subtitle.textContent = book.title;
        } else {
            icon.innerHTML = '<i class="fas fa-times"></i>';
            icon.classList.add('unavailable');
            title.textContent = 'Livre Non Disponible';
            subtitle.textContent = book.title;
        }

        details.innerHTML = `
            <div class="detail-row">
                <span class="detail-label">Titre</span>
                <span class="detail-value">${book.title}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Auteur</span>
                <span class="detail-value">${book.author}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Catégorie</span>
                <span class="detail-value">${book.category}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Disponibilité</span>
                <span class="detail-value">
                    <span class="status-badge ${available ? 'status-available' : 'status-unavailable'}">
                        ${book.available}/${book.quantity} disponible(s)
                    </span>
                </span>
            </div>
        `;

        if (available) {
            actions.innerHTML = `
                <button onclick="openBorrowModal(${book.id})" class="btn-action btn-borrow">
                    <i class="fas fa-hand-holding"></i>
                    Emprunter ce Livre
                </button>
                <button onclick="hideResult()" class="btn-action btn-cancel">
                    <i class="fas fa-times"></i>
                    Annuler
                </button>
            `;
        } else {
            actions.innerHTML = `
                <button onclick="hideResult()" class="btn-action btn-cancel">
                    <i class="fas fa-times"></i>
                    Fermer
                </button>
            `;
        }

        container.classList.add('show');
    }

    function hideResult() {
        document.getElementById('resultContainer').classList.remove('show');
    }

    function openBorrowModal(bookId) {
        document.getElementById('borrowBookId').value = bookId;
        document.getElementById('borrowModal').style.display = 'flex';
    }

    function closeBorrowModal() {
        document.getElementById('borrowModal').style.display = 'none';
    }

    document.getElementById('borrowForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData();
        formData.append('book_id', document.getElementById('borrowBookId').value);
        formData.append('student_number', document.getElementById('studentNumber').value);

        try {
            const response = await fetch('{{ route("librarian.borrows.create") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                alert('✅ Emprunt enregistré avec succès !');
                closeBorrowModal();
                hideResult();
                document.getElementById('studentNumber').value = '';
                document.getElementById('manualCode').value = '';
            } else {
                alert('❌ ' + data.message);
            }
        } catch (error) {
            console.error(error);
            alert('Erreur de connexion au serveur');
        }
    });
</script>
@endsection