<x-guest-layout>
    <style>
        /* Gaya Dasar Halaman */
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

        /* Container Box yang Identik dengan Login */
        .auth-box {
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

        /* Logo Branding D-CISION */
        .auth-logo {
            font-size: 35px;
            color: #38bdf8;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .auth-logo span {
            color: #fff;
            font-weight: 800;
        }

        .auth-header { text-align: center; margin-bottom: 35px; }
        .auth-header h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 26px; margin-bottom: 8px; color: #fff; }
        .auth-header p { color: #94a3b8; font-size: 14px; }

        .form-group { margin-bottom: 22px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px; }

        /* Input Styling */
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

        .auth-input:disabled {
            background: rgba(15, 23, 42, 0.3);
            color: #64748b;
            cursor: not-allowed;
        }

        /* Button Styling */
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
            margin-top: 10px;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.4);
            filter: brightness(1.1);
        }

        /* Error Messages */
        .error-text { color: #f87171; font-size: 12px; margin-top: 5px; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="auth-box">
        <div class="auth-logo">
            <i class="bi bi-shield-check-fill"></i>
        </div>
        
        <div class="auth-header">
            <h2>Reset Password</h2>
            <p>Amankan kembali akun <strong>D-CISION</strong> Anda</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email Terverifikasi</label>
                <input id="email" class="auth-input" type="email" name="email" value="{{ $email }}" required readonly tabindex="-1">
                @if($errors->has('email'))
                    <div class="error-text">{{ $errors->first('email') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input id="password" class="auth-input" type="password" name="password" required autofocus autocomplete="new-password" placeholder="••••••••">
                @if($errors->has('password'))
                    <div class="error-text">{{ $errors->first('password') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                @if($errors->has('password_confirmation'))
                    <div class="error-text">{{ $errors->first('password_confirmation') }}</div>
                @endif
            </div>

            <button type="submit" class="btn-auth">
                Perbarui Password
            </button>
        </form>
    </div>
</x-guest-layout>