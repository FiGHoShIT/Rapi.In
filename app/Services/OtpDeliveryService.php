<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class OtpDeliveryService
{
    public const EXPIRY_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Normalize Indonesian phone numbers into local 08... format and international 628... format.
     *
     * @return array{local: string, international: string}
     */
    public function normalizePhone(string $raw): array
    {
        $digits = preg_replace('/\D+/', '', trim($raw)) ?? '';

        if (str_starts_with($digits, '62')) {
            $local = '0'.substr($digits, 2);
            $intl = $digits;
        } elseif (str_starts_with($digits, '0')) {
            $local = $digits;
            $intl = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $local = '0'.$digits;
            $intl = '62'.$digits;
        } else {
            $local = $digits;
            $intl = $digits;
        }

        return [
            'local' => $local,
            'international' => $intl,
        ];
    }

    /**
     * Mask an email address or phone number for safe display.
     */
    public function maskIdentifier(string $identifier, string $channel): string
    {
        if ($channel === 'email' && str_contains($identifier, '@')) {
            [$user, $domain] = explode('@', $identifier, 2);
            $prefix = substr($user, 0, min(2, strlen($user)));

            return $prefix.str_repeat('*', max(3, strlen($user) - 2)).'@'.$domain;
        }

        $len = strlen($identifier);
        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        return substr($identifier, 0, 4).str_repeat('*', $len - 7).substr($identifier, -3);
    }

    /**
     * Return remaining cooldown seconds if an unused OTP was recently issued for the same target & purpose.
     */
    public function remainingCooldownSeconds(string $identifier, string $channel, string $purpose): int
    {
        $normalizedKey = $channel === 'email'
            ? strtolower(trim($identifier))
            : $this->normalizePhone($identifier)['local'];

        $recent = OtpCode::where('identifier', $normalizedKey)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $recent || ! $recent->created_at) {
            return 0;
        }

        $elapsed = (int) $recent->created_at->diffInSeconds(now(), false);
        $remaining = self::RESEND_COOLDOWN_SECONDS - $elapsed;

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Issue a new 6-digit OTP and send via configured gateway/SMTP.
     * Local demo fallback is STRICTLY restricted to local/testing environments (SEC-02).
     *
     * @return array{delivery_mode: string, expires_in_minutes: int, masked_target: string, demo_otp: ?string}
     */
    public function issue(string $identifier, string $channel, string $purpose, string $messageTemplate): array
    {
        $normalizedKey = $channel === 'email'
            ? strtolower(trim($identifier))
            : $this->normalizePhone($identifier)['local'];

        // Invalidate previous unused OTPs for the same target & purpose
        OtpCode::where('identifier', $normalizedKey)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $plainCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otpRecord = OtpCode::create([
            'identifier' => $normalizedKey,
            'channel' => $channel,
            'purpose' => $purpose,
            'code_hash' => Hash::make($plainCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        $message = str_replace(':code', $plainCode, $messageTemplate);
        $deliveryMode = 'local_demo';

        if ($channel === 'whatsapp') {
            $gatewayUrl = trim((string) config('services.whatsapp.gateway_url', ''));
            $gatewayToken = trim((string) config('services.whatsapp.gateway_token', ''));

            if ($gatewayUrl !== '' && $gatewayToken !== '') {
                $intlPhone = $this->normalizePhone($identifier)['international'];
                try {
                    $response = Http::timeout(8)
                        ->withHeaders(['Authorization' => $gatewayToken])
                        ->post($gatewayUrl, [
                            'target' => $intlPhone,
                            'phone' => $intlPhone,
                            'message' => $message,
                        ]);

                    if ($response->successful()) {
                        $deliveryMode = 'whatsapp_gateway';
                    } else {
                        Log::warning('WhatsApp OTP gateway returned non-2xx', [
                            'status' => $response->status(),
                            'target' => $this->maskIdentifier($normalizedKey, $channel),
                        ]);
                    }
                } catch (\Throwable $e) {
                    Log::warning('WhatsApp OTP gateway error: '.$e->getMessage());
                }
            }
        } elseif ($channel === 'email') {
            $mailer = (string) config('mail.default', 'log');
            if (! in_array($mailer, ['log', 'array'], true)) {
                try {
                    $subject = $purpose === OtpCode::PURPOSE_PASSWORD_RESET
                        ? 'Kode Reset Kata Sandi Rapi.in'
                        : 'Kode Verifikasi Rapi.in';
                    $heading = $purpose === OtpCode::PURPOSE_PASSWORD_RESET
                        ? 'Permintaan Atur Ulang Kata Sandi'
                        : 'Kode Verifikasi Akun';

                    Mail::send(
                        ['html' => 'emails.otp-code', 'text' => 'emails.otp-code-text'],
                        [
                            'subjectLine' => $subject,
                            'heading' => $heading,
                            'code' => $plainCode,
                            'expiryMinutes' => self::EXPIRY_MINUTES,
                        ],
                        function ($mail) use ($normalizedKey, $subject): void {
                            $mail->to($normalizedKey)->subject($subject);
                        }
                    );
                    $deliveryMode = 'smtp_email';
                } catch (\Throwable $e) {
                    Log::warning('SMTP email OTP delivery failed: '.$e->getMessage());
                }
            }
        }

        $allowLocalDemo = app()->environment(['local', 'testing']);

        if ($deliveryMode === 'local_demo' && ! $allowLocalDemo) {
            // Never expose plaintext OTP or fall back to local_demo outside local/testing
            $otpRecord->delete();
            Log::error('OTP delivery failed in non-local environment', [
                'channel' => $channel,
                'purpose' => $purpose,
                'target' => $this->maskIdentifier($normalizedKey, $channel),
            ]);

            throw new RuntimeException(
                'Layanan pengiriman kode OTP sedang tidak tersedia. Silakan coba beberapa saat lagi.'
            );
        }

        if ($deliveryMode === 'local_demo' && $allowLocalDemo) {
            Log::info("[Rapi.in OTP Local Demo] purpose={$purpose} channel={$channel} target={$this->maskIdentifier($normalizedKey, $channel)} code={$plainCode}");
        }

        return [
            'delivery_mode' => $deliveryMode,
            'expires_in_minutes' => self::EXPIRY_MINUTES,
            'masked_target' => $this->maskIdentifier($normalizedKey, $channel),
            'demo_otp' => ($deliveryMode === 'local_demo' && $allowLocalDemo) ? $plainCode : null,
        ];
    }

    /**
     * Verify a 6-digit OTP code. Returns error message string on failure, or null on success.
     */
    public function verify(string $identifier, string $channel, string $purpose, string $plainCode): ?string
    {
        $normalizedKey = $channel === 'email'
            ? strtolower(trim($identifier))
            : $this->normalizePhone($identifier)['local'];

        $otp = OtpCode::where('identifier', $normalizedKey)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp) {
            return 'Kode OTP tidak ditemukan. Silakan minta kode baru.';
        }

        if ($otp->isExpired()) {
            return 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.';
        }

        if ($otp->attempts >= 5) {
            return 'Terlalu banyak percobaan OTP salah. Silakan minta kode baru.';
        }

        if (! Hash::check(trim($plainCode), $otp->code_hash)) {
            $otp->increment('attempts');

            return 'Kode OTP tidak valid. Periksa kembali 6 digit kode Anda.';
        }

        $otp->update(['used_at' => now()]);

        return null;
    }
}
