<?php

namespace App\Services;

class WhatsAppService
{
    public static function digits(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone) ?? '';
    }

    public static function companyNumber(): string
    {
        $configured = config('services.whatsapp.admin_phone');

        return self::digits($configured ?: config('mandala.phone'));
    }

    public static function linkTo(?string $phone, string $message): ?string
    {
        $digits = self::digits($phone);

        if ($digits === '') {
            return null;
        }

        return 'https://wa.me/'.$digits.'?text='.urlencode($message);
    }

    public static function companyLink(string $message): ?string
    {
        return self::linkTo(self::companyNumber(), $message);
    }
}
