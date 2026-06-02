<x-guest-layout>
    <style>
        /* Gaya Dasar Halaman Sesuai Tema D-CISION */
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

        .auth-box {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            animation: fadeIn 0.6s ease-out;
            text-align: center;
        }

        .auth-logo {
            font-size: 35px;
            color: #38bdf8;
            margin-bottom: 15px;
        }

        .auth-header { margin-bottom: 30px; }
        .auth-header h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 24px; margin-bottom: 8px; color: #fff; }
        .auth-header p { color: #94a3b8; font-size: 14px; line-height: 1.5; }
        .auth-header span { color: #38bdf8; font-weight: 600; }

        /* OTP Input Group */
        .otp-container {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin: 30px 0;
        }

        .otp-input {
            width: 48px;
            height: 58px;
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            text-align: center;
            font-size: 24px;
            font-weight: 800;
            color: #38bdf8;
            transition: all 0.3s ease;
        }

        .otp-input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
            transform: translateY(-3px);
        }

        /* Menghilangkan panah input number */
        .otp-input::-webkit-inner-spin-button,
        .otp-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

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

        .resend-text {
            margin-top: 25px;
            font-size: 13px;
            color: #94a3b8;
        }

        .resend-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
        }

        .resend-link:hover { text-decoration: underline; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="auth-box">
        <div class="auth-logo">
            <i class="bi bi-patch-check-fill"></i>
        </div>
        
        <div class="auth-header">
            <h2>Verifikasi Keamanan</h2>
            <p>Kode OTP telah dikirim ke <br><span>{{ $email }}</span></p>
        </div>

        <form method="POST" action="{{ route('password.otp.verify') }}" id="otp-form">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="otp" id="full-otp">

            <div class="otp-container">
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 1)" onkeydown="moveBack(this, 1)" autofocus required>
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 2)" onkeydown="moveBack(this, 2)" required>
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 3)" onkeydown="moveBack(this, 3)" required>
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 4)" onkeydown="moveBack(this, 4)" required>
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 5)" onkeydown="moveBack(this, 5)" required>
                <input type="number" class="otp-input" maxlength="1" oninput="moveToNext(this, 6)" onkeydown="moveBack(this, 6)" required>
            </div>

            <x-input-error :messages="$errors->get('otp')" class="mb-4 text-center" style="color: #f87171; font-size: 13px;" />

            <button type="submit" class="btn-auth">
                Verifikasi OTP
            </button>

            <div class="resend-text">
                Tidak menerima kode? <a href="{{ route('password.request') }}" class="resend-link">Kirim Ulang</a>
            </div>
        </form>
    </div>

    

    <script>
        function combineOtp() {
            let otp = "";
            const fields = document.querySelectorAll('.otp-input');
            fields.forEach(field => {
                otp += field.value;
            });
            document.getElementById('full-otp').value = otp;
        }

        function moveToNext(current, index) {
            if (current.value.length > 1) {
                current.value = current.value.slice(0, 1);
            }
            if (current.value.length === 1 && index < 6) {
                document.querySelectorAll('.otp-input')[index].focus();
            }
            combineOtp();
        }

        function moveBack(current, index) {
            if (event.key === "Backspace" && current.value === "" && index > 1) {
                document.querySelectorAll('.otp-input')[index - 2].focus();
            }
            setTimeout(combineOtp, 50);
        }

        // Fitur Auto-Paste
        document.addEventListener('paste', function(e) {
            if (!e.target.classList.contains('otp-input')) return;
            e.preventDefault();
            let data = (e.clipboardData || window.clipboardData).getData('text');
            data = data.replace(/\D/g, '').trim().substring(0, 6);
            
            if (data.length > 0) {
                const fields = document.querySelectorAll('.otp-input');
                data.split('').forEach((char, i) => {
                    if (fields[i]) fields[i].value = char;
                });
                combineOtp();
                fields[Math.min(data.length, 6) - 1].focus();
            }
        });
    </script>
</x-guest-layout>