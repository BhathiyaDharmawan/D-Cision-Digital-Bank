<x-guest-layout>
    <style>
        body {
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .login-box {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            animation: fadeIn 0.6s ease-out;
        }

        .auth-logo {
            font-size: 35px;
            color: #38bdf8;
            margin-bottom: 15px;
            text-align: center;
        }

        .auth-header { text-align: center; margin-bottom: 35px; }
        .auth-header h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 26px; margin-bottom: 8px; }
        .auth-header p { color: #94a3b8; font-size: 14px; }

        /* NOTIFIKASI SUKSES REGISTRASI */
        .alert-success-custom {
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            color: #38bdf8;
            padding: 14px;
            border-radius: 14px;
            font-size: 13px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            animation: slideDown 0.4s ease-out;
        }

        .form-group { margin-bottom: 22px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px; }

        .auth-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 14px 16px;
            color: #fff;
            transition: all 0.3s ease;
        }

        .auth-input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.15);
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .remember-me { display: flex; align-items: center; gap: 8px; color: #94a3b8; cursor: pointer; }
        .remember-me input { cursor: pointer; accent-color: #38bdf8; }

        .forgot-link { color: #38bdf8; text-decoration: none; font-weight: 600; }
        .forgot-link:hover { text-decoration: underline; }

        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, #38bdf8, #818cf8);
            color: #0f172a;
            border: none;
            border-radius: 14px;
            padding: 15px;
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.4);
            filter: brightness(1.1);
        }

        .auth-footer { text-align: center; margin-top: 30px; font-size: 14px; color: #94a3b8; }
        .auth-footer a { color: #38bdf8; text-decoration: none; font-weight: 700; margin-left: 5px; }

        .error-msg { 
            background: rgba(248, 113, 113, 0.1); 
            border: 1px solid rgba(248, 113, 113, 0.2);
            color: #f87171; 
            padding: 12px; 
            border-radius: 10px; 
            font-size: 13px; 
            margin-top: 8px; 
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="login-box">
        <div class="auth-logo">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        
        <div class="auth-header">
            <h2>Selamat Datang</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        {{-- NOTIFIKASI SUKSES (Dari Session status di RegisteredUserController) --}}
        @if (session('status'))
            <div class="alert-success-custom">
                <i class="bi bi-check-circle-fill me-3" style="font-size: 18px;"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@example.com">
                @if($errors->has('email'))
                    <div class="error-msg">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('email') }}
                    </div>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" class="auth-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                @if($errors->has('password'))
                    <div class="error-msg">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first('password') }}
                    </div>
                @endif
            </div>

            <div class="options-row">
                <!-- <label for="remember_me" class="remember-me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Ingat Saya</span>
                </label> -->

                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-auth">
                Login
            </button>

            <div class="auth-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </form>
    </div>
</x-guest-layout>