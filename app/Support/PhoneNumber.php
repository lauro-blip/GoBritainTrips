<?php

namespace App\Support;

/**
 * Phone check for the enquiry forms. The visitor picks a country (config gotour.dial_codes: ISO code, label, dial code);
 * the number field holds the full international number ("+61 431 862 705"), or just the national part when JS is off.
 * Rejects the numbers spam bots and fake leads type: wrong length, impossible area codes, toll-free, fictional 555-01xx,
 * repeated digits and runs such as 1234567890.
 */
class PhoneNumber
{
    /** Countries on the NANP (+1) plan. VI has its own single area code. */
    private const NANP = ['US', 'CA', 'VI'];

    /**
     * @return array{ok: bool, error: ?string, dial: string, national: string, e164: string}
     */
    public static function parse(string $iso, string $input): array
    {
        $dial = self::dialFor($iso);
        $fail = fn (string $msg) => ['ok' => false, 'error' => $msg, 'dial' => $dial, 'national' => '', 'e164' => ''];

        if ($dial === '') {
            return $fail('Please choose a country for your phone number.');
        }

        $input = trim($input);
        $digits = preg_replace('/\D/', '', $input);
        $prefix = ltrim($dial, '+');

        if (str_starts_with($input, '+')) {
            if (! str_starts_with($digits, $prefix)) {
                return $fail('The number does not start with the country code you selected ('.$dial.').');
            }
            $digits = substr($digits, strlen($prefix));
        } elseif (str_starts_with($input, '00') && str_starts_with(substr($digits, 2), $prefix)) {
            $digits = substr($digits, 2 + strlen($prefix));
        }

        $national = in_array($iso, self::NANP, true) ? self::nanp($iso, $digits) : self::australia($digits);
        if (is_string($national) && ! ctype_digit($national)) {
            return $fail($national);
        }
        $national = (string) $national;

        if (self::looksFake($national)) {
            return $fail('That phone number does not look real. Please enter the number we can reach you on.');
        }

        return ['ok' => true, 'error' => null, 'dial' => $dial, 'national' => $national, 'e164' => $dial.$national];
    }

    public static function dialFor(string $iso): string
    {
        foreach (config('gotour.dial_codes') as [$code, , $dial]) {
            if ($code === $iso) {
                return $dial;
            }
        }

        return '';
    }

    /** @return string national digits, or an error message */
    private static function nanp(string $iso, string $digits): string
    {
        if (strlen($digits) === 11 && $digits[0] === '1') {
            $digits = substr($digits, 1); // "1 212 ..." typed with the trunk 1
        }
        $label = $iso === 'VI' ? 'US Virgin Islands' : ($iso === 'CA' ? 'Canadian' : 'US');
        $bad = 'Please enter a valid '.$label.' phone number (10 digits, including area code).';

        if (! preg_match('/^[2-9]\d{2}[2-9]\d{6}$/', $digits)) {
            return $bad;
        }
        $area = substr($digits, 0, 3);
        $exchange = substr($digits, 3, 3);

        if ($area[1] === '1' && $area[2] === '1' || $exchange[1] === '1' && $exchange[2] === '1') {
            return $bad; // N11 service codes (911, 411...)
        }
        if (in_array($area, ['800', '833', '844', '855', '866', '877', '888', '900'], true)) {
            return 'Please enter a personal phone number, not a toll-free or premium one.';
        }
        if ($exchange === '555' && substr($digits, 6, 2) === '01') {
            return $bad; // 555-0100 to 555-0199 are fictional
        }
        if ($iso === 'VI' && $area !== '340') {
            return 'US Virgin Islands numbers start with 340.';
        }

        return $digits;
    }

    /** @return string national digits, or an error message */
    private static function australia(string $digits): string
    {
        $digits = ltrim($digits, '0'); // trunk prefix 0
        if (! preg_match('/^[2-478]\d{8}$/', $digits)) {
            return 'Please enter a valid Australian phone number (for example 0431 862 705).';
        }

        return $digits;
    }

    /** Repeated digits, long runs and other patterns real numbers almost never have. */
    private static function looksFake(string $n): bool
    {
        $len = strlen($n);
        $counts = count_chars($n, 1);
        if (max($counts) >= $len - 3) {
            return true; // 5555555555, 2125555556...
        }
        if (count($counts) <= 2) {
            return true; // 2121212121
        }
        $asc = '0123456789';
        $desc = '9876543210';
        for ($i = 0; $i + 5 <= $len; $i++) {
            $chunk = substr($n, $i, 5);
            if (str_contains($asc, $chunk) || str_contains($desc, $chunk)) {
                return true; // 12345, 98765 anywhere in the number
            }
        }
        // the same 2-3 digit block repeated through the whole subscriber part (e.g. 121212, 123123)
        $tail = substr($n, -6);
        if (preg_match('/^(\d{2,3})\1+$/', $tail)) {
            return true;
        }

        return false;
    }
}
