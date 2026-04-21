@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4>🔐 Inscription à Redact_Memoire</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nom complet --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input id="name" type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input id="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Mot de passe --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    👁️
                                </button>
                            </div>
                            @error('password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Confirmation mot de passe --}}
                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">Confirmer le mot de passe</label>
                            <input id="password-confirm" type="password"
                                   class="form-control" name="password_confirmation" required>
                        </div>

                        {{-- Statut --}}
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select name="statut" id="statut"
                                    class="form-select @error('statut') is-invalid @enderror"
                                    required onchange="toggleFields(this)">
                                <option value="">-- Sélectionner --</option>
                                <option value="etudiant" {{ old('statut') == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                                <option value="encadrant" {{ old('statut') == 'encadrant' ? 'selected' : '' }}>Encadrant</option>
                                <option value="admin" {{ old('statut') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('statut')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Champs étudiants --}}
                        <div id="etudiant-fields" style="display: none;">
                            <div class="mb-3">
                                <label for="theme" class="form-label">Thème du mémoire</label>
                                <input type="text" name="theme"
                                       class="form-control @error('theme') is-invalid @enderror"
                                       value="{{ old('theme') }}">
                                @error('theme')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="filiere" class="form-label">Filière</label>
                                <input type="text" name="filiere"
                                       class="form-control @error('filiere') is-invalid @enderror"
                                       value="{{ old('filiere') }}">
                                @error('filiere')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="promotion" class="form-label">Promotion</label>
                                <input type="number" name="promotion"
                                       class="form-control @error('promotion') is-invalid @enderror"
                                       value="{{ old('promotion') }}">
                                @error('promotion')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="date_soutenance" class="form-label">Date de soutenance</label>
                                <input type="date" name="date_soutenance"
                                       class="form-control @error('date_soutenance') is-invalid @enderror"
                                       value="{{ old('date_soutenance') }}">
                                @error('date_soutenance')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Champs encadrants --}}
                        <div id="encadrant-fields" style="display: none;">
                            <div class="mb-3">
                                <label for="specialite" class="form-label">Spécialité</label>
                                <input type="text" name="specialite"
                                       class="form-control @error('specialite') is-invalid @enderror"
                                       value="{{ old('specialite') }}">
                                @error('specialite')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="grade" class="form-label">Grade</label>
                                <input type="text" name="grade"
                                       class="form-control @error('grade') is-invalid @enderror"
                                       value="{{ old('grade') }}">
                                @error('grade')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Bouton --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">✅ S'inscrire</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-center">
                    <small>Déjà inscrit ? <a href="{{ route('login') }}">Connexion</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
    function toggleFields(select) {
        document.getElementById('etudiant-fields').style.display = select.value === 'etudiant' ? 'block' : 'none';
        document.getElementById('encadrant-fields').style.display = select.value === 'encadrant' ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleFields(document.getElementById('statut'));
    });

    // Masquer/démasquer le mot de passe
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    togglePassword.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    });
</script>
@endsection
