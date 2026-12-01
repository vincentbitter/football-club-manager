<?php

// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

class FCManager_MatchStatus
{
    public const UNKNOWN = 'unknown';
    public const PLANNED = 'planned';
    public const STARTED = 'started';
    public const PLAYED = 'played';
    public const CANCELLED = 'cancelled';

    public static function values(): array
    {
        return [
            self::UNKNOWN,
            self::PLANNED,
            self::STARTED,
            self::PLAYED,
            self::CANCELLED,
        ];
    }

    public static function __(string $value): string
    {
        switch (strtolower($value)) {
            case self::UNKNOWN:
                return __('Unknown', 'football-club-manager');
            case self::PLANNED:
                return __('Planned', 'football-club-manager');
            case self::STARTED:
                return __('Started', 'football-club-manager');
            case self::PLAYED:
                return __('Played', 'football-club-manager');
            case self::CANCELLED:
                return __('Cancelled', 'football-club-manager');
            default:
                return $value;
        }
    }

    public static function esc_html_e(string $value): void
    {
        echo esc_html(self::__($value));
    }

    public static function allows_scores(string $value): bool
    {
        return in_array($value, [self::UNKNOWN, self::STARTED, self::PLAYED], true);
    }
}
