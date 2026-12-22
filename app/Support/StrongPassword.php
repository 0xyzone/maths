<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

class StrongPassword
{
    public const int MIN_LENGTH = 8;

    public const int MAX_LENGTH = 20;

    /**
     * Get the Laravel validation rules for a strong password (8-20 chars, upper, lower, digit, symbol).
     *
     * @return array<int, mixed>
     */
    public static function rules(): array
    {
        return [
            'min:'.self::MIN_LENGTH,
            'max:'.self::MAX_LENGTH,
            Password::min(self::MIN_LENGTH)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ];
    }

    /**
     * Get the extra HTML attributes that enable the live JS password strength meter on a Filament TextInput.
     *
     * @return array<string, string>
     */
    public static function inputAttributes(bool $optionalOnBlank = false): array
    {
        return [
            'data-strong-password' => 'true',
            'data-password-optional' => $optionalOnBlank ? 'true' : 'false',
            'maxlength' => (string) self::MAX_LENGTH,
        ];
    }

    /**
     * Generate a 12-character strong password guaranteed to satisfy all StrongPassword rules.
     */
    public static function generate(int $length = 12): string
    {
        $length = max(self::MIN_LENGTH, min(self::MAX_LENGTH, $length));

        $upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower = 'abcdefghijkmnopqrstuvwxyz';
        $digits = '23456789';
        $symbols = '!@#$%^&*()-_=+';
        $all = $upper.$lower.$digits.$symbols;

        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];

        for ($i = count($chars); $i < $length; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($chars);

        return implode('', $chars);
    }
}
