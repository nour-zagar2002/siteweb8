@extends('layouts.app')

@section('title', 'Inscription')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    .auth-page {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
        background: linear-gradient(165deg, #FFF5F5 0%, #FFFFFF 50%, #F0F9FF 100%);
        position: relative;
        overflow: hidden;
    }

    .auth-shape {
        position: absolute;
        border-radius: 50%;
        opacity: 0.06;
    }

    .auth-shape-1 {
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
        top: -200px;
        right: -100px;
    }

    .auth-shape-2 {
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, var(--primary-blue), #42A5F5);
        bottom: -150px;
        left: -100px;
    }

    .auth-container {
        max-width: 520px;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    .auth-card {
        background: white;
        border-radius: 30px;
        padding: 50px 45px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
        animation: slideUp 0.6s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .auth-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .auth-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        color: white;
        box-shadow: 0 10px 30px rgba(229, 57, 53, 0.3);
    }

    .auth-title {
        font-size: 32px;
        font-weight: 900;
        color: var(--dark-text);
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }

    .auth-subtitle {
        font-size: 15px;
        color: var(--gray-text);
        font-weight: 500;
    }

    .info-box {
        background: linear-gradient(135deg, #E5F3FF, #FFF9E5);
        border-left: 4px solid var(--primary-blue);
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .info-box p {
        color: #1565C0;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
        font-weight: 500;
    }

    .info-box i {
        color: var(--primary-blue);
        margin-right: 8px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--dark-text);
        margin-bottom: 10px;
    }

    .form-label i {
        color: var(--primary-red);
        margin-right: 6px;
    }

    .input-wrapper {
        position: relative;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        padding-left: 50px;
        background: var(--light-gray);
        border: 2px solid transparent;
        border-radius: 12px;
        color: var(--dark-text);
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
        font-family: 'Outfit', sans-serif;
    }

    .form-input:focus {
        border-color: var(--primary-red);
        background: white;
        box-shadow: 0 0 0 4px rgba(229, 57, 53, 0.1);
    }

    .form-input.error {
        border-color: var(--primary-red);
        background: #FFEBEE;
    }

    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-text);
        font-size: 16px;
    }

    .form-input:focus ~ .input-icon {
        color: var(--primary-red);
    }

    .password-toggle {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: var(--gray-text);
        transition: color 0.3s ease;
        font-size: 16px;
    }

    .password-toggle:hover {
        color: var(--primary-red);
    }

    .error-message {
        color: var(--primary-red);
        font-size: 13px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
    }

    .submit-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, var(--primary-red), var(--primary-orange));
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 8px 25px rgba(229, 57, 53, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(229, 57, 53, 0.4);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    .auth-footer {
        text-align: center;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid var(--border-color);
    }

    .auth-footer p {
        color: var(--gray-text);
        font-size: 14px;
        font-weight: 500;
    }

    .auth-footer a {
        color: var(--primary-red);
        text-decoration: none;
        font-weight: 700;
        transition: color 0.3s ease;
    }

    .auth-footer a:hover {
        color: var(--primary-orange);
    }

    @media (max-width: 768px) {
        .auth-card {
            padding: 40px 30px;
        }

        .auth-title {
            font-size: 28px;
        }
    }
</style>
@endsection

@section('content')
<div class="auth-page">
    <div class="auth-shape auth-shape-1"></div>
    <div class="auth-shape auth-shape-2"></div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2 class="auth-title">Créer un compte</h2>
                <p class="auth-subtitle">Rejoignez la communauté ISIMG QRBooks</p>
            </div>

            <div class="info-box">
                <p>
                    <i class="fas fa-info-circle"></i>
                    L'inscription est réservée aux étudiants officiellement inscrits à l'ISIMG. 
                    Votre numéro sera vérifié automatiquement.
                </p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" id="registerForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="student_number">
                        <i class="fas fa-id-card"></i>
                        Numéro d'inscription
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            id="student_number" 
                            name="student_number" 
                            class="form-input @error('student_number') error @enderror" 
                            placeholder="Ex: 2024001"
                            value="{{ old('student_number') }}"
                            required
                        >
                        <i class="fas fa-hashtag input-icon"></i>
                    </div>
                    @error('student_number')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">
                        <i class="fas fa-envelope"></i>
                        Email universitaire
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input @error('email') error @enderror" 
                            placeholder="votre.nom@isimg.tn"
                            value="{{ old('email') }}"
                            required
                        >
                        <i class="fas fa-at input-icon"></i>
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock"></i>
                        Mot de passe
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input @error('password') error @enderror" 
                            placeholder="Minimum 8 caractères"
                            required
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        <i class="fas fa-lock"></i>
                        Confirmer le mot de passe
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            placeholder="Retapez votre mot de passe"
                            required
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <i class="fas fa-eye password-toggle" id="togglePasswordConfirm"></i>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-rocket"></i>
                    <span>Créer mon compte</span>
                </button>
            </form>

            <div class="auth-footer">
                <p>
                    Vous avez déjà un compte ? 
                    <a href="{{ route('login') }}">Connectez-vous ici</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirm = document.getElementById('password_confirmation');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    togglePasswordConfirm.addEventListener('click', function() {
        const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirm.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    const form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        const pwd = password.value;
        const pwdConfirm = passwordConfirm.value;

        if (pwd !== pwdConfirm) {
            e.preventDefault();
            alert('Les mots de passe ne correspondent pas !');
            return false;
        }

        if (pwd.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caractères !');
            return false;
        }
    });
</script>
@endsection