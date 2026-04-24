<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – Booknic</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --forest: #5B7E3C;
            --sage: #A2CB8B;
            --cream: #E8F5BD;
            --red: #C44545;
            --dark: #2a3d1e;
            --light: #f5fbe8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--light);
            display: flex;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .panel-left {
            width: 48%;
            background: linear-gradient(145deg, var(--dark) 0%, var(--forest) 100%);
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
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(162, 203, 139, 0.2) 0%, transparent 65%);
            top: -150px;
            right: -150px;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232, 245, 189, 0.1) 0%, transparent 65%);
            bottom: -100px;
            left: -80px;
        }

        .steps {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 300px;
        }

        .steps-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: var(--cream);
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .steps-sub {
            font-size: 14px;
            color: rgba(232, 245, 189, 0.6);
            font-weight: 300;
            margin-bottom: 48px;
            line-height: 1.6;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 28px;
        }

        .step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(232, 245, 189, 0.15);
            border: 1.5px solid rgba(232, 245, 189, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 500;
            color: var(--cream);
            flex-shrink: 0;
        }

        .step-num.active {
            background: var(--sage);
            border-color: var(--sage);
            color: var(--dark);
        }

        .step-text h4 {
            font-size: 14px;
            font-weight: 500;
            color: var(--cream);
            margin-bottom: 3px;
        }

        .step-text p {
            font-size: 12px;
            color: rgba(232, 245, 189, 0.5);
            font-weight: 300;
        }

        /* RIGHT */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: var(--light);
            overflow-y: auto;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            margin-bottom: 32px;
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
            font-size: 32px;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            color: #7a8c6e;
            font-weight: 300;
        }

        .alert-error {
            background: rgba(196, 69, 69, 0.08);
            border-left: 3px solid var(--red);
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--red);
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--forest);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap>svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9aab88;
            width: 16px;
            height: 16px;
        }

        .field input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #cdddb8;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: white;
            outline: none;
            transition: all 0.2s;
        }

        .password-field input,
        .confirm-password-field input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #8ea375;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .toggle-password:hover {
            background: rgba(91, 126, 60, 0.08);
            color: var(--forest);
        }

        .toggle-password:focus-visible {
            outline: 2px solid rgba(91, 126, 60, 0.25);
            outline-offset: 2px;
        }

        .toggle-password svg {
            position: static;
            width: 18px;
            height: 18px;
        }

        .password-hint {
            margin-top: 6px;
            font-size: 12px;
            color: #7a8c6e;
            line-height: 1.5;
        }

        .field select {
            width: 100%;
            padding: 12px 42px 12px 42px;
            border: 1.5px solid #cdddb8;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background-color: white;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='M5 7.5L10 12.5L15 7.5' stroke='%2399A987' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            appearance: none;
            outline: none;
            transition: all 0.2s;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(91, 126, 60, 0.1);
        }

        .field input.error,
        .field select.error {
            border-color: var(--red);
        }

        .field .error-msg {
            font-size: 12px;
            color: var(--red);
            margin-top: 5px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .password-strength {
            margin-top: 8px;
            display: flex;
            gap: 4px;
        }

        .strength-bar {
            height: 3px;
            flex: 1;
            border-radius: 3px;
            background: #cdddb8;
            transition: background 0.3s;
        }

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
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: var(--dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(91, 126, 60, 0.35);
        }

        .terms {
            font-size: 12px;
            color: #9aab88;
            text-align: center;
            margin-top: 14px;
            line-height: 1.6;
        }

        .terms a {
            color: var(--forest);
            text-decoration: none;
            font-weight: 500;
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            color: #7a8c6e;
            margin-top: 20px;
        }

        .login-link a {
            color: var(--forest);
            font-weight: 500;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .note-box {
            background: rgba(91, 126, 60, 0.08);
            border: 1px solid rgba(91, 126, 60, 0.12);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            color: #5f6f50;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .panel-left {
                display: none;
            }

            .field-row {
                grid-template-columns: 1fr;
            }

            .panel-right {
                padding: 24px;
            }

            .form-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- LEFT -->
    <div class="panel-left">
        <div class="steps">
            <h2 class="steps-title">Mulai<br>Petualangan<br>Membaca</h2>
            <p class="steps-sub"> Dengan daftar untuk meminjam dan menjelajahi koleksi buku sekolah</p>

            <div class="step-item">
                <div class="step-num active">1</div>
                <div class="step-text">
                    <h4>Daftar Akun</h4>
                    <p>Isi data diri untuk membuat akun perpustakaan</p>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <div class="step-text">
                    <h4>Verifikasi Email</h4>
                    <p>Cek email untuk mengaktifkan akun kamu</p>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <div class="step-text">
                    <h4>Mulai Pinjam Buku</h4>
                    <p>Akses dan pinjam buku favoritmu dengan mudah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="panel-right">
        <div class="form-box">
            <div class="form-header">
                <div class="greeting">Bergabung sekarang ✨</div>
                <h2>Buat Akun Peminjam</h2>
                <p>Isi data di bawah untuk membuat akun peminjam manual</p>
            </div>

            <div class="note-box">
                Akun yang dibuat lewat halaman ini otomatis menjadi <strong>peminjam</strong>. Admin hanya bisa dibuat
                oleh admin lain atau lewat database.
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label>Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda"
                            class="{{ $errors->has('name') ? 'error' : '' }}" required autofocus>
                    </div>
                    @error('name')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Email</label>
                    <div class="input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                            class="{{ $errors->has('email') ? 'error' : '' }}" required>
                    </div>
                    @error('email')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Status</label>
                    <div class="input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2zM8 7h8M8 11h8M8 15h5" />
                        </svg>
                        <select name="status" class="{{ $errors->has('status') ? 'error' : '' }}" required>
                            <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih status Anda
                            </option>
                            <option value="siswa" {{ old('status') === 'siswa' ? 'selected' : '' }}>Murid / Siswa
                            </option>
                            <option value="guru" {{ old('status') === 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="lainnya" {{ old('status') === 'lainnya' ? 'selected' : '' }}>Lainnya
                            </option>
                        </select>
                    </div>
                    @error('status')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-row">
                    <div class="field password-field">
                        <label>Password</label>
                        <div class="input-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input type="password" name="password" id="password" placeholder="Min. 8 karakter"
                                autocomplete="new-password" class="{{ $errors->has('password') ? 'error' : '' }}"
                                required>
                            <button type="button" class="toggle-password" id="togglePassword"
                                aria-label="Tampilkan password" aria-pressed="false">
                                <svg id="passwordEyeShow" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Z" />
                                </svg>
                                <svg id="passwordEyeHide" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 2.25 12s3.75 7.5 9.75 7.5c1.56 0 3-.3 4.295-.828m3.725-2.372A19.526 19.526 0 0 0 21.75 12s-3.75-7.5-9.75-7.5c-1.56 0-3 .3-4.295.828" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.879 9.879A3.75 3.75 0 1 0 14.12 14.12" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m4.5 4.5 15 15" />
                                </svg>
                            </button>
                        </div>
                        <div class="password-hint">Klik ikon mata untuk melihat atau menyembunyikan password.</div>
                        <div class="password-strength">
                            <div class="strength-bar" id="bar1"></div>
                            <div class="strength-bar" id="bar2"></div>
                            <div class="strength-bar" id="bar3"></div>
                            <div class="strength-bar" id="bar4"></div>
                        </div>
                        @error('password')
                            <div class="error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field confirm-password-field">
                        <label>Konfirmasi</label>
                        <div class="input-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi password" autocomplete="new-password" required>
                            <button type="button" class="toggle-password" id="togglePasswordConfirmation"
                                aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                                <svg id="passwordConfirmationEyeShow" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Z" />
                                </svg>
                                <svg id="passwordConfirmationEyeHide" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 2.25 12s3.75 7.5 9.75 7.5c1.56 0 3-.3 4.295-.828m3.725-2.372A19.526 19.526 0 0 0 21.75 12s-3.75-7.5-9.75-7.5c-1.56 0-3 .3-4.295.828" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.879 9.879A3.75 3.75 0 1 0 14.12 14.12" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m4.5 4.5 15 15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang →</button>
            </form>

            <div class="terms">
                Dengan mendaftar, Anda menyetujui <a href="#">Syarat & Ketentuan</a><br>
                dan <a href="#">Kebijakan Privasi</a> kami.
            </div>

            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        function bindPasswordToggle(inputId, toggleId, showId, hideId) {
            const input = document.getElementById(inputId);
            const toggle = document.getElementById(toggleId);
            const showIcon = document.getElementById(showId);
            const hideIcon = document.getElementById(hideId);

            if (!input || !toggle || !showIcon || !hideIcon) {
                return;
            }

            toggle.addEventListener('click', function() {
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                showIcon.style.display = isHidden ? 'none' : 'block';
                hideIcon.style.display = isHidden ? 'block' : 'none';
                toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                toggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            });
        }

        bindPasswordToggle('password', 'togglePassword', 'passwordEyeShow', 'passwordEyeHide');
        bindPasswordToggle('password_confirmation', 'togglePasswordConfirmation', 'passwordConfirmationEyeShow',
            'passwordConfirmationEyeHide');

        const pwdInput = document.getElementById('password');
        const bars = [
            document.getElementById('bar1'),
            document.getElementById('bar2'),
            document.getElementById('bar3'),
            document.getElementById('bar4'),
        ];
        const colors = ['#C44545', '#e07a3a', '#A2CB8B', '#5B7E3C'];

        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            bars.forEach((bar, i) => {
                bar.style.background = i < score ? colors[score - 1] : '#cdddb8';
            });
        });
    </script>

</body>

</html>
