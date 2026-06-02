<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    // 1. Definisikan properti publik agar bisa diakses di method toMail
    public $otp;

    /**
     * Menangkap kode OTP saat notification dibuat
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Tentukan channel pengiriman (Email)
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Representasi Email yang dikirim
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode OTP Reset Password D-CISION')
            // 2. Kirim variabel otp dan name ke view emails.reset_password
            ->view('emails.reset_password', [
                'otp' => $this->otp,
                'name' => $notifiable->name
            ]);
    }
}