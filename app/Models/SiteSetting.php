<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    public const HOMEPAGE_BIKRAM_SAMBAT_DATE = 'homepage_bikram_sambat_date_enabled';

    public const BREAKING_TICKER_ENABLED = 'breaking_ticker_enabled';

    public const SITE_NAME = 'site_name';

    public const SITE_NAME_EN = 'site_name_en';

    public const SITE_SLOGAN = 'site_slogan';

    public const SITE_LOGO = 'site_logo';

    public const CONTACT_EMAIL = 'contact_email';

    public const CONTACT_PHONE = 'contact_phone';

    public const CONTACT_ADDRESS = 'contact_address';

    public const FACEBOOK_URL = 'facebook_url';

    public const TWITTER_URL = 'twitter_url';

    public const YOUTUBE_URL = 'youtube_url';

    public const FOOTER_ABOUT = 'footer_about';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        return $value !== null && $value !== '' ? $value : $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value]
        );
    }

    public static function homepageBikramSambatDateEnabled(): bool
    {
        return static::get(self::HOMEPAGE_BIKRAM_SAMBAT_DATE, '1') !== '0';
    }

    public static function breakingTickerEnabled(): bool
    {
        return static::get(self::BREAKING_TICKER_ENABLED, '1') !== '0';
    }

    public static function siteName(): string
    {
        return static::get(self::SITE_NAME, 'सहकारी खबर') ?: 'सहकारी खबर';
    }

    public static function siteNameEn(): string
    {
        return static::get(self::SITE_NAME_EN, 'Sahakari Khabar') ?: 'Sahakari Khabar';
    }

    public static function siteSlogan(): string
    {
        return static::get(self::SITE_SLOGAN, 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल') ?: 'नेपालको राष्ट्रिय सहकारी तथा वित्तीय समाचार पोर्टल';
    }

    public static function siteLogo(): string
    {
        return static::get(self::SITE_LOGO, 'image/logo.png') ?: 'image/logo.png';
    }

    public static function contactEmail(): string
    {
        return static::get(self::CONTACT_EMAIL, 'info@sahakarikhabar.com') ?: 'info@sahakarikhabar.com';
    }

    public static function contactPhone(): string
    {
        return static::get(self::CONTACT_PHONE, '+९७७-०१-४४०००००') ?: '+९७७-०१-४४०००००';
    }

    public static function contactAddress(): string
    {
        return static::get(self::CONTACT_ADDRESS, 'काठमाडौं, नेपाल') ?: 'काठमाडौं, नेपाल';
    }

    public static function facebookUrl(): string
    {
        return static::get(self::FACEBOOK_URL, 'https://www.facebook.com/') ?: 'https://www.facebook.com/';
    }

    public static function twitterUrl(): string
    {
        return static::get(self::TWITTER_URL, 'https://x.com/') ?: 'https://x.com/';
    }

    public static function youtubeUrl(): string
    {
        return static::get(self::YOUTUBE_URL, 'https://www.youtube.com/') ?: 'https://www.youtube.com/';
    }
}
