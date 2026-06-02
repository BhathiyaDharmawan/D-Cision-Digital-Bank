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

        .forgot-box {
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

        .auth-header { text-align: center; margin-bottom: 25px; }
        .auth-header h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 24px; margin-bottom: 8px; }
        .auth-header p { color: #94a3b8; font-size: 13px; line-height: 1.6; }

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

        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, #38bdf8, #818cf8);
            color: #0f172a;
            border: none;
            border-radius: 14px;
            padding: 15px;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.4);
            filter: brightness(1.1);
        }

        .back-link { 
            display: block;
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px; 
            color: #94a3b8; 
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: #38bdf8; }

        .status-msg {
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.2);
            color: #34d399;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="forgot-box">
        <div class="auth-logo">
            <i class="bi bi-key-fill"></i>
        </div>
        
        <div class="auth-header">
            <h2>Lupa Password?</h2>
            <p>Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.</p>
        </div>

        @if (session('status'))
            <div class="status-msg">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: #f87171; font-size: 12px;" />
            </div>

            <button type="submit" class="btn-auth">
                Kirim Tautan Reset
            </button>

            <a href="{{ route('login') }}" class="back-link">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Login
            </a>
        </form>
    </div>
</x-guest-layout>