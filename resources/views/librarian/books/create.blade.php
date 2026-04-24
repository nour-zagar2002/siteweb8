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

    .image-preview {
        margin-top: 15px;
        border-radius: 12px;
        overflow: hidden;
        max-width: 300px;
        display: none;
    }

    .image-preview img {
        width: 100%;
        height: auto;
        display: block;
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
        <a href="{{ route('librarian.books') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour à la liste des livres
        </a>

        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-book-medical"></i>
                </div>
                <h1>Ajouter un Nouveau Livre</h1>
                <p>Remplissez tous les champs pour ajouter un livre</p>
            </div>

            <form action="{{ route('librarian.books.store') }}" method="POST" enctype="multipart/form-data">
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
                            <option value="Informatique" {{ old('category') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                            <option value="Programmation" {{ old('category') == 'Programmation' ? 'selected' : '' }}>Programmation</option>
                            <option value="Bases de données" {{ old('category') == 'Bases de données' ? 'selected' : '' }}>Bases de données</option>
                            <option value="Intelligence artificielle" {{ old('category') == 'Intelligence artificielle' ? 'selected' : '' }}>Intelligence artificielle</option>
                            <option value="Réseaux" {{ old('category') == 'Réseaux' ? 'selected' : '' }}>Réseaux</option>
                            <option value="Sécurité informatique" {{ old('category') == 'Sécurité informatique' ? 'selected' : '' }}>Sécurité informatique</option>
                            <option value="Développement Web" {{ old('category') == 'Développement Web' ? 'selected' : '' }}>Développement Web</option>
                            <option value="Multimédia" {{ old('category') == 'Multimédia' ? 'selected' : '' }}>Multimédia</option>
                            <option value="Mathématiques" {{ old('category') == 'Mathématiques' ? 'selected' : '' }}>Mathématiques</option>
                            <option value="Physique" {{ old('category') == 'Physique' ? 'selected' : '' }}>Physique</option>
                            <option value="Projets & Mémoires" {{ old('category') == 'Projets & Mémoires' ? 'selected' : '' }}>Projets & Mémoires</option>
                            <option value="Autre" {{ old('category') == 'Autre' ? 'selected' : '' }}>Autre</option>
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

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image"></i>
                        Photo du Livre (Optionnel)
                    </label>
                    <input 
                        type="file" 
                        name="image" 
                        id="imageInput"
                        class="form-input" 
                        accept="image/*"
                        onchange="previewImage(event)"
                    >
                    <p style="font-size: 12px; color: #999; margin-top: 8px;">
                        Formats acceptés : JPG, PNG, JPEG (Max 2MB)
                    </p>
                    @error('image')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="image-preview" id="imagePreview">
                        <img id="previewImg" src="" alt="Aperçu">
                    </div>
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

@section('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection