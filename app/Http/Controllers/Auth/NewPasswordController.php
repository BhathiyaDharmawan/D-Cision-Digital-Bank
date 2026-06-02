<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Menampilkan halaman form password baru.
     */
    public function create(Request $request): View|RedirectResponse
    {
        // Cek apakah user sudah melewati tahap verifikasi OTP
        $email = session('otp_verified_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi verifikasi habis. Silakan minta kode OTP kembali.']);
        }

        return view('auth.reset-password', [
            'request' => $request,
            'token' => $request->route('token'),
            'email' => $email
        ]);
    }

    /**
     * Memproses penggantian password baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. Ambil data user berdasarkan email yang sudah diverifikasi
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        // 2. Update Password dan Bersihkan OTP agar tidak bisa dipakai lagi
        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
            'otp_code' => null,           // Hapus kode OTP
            'otp_expires_at' => null,     // Hapus masa berlaku
        ])->save();

        event(new PasswordReset($user));

        // 3. Hapus email dari session agar alur reset selesai sepenuhnya
        session()->forget('otp_verified_email');

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan login kembali.');
    }
}