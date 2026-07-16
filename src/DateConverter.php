<?php

namespace Rad\Test;

/**
 * Date converter utility for Persian (Jalali/Shamsi) calendar conversion
 */
class DateConverter
{
    /**
     * Convert Gregorian date to Persian (Shamsi/Jalali) date
     *
     * @param string $date String representing a Gregorian date
     * @param string $format Output format (default: 'Y-m-d')
     * @param string $inputFormat Expected input format
     * @return string Persian date in specified format
     * @throws \Exception
     */
    public static function toShamsi(string $date, string $format = 'Y-m-d', string $inputFormat = 'Y-m-d'): string
    {
        $timestamp = self::parseDateToTimestamp($date, $inputFormat);
        
        if ($timestamp === false) {
            throw new \Exception("Invalid date format: {$date}");
        }
        
        $jalali = self::gregorianToJalali($timestamp);
        
        return self::formatJalaliDate($jalali, $format);
    }
    
    /**
     * Convert Persian date to Gregorian date
     *
     * @param string $date String representing a Persian date
     * @param string $format Input format of Persian date (default: 'Y-m-d')
     * @param string $outputFormat Desired Gregorian output format
     * @return string Gregorian date in specified format
     * @throws \Exception
     */
    public static function toGregorian(string $date, string $format = 'Y-m-d', string $outputFormat = 'Y-m-d'): string
    {
        $timestamp = self::parsePersianDateToTimestamp($date, $format);
        
        if ($timestamp === false) {
            throw new \Exception("Invalid Persian date format: {$date}");
        }
        
        return date($outputFormat, $timestamp);
    }
    
    /**
     * Parse date string to Unix timestamp based on input format
     */
    private static function parseDateToTimestamp(string $date, string $format): int|false
    {
        // Handle Persian numeric characters and convert to English
        $date = self::convertPersianToEnglish($date);
        
        // Parse common Persian date separators
        $date = str_replace(['/', '//', 'ی', 'ا', 'د', 'ه', 'و', 'س', 'چ', 'پ', 'ک', 'ب', 'م', 'ن', 'ت', 'ص', 'ض', 'ع', 'غ', 'ف', 'ق', 'ر', 'ش', 'ی', 'آ', 'ة', 'ئ'], 
                            ['-', '-', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'ة', 'ئ'], 
                            $date);
        
        $date = trim($date);
        
        // Try different formats
        $formats = [
            'Y-m-d',
            'Y/m/d',
            'Y-m-d H:i:s',
            'Y/m/d H:i:s',
            'd-m-Y',
            'd/m/Y',
        ];
        
        foreach ($formats as $fmt) {
            $ts = \DateTime::createFromFormat($fmt, $date);
            if ($ts !== false) {
                return $ts->getTimestamp();
            }
        }
        
        // Fallback to strtotime
        return strtotime($date) !== false ? strtotime($date) : false;
    }
    
    /**
     * Parse Persian date string to timestamp
     */
    private static function parsePersianDateToTimestamp(string $date, string $format): int|false
    {
        $date = self::convertPersianToEnglish($date);
        
        // Convert Persian separators to English
        $date = str_replace(['/', '//'], '-', $date);
        $date = trim($date);
        
        // Convert Persian numbers in format string
        $format = self::convertPersianToEnglish($format);
        
        $parsed = \DateTime::createFromFormat($format, $date);
        
        if ($parsed !== false) {
            // Convert Jalali to Gregorian timestamp
            $parts = explode('-', $date);
            if (count($parts) === 3) {
                [$y, $m, $d] = $parts;
                $gregorianTimestamp = self::jalaliToGregorianTimestamp((int)$y, (int)$m, (int)$d);
                if ($gregorianTimestamp !== false) {
                    return $gregorianTimestamp;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Convert Persian numeric characters to English
     */
    private static function convertPersianToEnglish(string $str): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        
        return str_replace($persian, $english, $str);
    }
    
    /**
     * Convert Gregorian timestamp to Jalali date
     * Returns array [year, month, day]
     */
    private static function gregorianToJalali(int $timestamp): array
    {
        $date = new \DateTime();
        $date->setTimestamp($timestamp);
        
        $gy = (int)$date->format('Y');
        $gm = (int)$date->format('n');
        $gd = (int)$date->format('j');
        
        return self::gregorianToJalaliNumber($gy, $gm, $gd);
    }
    
    /**
     * Convert Gregorian number date to Jalali
     * Algorithm based on jalali calendar conversion
     */
    private static function gregorianToJalaliNumber(int $gy, int $gm, int $gd): array
    {
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        
        if ($gm > 2) {
            $gy2 = $gy + 1;
        } else {
            $gy2 = $gy;
        }
        
        $days = 355666 + (365 * $gy) + intval($gy2 / 4) - intval($gy2 / 100) + intval($gy2 / 400) + intval(floor(($gm - 1) * 30.57)) + $gd;
        $jy = -1595 + (33 * intval($days / 12053));
        $days %= 12053;
        $jy += 4 * intval($days / 1461);
        $days %= 1461;
        
        if ($days > 365) {
            $jy += intval(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }
        
        $jm = ($days < 186) ? 1 + intval($days / 31) : 7 + intval(($days - 186) / 30);
        $jd = 1 + (($days < 186) ? $days % 31 : ($days - 186) % 30);
        
        return [$jy, $jm, $jd];
    }
    
    /**
     * Convert Jalali to Gregorian timestamp
     */
    private static function jalaliToGregorianTimestamp(int $jy, int $jm, int $jd): int|false
    {
        $gy = 1925 + $jy - 1595;
        $days = 365 * $gy + intval($jy / 33) * 8 + intval(($jy % 33 + 3) / 4);
        
        if ($gy > 1925) {
            $days += 159;
            if ($jm > 6) {
                $days += 186;
                $days += 30 * ($jm - 7);
            } else {
                $days += 31 * ($jm - 1);
            }
        } else {
            $days += 159;
            if ($jm > 6) {
                $days += 186;
                $days += 30 * ($jm - 7);
            } else {
                $days += 31 * ($jm - 1);
            }
        }
        
        $days += $jd;
        $gy = 1925 + $jy - 1595;
        
        if ($days > 365) {
            $gy += intval($days / 365);
            $days %= 365;
        }
        
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $Leap = (($gy % 4 == 0) and ($gy % 100 != 0)) or (($gy % 400 == 0) and ($gy > 1583));
        
        for ($i = 0; $i < 12; $i++) {
            $v = $g_d_m[$i];
            if ($i == 2 && $Leap) {
                $v += 1;
            }
            $v2 = $g_d_m[$i + 1];
            if ($i == 2 && $Leap) {
                $v2 += 1;
            }
            if ($days >= $v && $days < $v2) {
                $gm = $i + 1;
                $gd = $days - $v;
                break;
            }
        }
        
        try {
            $date = new \DateTime();
            $date->setDate($gy, $gm, $gd);
            return $date->getTimestamp();
        } catch (\Exception $e) {
            return false;
        }
    }
    
    /**
     * Format Jalali date according to format string
     */
    private static function formatJalaliDate(array $jalali, string $format): string
    {
        [$y, $m, $d] = $jalali;
        
        $format = str_replace(['Y', 'm', 'd'], [$y, $m, $d], $format);
        $format = str_replace(['jY', 'jm', 'jd'], [$y, $m, $d], $format);
        
        // Format month name
        $monthNames = [
            1 => 'فروردین', 2 => 'ارديبهشت', 3 => 'خرداد', 4 => 'تير',
            5 => 'مرداد', 6 => 'شهريور', 7 => 'مهر', 8 => 'آبان', 9 => 'آذر', 10 => 'دی',
            11 => 'بهمن', 12 => 'اسفند'
        ];
        
        $shortMonthNames = [
            1 => 'فر', 2 => 'ار', 3 => 'خر', 4 => 'تیر',
            5 => 'مر', 6 => 'شه', 7 => 'مهر', 8 => 'آب', 9 => 'آذ', 10 => 'دی',
            11 => 'به', 12 => 'اس'
        ];
        
        $format = str_replace(['M', 'F'], [$monthNames[$m] ?? '', $monthNames[$m] ?? ''], $format);
        $format = str_replace(['D', 'l'], ['\'', ''], $format);
        
        return $format;
    }
}
