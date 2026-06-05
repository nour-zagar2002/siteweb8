@extends('layouts.app')

@section('title', 'Scanner un Livre')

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
        color: #1E88E5;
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
        background: rgba(30, 136, 229, 0.9);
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
    }

    .btn-start-camera:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(30, 136, 229, 0.4);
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
        border-color: #1E88E5;
        box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
    }

    .btn-manual-scan {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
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
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
    }

    .btn-manual-scan:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    .result-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-request-borrow,
    .btn-search-again {
        width: 100%;
        padding: 13px 16px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        text-decoration: none;
    }

    .btn-request-borrow {
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 8px 18px rgba(30, 136, 229, 0.25);
    }

    .btn-request-borrow:hover,
    .btn-search-again:hover {
        transform: translateY(-2px);
    }

    .btn-request-borrow:disabled {
        background: #e0e0e0;
        color: #888;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .btn-search-again {
        background: #f5f5f5;
        color: #555;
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

    .info-message {
        background: #E3F2FD;
        border-left: 4px solid #1E88E5;
        padding: 15px 20px;
        border-radius: 10px;
        margin-top: 20px;
    }

    .info-message p {
        color: #1565C0;
        font-size: 14px;
        margin: 0;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .scan-methods {
            grid-template-columns: 1fr;
        }

        .result-actions {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="scan-page">
    <div class="container">
        <div class="scan-container">
            
            <a href="{{ route('student.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour au Dashboard
            </a>

            <div class="page-header">
                <div class="page-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <h1>Scanner un QR Code</h1>
                <p>Vérifiez la disponibilité d'un livre</p>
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

                <div class="result-actions">
                    <button type="button" class="btn-search-again" onclick="resetScanResult()">
                        <i class="fas fa-search"></i>
                        Rechercher un autre livre
                    </button>
                    <form id="borrowRequestForm" method="POST">
                        @csrf
                        <button type="submit" class="btn-request-borrow" id="borrowRequestButton">
                            <i class="fas fa-paper-plane"></i>
                            Demander l'emprunt
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrCode;

    document.getElementById('btnStartCamera').addEventListener('click', async function() {
        html5QrCode = new Html5Qrcode("reader");
        
        try {
            await html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 20,
                    qrbox: { width: 300, height: 300 }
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
        } catch (error) {
            alert('Impossible d\'accéder à la caméra. Utilisez la saisie manuelle.');
            console.error(error);
        }
    });

    document.getElementById('btnStopCamera').addEventListener('click', async function() {
        if (html5QrCode) {
            await html5QrCode.stop();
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
            const response = await fetch('{{ route("student.scan.process") }}', {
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
        const borrowForm = document.getElementById('borrowRequestForm');
        const borrowButton = document.getElementById('borrowRequestButton');

        if (available) {
            icon.innerHTML = '<i class="fas fa-check"></i>';
            icon.classList.remove('unavailable');
            title.textContent = 'Livre Disponible';
            subtitle.textContent = book.title;
            borrowButton.disabled = false;
        } else {
            icon.innerHTML = '<i class="fas fa-times"></i>';
            icon.classList.add('unavailable');
            title.textContent = 'Livre Non Disponible';
            subtitle.textContent = book.title;
            borrowButton.disabled = true;
        }

        borrowForm.action = `{{ url('/student/borrow-requests') }}/${book.id}`;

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
                <span class="detail-label">Code QR</span>
                <span class="detail-value" style="font-family: monospace; color: #8E24AA;">${book.qr_code}</span>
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

        container.classList.add('show');
    }

    function resetScanResult() {
        document.getElementById('resultContainer').classList.remove('show');
        document.getElementById('manualCode').value = '';
        document.getElementById('manualCode').focus();
    }
</script>
@endsection
