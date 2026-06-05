@extends('layouts.app')

@section('title', 'Paramètres')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: var(--bg-primary);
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
        color: var(--gray-text);
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 30px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
    }

    .back-btn:hover {
        transform: translateX(-5px);
        color: var(--primary-green);
    }

    .settings-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .page-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
        border: 1px solid var(--border-color);
    }

    .page-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #43A047, #66BB6A);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(67, 160, 71, 0.3);
    }

    .page-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #43A047, #66BB6A);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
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
        color: #43A047;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .info-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 12px;
    }

    .info-label {
        font-size: 12px;
        font-weight: 700;
        color: #666;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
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

    .form-label i {
        color: #43A047;
        margin-right: 6px;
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
        border-color: #43A047;
        box-shadow: 0 0 0 4px rgba(67, 160, 71, 0.1);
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

    .success-message {
        background: #E8F5E9;
        border-left: 4px solid #43A047;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        color: #2E7D32;
        font-weight: 500;
    }

    .btn-submit {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #43A047, #66BB6A);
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
        box-shadow: 0 8px 20px rgba(67, 160, 71, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(67, 160, 71, 0.4);
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="settings-page">
    <div class="container">
        <div class="settings-container">
            
            <a href="{{ route('student.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour au Dashboard
            </a>

            <div class="page-header">
                <div class="page-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h1>Paramètres</h1>
                <p style="color: #666; font-size: 15px;">Gérez vos informations personnelles</p>
            </div>

            <div class="settings-section">
                <div class="section-title">
                    <i class="fas fa-user"></i>
                    Informations Personnelles
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nom Complet</div>
                        <div class="info-value">{{ Auth::user()->name }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ Auth::user()->email }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Numéro d'Inscription</div>
                        <div class="info-value">{{ Auth::user()->student_number ?? 'N/A' }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Programme</div>
                        <div class="info-value">{{ Auth::user()->program ?? 'N/A' }}</div>
                    </div>
                </div>

                <p style="color: #999; font-size: 13px; margin-top: 15px;">
                    <i class="fas fa-info-circle"></i> Pour modifier ces informations, contactez le bibliothécaire
                </p>
            </div>

            <div class="settings-section">
                <div class="section-title">
                    <i class="fas fa-lock"></i>
                    Changer le Mot de Passe
                </div>

                @if(session('success'))
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('student.settings.password') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-key"></i>
                            Mot de passe actuel
                        </label>
                        <input 
                            type="password" 
                            name="current_password" 
                            class="form-input" 
                            placeholder="••••••••"
                            required
                        >
                        @error('current_password')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Nouveau mot de passe
                        </label>
                        <input 
                            type="password" 
                            name="new_password" 
                            class="form-input" 
                            placeholder="Minimum 8 caractères"
                            required
                        >
                        @error('new_password')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-check-circle"></i>
                            Confirmer le nouveau mot de passe
                        </label>
                        <input 
                            type="password" 
                            name="new_password_confirmation" 
                            class="form-input" 
                            placeholder="Retapez votre nouveau mot de passe"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i>
                        Modifier le Mot de Passe
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection