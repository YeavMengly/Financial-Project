<?php

use Hashids\Hashids;

if (! function_exists('arrayCheck')) {
    function arrayCheck($key, $array): bool
    {
        return is_array($array) && count($array) > 0 && array_key_exists($key, $array) && ! empty($array[$key]) && $array[$key] != 'null';
    }
}
if (! function_exists('getArrayValue')) {
    function getArrayValue($key, $array, $default = null)
    {
        return arrayCheck($key, $array) ? $array[$key] : $default;
    }
}

if (! function_exists('encode_params')) {
    function encode_params($params)
    {
        $hashids = new Hashids('Doc2%24^s', 10);
        return $hashids->encode($params);
    }
}

if (!function_exists('decode_params')) {
    function decode_params($params)
    {
        $hashids = new Hashids('Doc2%24^s', 10);
        return $hashids->decode($params);
    }
}


if (! function_exists('hasPermission')) {

    function hasPermission($key_word): bool
    {
        if (in_array($key_word, auth()->user()->permissions ?? []) || auth()->user()->role_id == 1) {
            return true;
        }

        return false;
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($datetime)
    {
        return Date("d-M-Y h:i A", strtotime($datetime));
    }
}

if (!function_exists('loadRunUnlimitedTime')) {

    function loadRunUnlimitedTime(int $minutes = 0): void
    {
        if ($minutes === 0) {
            // Unlimited
            ini_set('memory_limit', '-1');
            ini_set('max_execution_time', '0');
            set_time_limit(0);
        } else {
            $seconds = $minutes * 60;

            ini_set('memory_limit', '2G');
            ini_set('max_execution_time', (string) $seconds);

            set_time_limit($seconds);
        }
    }
}


if (!function_exists('normalizeKhmerDigits')) {

    function normalizeKhmerDigits(string $text): string
    {
        return strtr($text, [
            '០' => '0',
            '១' => '1',
            '២' => '2',
            '៣' => '3',
            '៤' => '4',
            '៥' => '5',
            '៦' => '6',
            '៧' => '7',
            '៨' => '8',
            '៩' => '9',
        ]);
    }
}

if (!function_exists('fixKhmerYear')) {

    function fixKhmerYear(int $year): int
    {
        // Buddhist Era to Gregorian Year.
        return $year > 2400 ? $year - 543 : $year;
    }
}

if (!function_exists('extractKhmerDateRange')) {

    function extractKhmerDateRange(string $text): ?array
    {
        $text = normalizeKhmerDigits($text);

        $pattern = '/ថ្ងៃទី\s*(\d{1,2})\s*ខែ\s*(\d{1,2})\s*ឆ្នាំ\s*(\d{4})\s*ដល់\s*ថ្ងៃទី\s*(\d{1,2})\s*ខែ\s*(\d{1,2})\s*ឆ្នាំ\s*(\d{4})/u';

        if (!preg_match($pattern, $text, $matches)) {
            return null;
        }

        $fromDay = (int) $matches[1];
        $fromMonth = (int) $matches[2];
        $fromYear = fixKhmerYear((int) $matches[3]);

        $toDay = (int) $matches[4];
        $toMonth = (int) $matches[5];
        $toYear = fixKhmerYear((int) $matches[6]);

        if (
            !checkdate($fromMonth, $fromDay, $fromYear) ||
            !checkdate($toMonth, $toDay, $toYear)
        ) {
            return null;
        }

        return [
            'from' => sprintf(
                '%04d-%02d-%02d',
                $fromYear,
                $fromMonth,
                $fromDay
            ),

            'to' => sprintf(
                '%04d-%02d-%02d',
                $toYear,
                $toMonth,
                $toDay
            ),
        ];
    }
}

if (!function_exists('extractLACMSDate')) {

    function extractLACMSDate(string $text): string
    {
        $text = normalizeKhmerDigits($text);

        // Khmer date.
        if (preg_match(
            '/ថ្ងៃទី\s*(\d{1,2})\s*ខែ\s*(\d{1,2})\s*ឆ្នាំ\s*(\d{4})/u',
            $text,
            $matches
        )) {

            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = fixKhmerYear((int) $matches[3]);

            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        // YYYY-MM-DD.
        if (preg_match(
            '/\b(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})\b/',
            $text,
            $matches
        )) {

            $year = fixKhmerYear((int) $matches[1]);
            $month = (int) $matches[2];
            $day = (int) $matches[3];

            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        // DD/MM/YYYY.
        if (preg_match(
            '/\b(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{4})\b/',
            $text,
            $matches
        )) {

            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = fixKhmerYear((int) $matches[3]);

            if (checkdate($month, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        return '';
    }
}
