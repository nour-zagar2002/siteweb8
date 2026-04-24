@extends('layouts.app')

@section('title', 'Paramètres Système')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .settings-page {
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

    .settings-container {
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
        background: linear-gradient(135deg, #E53935, #EF5350);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(229, 57, 53, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #E53935, #EF5350);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .page-header p {
        color: #666;
        font-size: 15px;
    }

    .settings-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 25px;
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
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .section-title i {
        color: #E53935;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .form-label i {
        color: #E53935;
        margin-right: 6px;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #E53935;
        box-shadow: 0 0 0 4px rgba(229, 57, 53, 0.1);
    }

    .form-hint {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
    }

    .setting-item {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .setting-info h4 {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .setting-info p {
        font-size: 13px;
        color: #666;
        margin: 0;
    }

    .setting-value {
        font-size: 24px;
        font-weight: 900;
        color: #E53935;
        background: white;
        padding: 10px 20px;
        border-radius: 10px;
        min-width: 100px;
        text-align: center;
    }

    .error-message {
        color: #E53935;
        font-size: 13px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
    }

    .btn-submit {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #E53935, #EF5350);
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
        box-shadow: 0 8px 20px rgba(229, 57, 53, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(229, 57, 53, 0.4);
    }

    .info-box {
        background: #E3F2FD;
        border-left: 4px solid #1E88E5;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .info-box p {
        color: #1565C0;
        font-size: 14px;
        margin: 0;
        font-weight: 500;
    }

    .info-box i {
        margin-right: 8px;
    }
</style>
@endsection

@section('content')
<div class="settings-page">
    <div class="container">
        <div class="settings-container">
            
            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour au Dashboard
            </a>

            <div class="page-header">
                <div class="page-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h1>Paramètres Système</h1>
                <p>Configurez les paramètres de la bibliothèque</p>
            </div>

            <div class="info-box">
                <p>
                    <i class="fas fa-info-circle"></i>
                    Ces paramètres s'appliquent à l'ensemble du système de gestion de la bibliothèque.
                </p>
            </div>

            <div class="settings-section">
                <div class="section-title">
                    <i class="fas fa-chart-bar"></i>
                    Paramètres Actuels
                </div>

                <div class="setting-item">
                    <div class="setting-info">
                        <h4><i class="fas fa-calendar"></i> Durée d'emprunt</h4>
                        <p>Nombre de jours avant la date de retour obligatoire</p>
                    </div>
                    <div class="setting-value">{{ $settings['borrow_duration'] }} jours</div>
                </div>

                <div class="setting-item">
                    <div class="setting-info">
                        <h4><i class="fas fa-books"></i> Limite de livres</h4>
                        <p>Nombre maximum de livres qu'un étudiant peut emprunter simultanément</p>
                    </div>
                    <div class="setting-value">{{ $settings['max_books_per_student'] }} livres</div>
                </div>

                <div class="setting-item">
                    <div class="setting-info">
                        <h4><i class="fas fa-envelope"></i> Email de la bibliothèque</h4>
                        <p>Adresse email de contact pour les notifications</p>
                    </div>
                    <div class="setting-value" style="font-size: 14px; min-width: auto;">{{ $settings['library_email'] }}</div>
                </div>
            </div>

            <div class="settings-section">
                <div class="section-title">
                    <i class="fas fa-edit"></i>
                    Modifier les Paramètres
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i>
                            Durée d'emprunt (en jours)
                        </label>
                        <input 
                            type="number" 
                            name="borrow_duration" 
                            class="form-input" 
                            min="1" 
                            max="90"
                            value="{{ old('borrow_duration', $settings['borrow_duration']) }}"
                            required
                        >
                        <div class="form-hint">Entre 1 et 90 jours. Recommandé : 14 ou 21 jours</div>
                        @error('borrow_duration')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-books"></i>
                            Nombre maximum de livres par étudiant
                        </label>
                        <input 
                            type="number" 
                            name="max_books_per_student" 
                            class="form-input" 
                            min="1" 
                            max="10"
                            value="{{ old('max_books_per_student', $settings['max_books_per_student']) }}"
                            required
                        >
                        <div class="form-hint">Entre 1 et 10 livres. Recommandé : 3 livres</div>
                        @error('max_books_per_student')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email de la bibliothèque
                        </label>
                        <input 
                            type="email" 
                            name="library_email" 
                            class="form-input" 
                            placeholder="library@isimg.tn"
                            value="{{ old('library_email', $settings['library_email']) }}"
                            required
                        >
                        <div class="form-hint">Cet email sera utilisé pour les notifications automatiques</div>
                        @error('library_email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i>
                        Enregistrer les Modifications
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection