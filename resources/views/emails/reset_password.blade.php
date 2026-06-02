<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Import Font dari Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

        body { 
            font-family: 'Plus Jakarta Sans', Helvetica, Arial, sans-serif; 
            background-color: #0f172a; 
            margin: 0; 
            padding: 0; 
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #0f172a;
            padding-bottom: 60px;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background-color: #1e293b; 
            border-radius: 24px; 
            overflow: hidden; 
            margin-top: 50px; 
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        .header { 
            padding: 40px 20px; 
            text-align: center; 
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .brand { 
            font-size: 28px; 
            font-weight: 800; 
            color: #ffffff; 
            letter-spacing: -1px; 
            margin-bottom: 5px; 
        }
        .brand span { color: #38bdf8; }
        .sub-brand {
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 600;
        }
        .content { 
            padding: 40px; 
            color: #f1f5f9; 
            line-height: 1.6; 
            text-align: center;
        }
        h1 { 
            font-size: 22px; 
            color: #ffffff; 
            margin-bottom: 15px;
            font-weight: 700;
        }
        p { 
            margin-bottom: 25px; 
            color: #94a3b8; 
            font-size: 15px;
        }
        
        /* OTP Box Styling */
        .otp-container {
            margin: 35px 0;
            padding: 25px;
            background: rgba(56, 189, 248, 0.05);
            border-radius: 20px;
            border: 1px dashed rgba(56, 189, 248, 0.3);
            display: inline-block;
        }
        .otp-code { 
            font-size: 42px; 
            font-weight: 800; 
            color: #38bdf8; 
            letter-spacing: 12px; 
            margin: 0;
            text-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
        }

        .info-box {
            background: rgba(248, 113, 113, 0.1);
            border-radius: 12px;
            padding: 15px;
            margin-top: 30px;
        }
        .info-box p {
            margin: 0;
            font-size: 13px;
            color: #f87171;
            font-weight: 500;
        }
        .footer { 
            padding: 30px; 
            text-align: center; 
            font-size: 12px; 
            color: #64748b; 
            background-color: rgba(0,0,0,0.1); 
        }
        .divider { 
            height: 1px; 
            background: rgba(255,255,255,0.05); 
            margin: 30px 0; 
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <div class="brand"><span>D</span>-CISION</div>
                <div class="sub-brand">Digital Bank Analysis System</div>
            </div>

            <div class="content">
                <h1>Verifikasi Reset Password</h1>
                <p>Halo, <strong>{{ $name }}</strong>. Kami menerima permintaan untuk mengatur ulang kata sandi Anda. Gunakan kode OTP di bawah ini:</p>
                
                <div class="otp-container">
                    <div class="otp-code">{{ $otp }}</div>
                </div>

                <p style="font-size: 14px;">Masukkan kode ini pada halaman verifikasi di sistem <strong>D-CISION</strong> untuk melanjutkan proses perubahan password.</p>
                
                <div class="info-box">
                    <p>⚠️ Kode ini bersifat rahasia dan akan kedaluwarsa dalam 10 menit.</p>
                </div>

                <div class="divider"></div>
                
                <p style="font-size: 12px; color: #64748b; line-height: 1.4;">
                    Jika Anda tidak merasa melakukan permintaan ini, mohon abaikan email ini. Akun Anda tetap aman.
                </p>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} D-CISION Team. <br>
                Sistem Pendukung Keputusan Pemilihan Bank Digital di Indonesia.
            </div>
        </div>
    </div>
</body>
</html>