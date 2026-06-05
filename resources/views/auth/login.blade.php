@extends('layouts.app')

@section('title', 'Connexion')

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
        max-width: 480px;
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
        margin-bottom: 40px;
    }

    .auth-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, var(--primary-blue), #42A5F5);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        color: white;
        box-shadow: 0 10px 30px rgba(100, 181, 246, 0.3);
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

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--dark-text);
        margin-bottom: 10px;
    }

    .form-label i {
        color: var(--primary-blue);
        margin-right: 6px;
    }

    .input-wrapper {
        position: relative;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        padding-left: 50px;
        padding-right: 60px;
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
        border-color: var(--primary-blue);
        background: white;
        box-shadow: 0 0 0 4px rgba(100, 181, 246, 0.1);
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
        color: var(--primary-blue);
    }

    .password-toggle {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: 0;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--gray-text);
        transition: color 0.3s ease;
        font-size: 16px;
        z-index: 2;
    }

    .password-toggle:hover,
    .password-toggle:focus {
        color: var(--primary-blue);
        outline: none;
    }

    .password-toggle .password-icon-hide,
    .password-toggle.is-visible .password-icon-show {
        display: none;
    }

    .password-toggle.is-visible .password-icon-hide {
        display: inline-flex;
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

    .form-options {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 30px;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .remember-me input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--primary-blue);
    }

    .remember-me label {
        font-size: 14px;
        color: var(--gray-text);
        cursor: pointer;
        font-weight: 500;
    }

    .submit-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, var(--primary-blue), #42A5F5);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 8px 25px rgba(100, 181, 246, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(100, 181, 246, 0.4);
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

        .form-options {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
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
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h2 class="auth-title">Connexion</h2>
                <p class="auth-subtitle">Accédez à votre espace ISIMG QRBooks</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" id="loginForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">
                        <i class="fas fa-envelope"></i>
                        Adresse email
                    </label>
                    <div class="input-wrapper">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input @error('email') error @enderror" 
                            placeholder="votre.email@isimg.tn"
                            value="{{ old('email') }}"
                            required
                            autofocus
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
                            placeholder="Votre mot de passe"
                            required
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="password"
                            aria-label="Afficher le mot de passe"
                        >
                            <span class="password-icon-show">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </span>
                            <span class="password-icon-hide">
                                <i class="fas fa-eye-slash" aria-hidden="true"></i>
                            </span>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Se connecter</span>
                </button>
            </form>

            <div class="auth-footer">
                <p>
                    Vous n'avez pas encore de compte ? 
                    <a href="{{ route('register') }}">Inscrivez-vous ici</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const input = document.getElementById(toggle.dataset.passwordToggle);

        if (!input) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            toggle.classList.toggle('is-visible', isHidden);
            toggle.setAttribute(
                'aria-label',
                isHidden ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );
        });
    });
</script>
@endsection
