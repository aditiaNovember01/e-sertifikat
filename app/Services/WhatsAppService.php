<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WhatsAppService
{
    /**
     * Normalisasi nomor WhatsApp ke format internasional 628xxx.
     */
    public static function normalizePhone(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', trim($rawPhone)) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Kirim pesan kode OTP ke nomor WhatsApp tujuan.
     */
    public function sendOtp(string $phone, string $name, string $otp, int $expiresInMinutes = 10): void
    {
        $driver = strtolower((string) config('services.whatsapp.driver', 'log'));
        $apiUrl = (string) config('services.whatsapp.api_url', 'https://api.fonnte.com/send');
        $token = (string) config('services.whatsapp.token', '');

        $message = "Halo {$name},\n\n"
            . "Kode OTP pendaftaran *E-Sert* Anda adalah: *{$otp}*\n"
            . "Berlaku selama {$expiresInMinutes} menit. Jangan bagikan kode ini kepada siapa pun.";

        if ($driver === 'log' || $token === '') {
            Log::info('WhatsApp OTP (mode lokal)', [
                'whatsapp' => $phone,
                'name'     => $name,
                'otp'      => $otp,
                'message'  => $message,
            ]);

            return;
        }

        if ($driver === 'webhook') {
            $response = Http::timeout(10)
                ->withToken($token)
                ->post($apiUrl, [
                    'target'  => $phone,
                    'phone'   => $phone,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('WhatsApp webhook gagal dengan status ' . $response->status());
            }

            return;
        }

        // Default gateway: Fonnte (https://api.fonnte.com/send)
        $response = Http::timeout(10)
            ->asForm()
            ->withHeaders(['Authorization' => $token])
            ->post($apiUrl, [
                'target'      => $phone,
                'message'     => $message,
                'countryCode' => '62',
            ]);

        if (! $response->successful() || $response->json('status') === false) {
            $reason = $response->json('reason') ?? ('HTTP ' . $response->status());
            throw new RuntimeException('Pengiriman WhatsApp gagal: ' . $reason);
        }
    }

    public function isLogMode(): bool
    {
        $driver = strtolower((string) config('services.whatsapp.driver', 'log'));
        $token = (string) config('services.whatsapp.token', '');

        return $driver === 'log' || $token === '';
    }
}
