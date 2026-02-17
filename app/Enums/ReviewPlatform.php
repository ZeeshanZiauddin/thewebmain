<?php

namespace App\Enums;

enum ReviewPlatform: string
{
    case Trustpilot = 'trustpilot';
    case Google = 'google';
    case Facebook = 'facebook';

    public function label(): string
    {
        return match ($this) {
            self::Trustpilot => 'Trustpilot',
            self::Google => 'Google Reviews',
            self::Facebook => 'Facebook',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}