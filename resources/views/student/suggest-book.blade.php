@extends('layouts.app')

@section('title', 'Proposer un Livre')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .suggest-page {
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
        color: #8E24AA;
    }

    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    }

    .form-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .form-icon {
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

    .form-header h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #666;
        font-size: 15px;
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
        color: #8E24AA;
        margin-right: 6px;
    }

    .form-label .required {
        color: #E53935;
        margin-left: 3px;
    }

    .form-input, .form-textarea, .form-select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        font-family: 'Outfit', sans-serif;
    }

    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #8E24AA;
        box-shadow: 0 0 0 4px rgba(142, 36, 170, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-hint {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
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

    .form-buttons {
        display: flex;
        gap: 15px;
        margin-top: 40px;
    }

    .btn {
        flex: 1;
        padding: 16px;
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
        text-decoration: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
        color: white;
        box-shadow: 0 8px 20px rgba(142, 36, 170, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(142, 36, 170, 0.4);
    }

    .btn-cancel {
        background: #f5f5f5;
        color: #666;
    }

    .btn-cancel:hover {
        background: #e0e0e0;
    }

    .info-box {
        background: #F3E5F5;
        border-left: 4px solid #8E24AA;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .info-box h3 {
        font-size: 16px;
        font-weight: 700;
        color: #8E24AA;
        margin-bottom: 10px;
    }

    .info-box ul {
        margin: 0;
        padding-left: 20px;
    }

    .info-box li {
        color: #666;
        font-size: 14px;
        margin-bottom: 5px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        .form-buttons {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<div class="suggest-page">
    <div class="container">
        
        <a href="{{ route('student.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour au Dashboard
        </a>

        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h1>Proposer un Livre</h1>
                <p>Suggérez un livre que vous aimeriez voir dans notre bibliothèque</p>
            </div>

            <div class="info-box">
                <h3><i class="fas fa-info-circle"></i> Comment ça marche ?</h3>
                <ul>
                    <li>Remplissez le formulaire avec les informations du livre</li>
                    <li>Le bibliothécaire examinera votre proposition</li>
                    <li>Vous serez notifié de la décision (approuvé ou rejeté)</li>
                    <li>Suivez vos propositions dans "Mes Propositions"</li>
                </ul>
            </div>

            <form action="{{ route('student.suggest-book.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-book"></i>
                        Titre du Livre<span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-input" 
                        placeholder="Ex: Clean Code"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Auteur<span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="author" 
                            class="form-input" 
                            placeholder="Ex: Robert C. Martin"
                            value="{{ old('author') }}"
                            required
                        >
                        @error('author')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-barcode"></i>
                            ISBN (optionnel)
                        </label>
                        <input 
                            type="text" 
                            name="isbn" 
                            class="form-input" 
                            placeholder="Ex: 978-0132350884"
                            value="{{ old('isbn') }}"
                        >
                        <div class="form-hint">Si vous le connaissez</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tag"></i>
                        Catégorie (optionnel)
                    </label>
                    <select name="category" class="form-select">
                        <option value="">-- Sélectionnez une catégorie --</option>
                        <option value="Informatique" {{ old('category') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                        <option value="Programmation" {{ old('category') == 'Programmation' ? 'selected' : '' }}>Programmation</option>
                        <option value="Bases de données" {{ old('category') == 'Bases de données' ? 'selected' : '' }}>Bases de données</option>
                        <option value="Intelligence artificielle" {{ old('category') == 'Intelligence artificielle' ? 'selected' : '' }}>Intelligence artificielle</option>
                        <option value="Réseaux" {{ old('category') == 'Réseaux' ? 'selected' : '' }}>Réseaux</option>
                        <option value="Sécurité informatique" {{ old('category') == 'Sécurité informatique' ? 'selected' : '' }}>Sécurité informatique</option>
                        <option value="Développement Web" {{ old('category') == 'Développement Web' ? 'selected' : '' }}>Développement Web</option>
                        <option value="Autre" {{ old('category') == 'Autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        Description (optionnel)
                    </label>
                    <textarea 
                        name="description" 
                        class="form-textarea"
                        placeholder="Brève description du livre..."
                    >{{ old('description') }}</textarea>
                    <div class="form-hint">Résumé du contenu du livre</div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-comment"></i>
                        Pourquoi ce livre ?<span class="required">*</span>
                    </label>
                    <textarea 
                        name="reason" 
                        class="form-textarea"
                        placeholder="Expliquez pourquoi ce livre serait utile pour les étudiants..."
                        required
                    >{{ old('reason') }}</textarea>
                    <div class="form-hint">Dites-nous pourquoi ce livre devrait être dans notre bibliothèque</div>
                    @error('reason')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-buttons">
                    <a href="{{ route('student.dashboard') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Envoyer la Proposition
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection