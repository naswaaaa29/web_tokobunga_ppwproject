<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Florea - Daftar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Florea-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite([
        'resources/css/global.css',
        'resources/css/auth.css',
        'resources/js/global.js',
        'resources/js/auth.js'
    ])
</head>
<body>
   <header class="auth-header">
        <a href="{{ url('/beranda') }}" class="navbar-brand">
            <img src="{{ asset('images/Florea-logo.png') }}" alt="Florea">
            <span>Florea</span>
        </a>

        <a href="{{ url('/beranda') }}" class="back-link">
            &larr; Kembali ke Beranda
        </a>
    </header>

    <main>
        <div class="auth-container">
            <div class="auth-visual">
                <img src="{{ asset('images/scarlet romance.png') }}" alt="Buket Mawar Merah Florea">
            </div>

            <div class="auth-card">
                <div class="auth-card-header">
                    <h1 class="auth-heading">DAFTAR</h1>
                    <p class="auth-deskripsi">Sudah memiliki akun?
                        <a href="{{ url('/login') }}" class="auth-link">Masuk</a>
                    </p>
                </div>

                <hr>

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url('/signup') }}" method="POST" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">NAMA</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            placeholder="Masukkan namamu disini"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">EMAIL</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="email@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">KATA SANDI</label>
                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="Masukkan kata sandi"
                                required
                            >
                            <button type="button" class="toggle-password" data-target="password">
                                <span class="material-symbols-outlined">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    <label class="checkbox-group">
                        <input type="checkbox" name="terms" required>
                        <span>
                            Saya setuju dengan <a href="#" class="auth-link">syarat dan ketentuan</a> yang berlaku
                        </span>
                    </label>

                    <button type="submit" class="btn-submit">Daftar</button>
                </form>
            </div>
        </div>
    </main>
    
    @include('footer')
</body>
</html>