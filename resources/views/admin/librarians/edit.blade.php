@extends('layouts.app')

@section('title', 'Modifier un Bibliothécaire')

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

    .form-container {
        max-width: 700px;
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
        background: linear-gradient(135deg, #1E88E5, #42A5F5);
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
        color: #1E88E5;
        margin-right: 6px;
    }

    .form-label .required {
        color: #E53935;
        margin-left: 3px;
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

    .info-box {
        background: #E3F2FD;
        border-left: 4px solid #1E88E5;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 30px;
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
<div class="edit-page">
    <div class="container">
        
        <a href="{{ route('admin.librarians') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour à la liste
        </a>

        <div class="form-container">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <h1>Modifier un Bibliothécaire</h1>
                <p>Mettez à jour les informations</p>
            </div>

            <div class="info-box">
                <p>
                    <i class="fas fa-info-circle"></i>
                    Laissez les champs de mot de passe vides pour ne pas le modifier.
                </p>
            </div>

            <form action="{{ route('admin.librarians.update', $librarian) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Nom complet<span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-input" 
                        placeholder="Ex: Ahmed Ben Ali"
                        value="{{ old('name', $librarian->name) }}"
                        required
                    >
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email<span class="required">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="exemple@isimg.tn"
                        value="{{ old('email', $librarian->email) }}"
                        required
                    >
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Nouveau mot de passe (optionnel)
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Laisser vide pour ne pas changer"
                    >
                    @error('password')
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
                        name="password_confirmation" 
                        class="form-input" 
                        placeholder="Confirmer le nouveau mot de passe"
                    >
                </div>

                <div class="form-buttons">
                    <a href="{{ route('admin.librarians') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection