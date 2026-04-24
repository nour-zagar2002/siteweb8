@extends('layouts.app')

@section('title', 'Ajouter un Livre')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .create-page {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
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
        background: linear-gradient(135deg, #43A047, #66BB6A);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(67, 160, 71, 0.3);
    }

    .form-header h1 {
        font-size: 32px;
        font-weight: 900;
        color: #1a1a1a;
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
        color: #43A047;
        margin-right: 6px;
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
        border-color: #43A047;
        box-shadow: 0 0 0 4px rgba(67, 160, 71, 0.1);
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
        background: linear-gradient(135deg, #43A047, #66BB6A);
        color: white;
        box-shadow: 0 8px 20px rgba(67, 160, 71, 0.3);
    }

    .btn-submit:hover {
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
<div class="create-page">
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-book-medical"></i>
                </div>
                <h1>Ajouter un Nouveau Livre</h1>
                <p>Remplissez tous les champs pour ajouter un livre à la bibliothèque</p>
            </div>

            <form action="{{ route('librarian.books.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-book"></i>
                        Titre du Livre
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-input" 
                        value="{{ old('title') }}"
                        placeholder="Ex: Laravel pour débutants"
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
                            Auteur
                        </label>
                        <input 
                            type="text" 
                            name="author" 
                            class="form-input" 
                            value="{{ old('author') }}"
                            placeholder="Ex: John Doe"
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
                            ISBN
                        </label>
                        <input 
                            type="text" 
                            name="isbn" 
                            class="form-input" 
                            value="{{ old('isbn') }}"
                            placeholder="Ex: 978-3-16-148410-0"
                            required
                        >
                        @error('isbn')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Catégorie
                        </label>
                        <select name="category" class="form-select" required>
                            <option value="">Choisir une catégorie</option>
                            <option value="Informatique">Informatique</option>
                            <option value="Mathématiques">Mathématiques</option>
                            <option value="Physique">Physique</option>
                            <option value="Chimie">Chimie</option>
                            <option value="Biologie">Biologie</option>
                            <option value="Sciences Humaines">Sciences Humaines</option>
                            <option value="Littérature">Littérature</option>
                            <option value="Histoire">Histoire</option>
                            <option value="Géographie">Géographie</option>
                            <option value="Économie">Économie</option>
                            <option value="Droit">Droit</option>
                            <option value="Autre">Autre</option>
                        </select>
                        @error('category')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-layer-group"></i>
                            Quantité
                        </label>
                        <input 
                            type="number" 
                            name="quantity" 
                            class="form-input" 
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            required
                        >
                        @error('quantity')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i>
                            Année de Publication
                        </label>
                        <input 
                            type="number" 
                            name="publication_year" 
                            class="form-input" 
                            value="{{ old('publication_year') }}"
                            placeholder="Ex: 2024"
                            min="1900"
                            max="{{ date('Y') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i>
                            Éditeur
                        </label>
                        <input 
                            type="text" 
                            name="publisher" 
                            class="form-input" 
                            value="{{ old('publisher') }}"
                            placeholder="Ex: Éditions Tech"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        Description
                    </label>
                    <textarea 
                        name="description" 
                        class="form-textarea"
                        placeholder="Brève description du livre..."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-buttons">
                    <a href="{{ route('librarian.books') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-check"></i>
                        Ajouter le Livre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection