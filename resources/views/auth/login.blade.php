<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Sistem Monitoring Suhu</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/favicon_azra.png') }}" type="image/png">
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/css/login.css'])
    
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            zoom: 80%;
            background-color: #007774; /* Background matches the right side to prevent white gaps */
        }
        .login-container {
            width: 125vw !important;
            min-height: 125vh !important;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="auth-left">
            <div class="form-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf
                    <div class="input-group">
                        <label for="username">Nama Pengguna</label>
                        <div class="input-icon-wrapper">
                            <input type="text" name="username" id="username" required autofocus
                                placeholder="Masukkan nama pengguna" value="{{ old('username') }}">
                            <i class="ri-user-line input-icon"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="ri-lock-line input-icon"></i>
                            <input type="password" name="password" id="password" required
                                placeholder="Masukkan kata sandi">
                            <i class="ri-eye-off-line toggle-password"></i>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="remember" name="remember" style="width: 16px; height: 16px; cursor: pointer;">
                            <label for="remember" style="font-size: 0.875rem; color: #64748b; cursor: pointer; margin-bottom: 0;">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        <i class="ri-login-circle-line"></i>
                        Masuk
                    </button>
                </form>
            </div>
        </div>

        <div class="auth-right">
            <div class="hospital-logo">
                <img src="{{ asset('assets/logo/logo-azra.png') }}" alt="Logo RS Azra" onerror="this.src='{{ asset('img/logo azra.png') }}';">
            </div>
            <h1 class="login-title">SISTEM INFORMASI MONITORING SUHU</h1>
            <p class="login-subtitle">Masuk ke sistem monitoring suhu rumah sakit</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const togglePassword = document.querySelector('.toggle-password');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.remove('ri-eye-off-line');
                        this.classList.add('ri-eye-line');
                    } else {
                        input.type = 'password';
                        this.classList.remove('ri-eye-line');
                        this.classList.add('ri-eye-off-line');
                    }
                });
            }
        });
    </script>
</body>

</html>
