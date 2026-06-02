<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class VerifyOtpController extends Controller
{
    /**
     * Tampilkan form input OTP.
     */
    public function show(Request $request): View
    {
        return view('auth.verify-otp', ['email' => $request->email]);
    }

    /**
     * Verifikasi kode OTP dengan proteksi Timezone & Tipe Data.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string', // Pastikan divalidasi sebagai string
        ]);

        // 1. Ambil data user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'Akun dengan email tersebut tidak ditemukan.']);
        }

        // 2. Normalisasi input (Hapus spasi tersembunyi)
        $inputOtp = trim($request->otp);
        $dbOtp    = trim($user->otp_code);

        // 3. Pengecekan KODE (Case Sensitive & Type Safe)
        if ($dbOtp !== $inputOtp) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah. Pastikan Anda memasukkan 6 digit dengan benar.'
            ]);
        }

        // 4. Pengecekan WAKTU (Timezone Aware)
        // Kita pastikan pembandingan menggunakan objek Carbon yang valid
        $now = Carbon::now();
        $expiry = Carbon::parse($user->otp_expires_at);

        if ($now->greaterThan($expiry)) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kadaluarsa (Expired: ' . $expiry->format('H:i:s') . '). Silakan minta kode baru.'
            ]);
        }

        // 5. Jika Lolos, Simpan Verifikasi ke Session
        session([
            'otp_verified_email' => $user->email,
            'otp_verified_at'    => now()
        ]);

        // 6. Alihkan ke halaman input password baru
        // Kita gunakan token dummy 'otp-verified' karena Laravel Breeze butuh parameter {token} di route
        return redirect()->route('password.reset', ['token' => 'otp-verified']);
    }
}