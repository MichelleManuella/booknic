<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – MyApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --forest:   #5B7E3C;
            --sage:     #A2CB8B;
            --cream:    #E8F5BD;
            --red:      #C44545;
            --dark:     #2a3d1e;
            --light:    #f5fbe8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            display: flex;
            overflow: hidden;
        }

        /* LEFT PANEL */
        .panel-left {
            width: 48%;
            background: var(--forest);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(162,203,139,0.25) 0%, transparent 70%);
            top: -100px; left: -100px;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232,245,189,0.15) 0%, transparent 70%);
            bottom: -80px; right: -60px;
        }

        .leaf-deco {
            position: absolute;
            opacity: 0.08;
            font-size: 220px;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-20deg);
            user-select: none;
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .brand-icon {
            width: 72px; height: 72px;
            background: rgba(232,245,189,0.15);
            border: 2px solid rgba(232,245,189,0.4);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px;
            margin: 0 auto 24px;
            backdrop-filter: blur(4px);
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            color: var(--cream);
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .brand p {
            font-size: 15px;
            color: rgba(232,245,189,0.7);
            line-height: 1.7;
            max-width: 280px;
            font-weight: 300;
        }

        .dots {
            position: absolute;
            bottom: 40px;
            display: flex; gap: 8px;
            z-index: 2;
        }

        .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: rgba(232,245,189,0.3);
        }
        .dot.active { background: var(--cream); width: 24px; border-radius: 4px; }

        /* RIGHT PANEL */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: var(--light);
            position: relative;
        }

        .panel-right::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(162,203,139,0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
        }

        .form-header {
            margin-bottom: 36px;
        }

        .form-header .greeting {
            font-size: 13px;
            font-weight: 500;
            color: var(--forest);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            color: #7a8c6e;
            font-weight: 300;
        }

        /* ALERT */
        .alert-error {
            background: rgba(196,69,69,0.08);
            border-left: 3px solid var(--red);
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--red);
        }

        /* FORM */
        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--forest);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9aab88;
            width: 16px; height: 16px;
        }

        .field input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1.5px solid #cdddb8;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: white;
            outline: none;
            transition: all 0.2s;
        }

        .field input:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(91,126,60,0.1);
        }

        .field input.error {
            border-color: var(--red);
        }

        .field .error-msg {
            font-size: 12px;
            color: var(--red);
            margin-top: 5px;
        }

        .row-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #7a8c6e;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            accent-color: var(--forest);
            width: 15px; height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--forest);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover { text-decoration: underline; }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--forest);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.3px;
        }

        .btn-submit:hover {
            background: var(--dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(91,126,60,0.35);
        }

        .divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
            font-size: 12px;
            color: #aab89a;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #cdddb8;
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .register-link {
            text-align: center;
            font-size: 14px;
            color: #7a8c6e;
        }

        .register-link a {
            color: var(--forest);
            font-weight: 500;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }

        /* ANIMATIONS */
        .form-box { animation: fadeUp 0.5s ease both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { padding: 24px; }
        }
    </style>
</head>
<body>

<!-- LEFT -->
<div class="panel-left">
    <div class="leaf-deco">🌿</div>
    <div class="brand">
        <div class="brand-icon">✏️</div>
        <h1>Selamat<br>Datang<br>Bookmates!</h1>
        <p>Masuk untuk melanjutkan aktivitas membaca dan peminjaman buku.</p>
    </div>
    <div class="dots">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
</div>

<!-- RIGHT -->
<div class="panel-right">
    <div class="form-box">
        <div class="form-header">
            <div class="greeting">Halo kembali 👋</div>
            <h2>Masuk ke Akun</h2>
            <p>Silakan masukkan email dan password Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label>Email</label>
                <div class="input-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           class="{{ $errors->has('email') ? 'error' : '' }}" required autofocus>
                </div>
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <input type="password" name="password"
                           placeholder="••••••••"
                           class="{{ $errors->has('password') ? 'error' : '' }}" required>
                </div>
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
            </div>  

            <div class="row-options">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn-submit">Masuk →</button>
        </form>

        <div class="divider">atau</div>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </div>
</div>

</body>
</html>