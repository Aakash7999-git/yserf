<?php

declare(strict_types=1);

namespace Yserf\Core;

final class Translator
{
    private static string $lang = 'en';
    private static array $messages = [];

    public static function init(): void
    {
        $requested = $_GET['lang'] ?? null;
        if ($requested === 'en' || $requested === 'hi') {
            $_SESSION['yserf_lang'] = $requested;
            setcookie('yserf_lang', $requested, [
                'expires' => time() + 86400 * 30,
                'path' => '/',
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }

        $sessionLang = $_SESSION['yserf_lang'] ?? ($_COOKIE['yserf_lang'] ?? 'en');
        self::$lang = ($sessionLang === 'hi') ? 'hi' : 'en';

        $baseDir = dirname(__DIR__, 2);
        $file = $baseDir . '/resources/lang/' . self::$lang . '.php';
        if (is_file($file)) {
            self::$messages = require $file;
        }
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    public static function isHindi(): bool
    {
        return self::$lang === 'hi';
    }

    public static function get(string $key, ?string $fallback = null): string
    {
        return (string) (self::$messages[$key] ?? ($fallback ?? $key));
    }

    public static function bi(string $en, ?string $hi = null): string
    {
        if (self::$lang === 'hi' && $hi !== null && trim($hi) !== '') {
            return $hi;
        }
        return $en;
    }

    /**
     * Translate recurring institutional taxonomy, duration, skill level, eligibility,
     * and mode labels when Hindi is active, returning the original string in English.
     */
    public static function labelBi(string $value): string
    {
        if (self::$lang !== 'hi' || trim($value) === '') {
            return $value;
        }
        static $map = [
            // Skill levels
            'Beginner' => 'प्रारंभिक (Beginner)',
            'Intermediate' => 'मध्यम (Intermediate)',
            'Advanced' => 'उन्नत (Advanced)',
            // Durations
            '4 Weeks' => '4 सप्ताह',
            '6 Weeks' => '6 सप्ताह',
            '8 Weeks' => '8 सप्ताह',
            '2 Months' => '2 माह',
            '3 Months' => '3 माह',
            '4 Months' => '4 माह',
            '5 Months' => '5 माह',
            '6 Months' => '6 माह',
            '8 Months' => '8 माह',
            '10 Months' => '10 माह',
            // Delivery modes & Certificates
            'Hybrid / Classroom' => 'हाइब्रिड / कक्षा शिक्षण',
            'Hybrid' => 'हाइब्रिड',
            'Classroom' => 'कक्षा आधारित',
            'YSERF QR Certificate' => 'YSERF क्यूआर प्रमाणपत्र',
            // Eligibilities (8 institutional tracks)
            '10th / 12th Pass' => '10वीं / 12वीं उत्तीर्ण',
            '12th / Graduate / Tech Learners' => '12वीं / स्नातक / तकनीकी शिक्षार्थी',
            '10th Pass & Creative Learners' => '10वीं उत्तीर्ण एवं रचनात्मक शिक्षार्थी',
            '12th / Graduate / Aspiring Educators' => '12वीं / स्नातक / भावी शिक्षक',
            '8th / 10th / 12th & Youth/Women' => '8वीं / 10वीं / 12वीं तथा युवा एवं महिलाएँ',
            'UG / PG / PhD Scholars & Faculty' => 'स्नातक / स्नातकोत्तर / पीएचडी शोधार्थी एवं संकाय',
            'Open to Students, SHGs & Volunteers' => 'विद्यार्थियों, स्व-सहायता समूहों एवं स्वयंसेवकों हेतु खुला',
            '12th / Graduate / Job Seekers' => '12वीं / स्नातक / रोज़गार इच्छुक अभ्यर्थी',
            // Clusters
            'Education & Tech' => 'शिक्षा एवं तकनीक',
            'Social & Health' => 'समाज एवं स्वास्थ्य',
            'Rural & Green' => 'ग्रामीण एवं पर्यावरण',
            'Youth & Awards' => 'युवा एवं सम्मान',
            // Award groups
            'Awards & Honours' => 'पुरस्कार एवं सम्मान',
            'Fellowships & Scholarships' => 'फ़ेलोशिप एवं छात्रवृत्तियाँ',
            'Certifications' => 'प्रमाणपत्र एवं सम्मान',
            // Event types
            'fdp' => 'संकाय विकास (FDP)',
            'seminar' => 'संगोष्ठी',
            'conference' => 'सम्मेलन',
            // Research categories
            'Journal Article' => 'जर्नल शोध पत्र',
            'Research Project' => 'अनुसंधान परियोजना',
            'Thesis / Dissertation' => 'शोध प्रबंध / थीसिस',
        ];
        if (isset($map[$value])) {
            return $map[$value];
        }
        $lower = strtolower(trim($value));
        return $map[$lower] ?? $value;
    }
}
