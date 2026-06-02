<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Menampilkan halaman minta OTP (Input Email).
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Menangani pengiriman kode OTP ke email user.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar di sistem kami.']);
        }

        // 1. Generate OTP 6 Digit
        $otp = rand(100000, 999999);

        // 2. Simpan ke database (Pastikan sudah migrate kolom otp_code & otp_expires_at)
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addHours(1), // Gunakan 1 jam dulu untuk testing apakah masalahnya di timezone
        ]);

        // 3. Kirim Email melalui Notification yang sudah kita buat sebelumnya
        $user->notify(new ResetPasswordNotification($otp));

        // 4. Arahkan ke halaman verifikasi OTP
        return redirect()->route('password.otp.view', ['email' => $request->email])
            ->with('status', 'Kode OTP telah dikirim ke email Anda.');
    }
}
