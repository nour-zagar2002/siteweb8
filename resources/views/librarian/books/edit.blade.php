@extends('layouts.app')

@section('title', 'Modifier un Livre')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .edit-page {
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        box-shadow: 0 10px 30px rgba(30, 136, 229, 0.3);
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
        color: #1E88E5;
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
        border-color: #1E88E5;
        box-shadow: 0 0 0 4px rgba(30, 136, 229, 0.1);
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
        color: white;
        box-shadow: 0 8px 20px rgba(30, 136, 229, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(30, 136, 229, 0.4);
    }

    .btn-cancel {
        background: #f5f5f5;
        color: #666;
    }

    .btn-cancel:hover {
        background: #e0e0e0;
    }

    .current-image {
        margin-top: 15px;
        border-radius: 12px;
        overflow: hidden;
        max-width: 300px;
    }

    .current-image img {
        width: 100%;
        height: auto;
        display: block;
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
<div class="edit-page">
    <div class="container">
        <a href="{{ route('librarian.books') }}" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: white; color: #666; border-radius: 12px; text-decoration: none; font-weight: 700; margin-bottom: 30px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
            <i class="fas fa-arrow-left"></i>
            Retour à la liste des livres
        </a>

        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h1>Modifier le Livre</h1>
                <p>{{ $book->title }}</p>
            </div>

            <form action="{{ route('librarian.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-book"></i>
                        Titre du Livre
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        class="form-input" 
                        value="{{ old('title', $book->title) }}"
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
                            value="{{ old('author', $book->author) }}"
                            required
                        >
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
                            value="{{ old('isbn', $book->isbn) }}"
                            required
                        >
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Catégorie
                        </label>
                        <select name="category" class="form-select" required>                            
                            @php
                                $categories = ['Informatique', 'Programmation', 'Bases de données', 'Intelligence artificielle', 'Réseaux', 'Autre'];
                            @endphp
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('category', $book->category) == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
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
                            value="{{ old('quantity', $book->quantity) }}"
                            min="1"
                            required
                        >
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
                            value="{{ old('publication_year', $book->publication_year) }}"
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
                            value="{{ old('publisher', $book->publisher) }}"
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
                    >{{ old('description', $book->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image"></i>
                        Nouvelle Photo (Optionnel)
                    </label>
                    
                    @if($book->image)
                        <div class="current-image">
                            <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Image actuelle :</p>
                            <img src="{{ asset($book->image) }}" alt="{{ $book->title }}">
                        </div>
                    @endif

                    <input 
                        type="file" 
                        name="image" 
                        id="imageInput"
                        class="form-input" 
                        accept="image/*"
                        onchange="previewImage(event)"
                        style="margin-top: 15px;"
                    >
                    <p style="font-size: 12px; color: #999; margin-top: 8px;">
                        Laissez vide pour conserver l'image actuelle
                    </p>
                    
                    <div class="image-preview" id="imagePreview">
                        <p style="font-size: 12px; color: #666; margin-bottom: 10px;">Nouvelle image :</p>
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
                        Enregistrer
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