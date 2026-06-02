<x-guest-layout>
    <style>
        /* Sembunyikan Header bawaan jika ada */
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

        .register-box {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            animation: fadeIn 0.6s ease-out;
        }

        .auth-logo {
            font-size: 30px;
            color: #38bdf8;
            margin-bottom: 10px;
            text-align: center;
        }

        .auth-header { text-align: center; margin-bottom: 30px; }
        .auth-header h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 24px; margin-bottom: 5px; }
        .auth-header p { color: #94a3b8; font-size: 14px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px; }

        .auth-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px 15px;
            color: #fff;
            transition: 0.3s;
        }

        .auth-input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
        }

        .btn-auth {
            width: 100%;
            background: #38bdf8;
            color: #0f172a;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 800;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-auth:hover {
            background: #7dd3fc;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.3);
        }

        .auth-footer { text-align: center; margin-top: 25px; font-size: 13px; color: #94a3b8; }
        .auth-footer a { color: #38bdf8; text-decoration: none; font-weight: 700; }
        .auth-footer a:hover { text-decoration: underline; }

        .error-text { color: #f87171; font-size: 12px; margin-top: 5px; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="register-box">
        <div class="auth-logo">
            <i class="bi bi-cpu-fill"></i>
        </div>
        
        <div class="auth-header">
            <h2>Daftar Akun</h2>
            <p>Buat akun untuk akses sistem SPK.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" class="auth-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama anda">
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="email@contoh.com">
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" class="auth-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-auth" id="btnRegister">
                Register
            </button>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            // Cek validasi dasar HTML5
            if (!this.checkValidity()) {
                return;
            }

            // Mencegah klik ganda
            const btn = document.getElementById('btnRegister');
            btn.disabled = true;
            btn.innerText = 'MEMPROSES...';

            // Menampilkan Loading SweetAlert
            Swal.fire({
                title: 'Mendaftarkan Akun',
                text: 'Mohon tunggu sebentar, kami sedang menyiapkan dashboard Anda.',
                background: '#1e293b',
                color: '#fff',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        });

        // Menampilkan pesan error jika validasi backend gagal
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Registrasi Gagal',
                text: 'Harap periksa kembali data yang Anda masukkan.',
                background: '#1e293b',
                color: '#fff',
                confirmButtonColor: '#38bdf8'
            });
            
            // Re-enable button
            const btn = document.getElementById('btnRegister');
            btn.disabled = false;
            btn.innerText = 'DAFTAR SEKARANG';
        @endif
    </script>
</x-guest-layout>