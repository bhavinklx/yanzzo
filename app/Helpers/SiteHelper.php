<?php

namespace App\Helpers;

use App\Models\Category;
use App\Models\Chat;
use App\Models\Pages;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteHelper
{
    private static array $unreadCountCache = [];

    /**
     * Load global settings once per cache window and define constants safely.
     */
    public static function loadSettings(): void
    {
        date_default_timezone_set('Asia/Kolkata');

        $settings = Cache::remember('yanzzo_settings', 300, function () {
            return Setting::pluck('setting_value', 'setting_name')->toArray();
        });

        foreach ($settings as $name => $value) {
            if ($name !== '' && !defined($name)) {
                define($name, $value);
            }
        }
    }

    /**
     * Retrieve cached frontend header & footer navigation data.
     */
    public static function getNavigationData(): array
    {
        return Cache::remember('yanzzo_navigation_v1', 300, function () {
            $headerPages = Pages::where([
                'page_parent' => 0,
                'page_status' => '1',
                'page_header_status' => '1',
            ])->orderBy('page_order')->get();

            $subPagesByParent = Pages::where('page_parent', '>', 0)
                ->where('page_status', '1')
                ->where('page_header_status', '1')
                ->orderBy('page_order')
                ->get()
                ->groupBy('page_parent');

            $headerCategories = Category::where([
                'category_parent' => 0,
                'category_status' => '1',
            ])->orderBy('category_title', 'ASC')->get();

            $footerColumns = [
                'quick' => Pages::where(['page_parent' => 0, 'page_status' => '1', 'page_footer_status' => '1'])
                    ->whereIn('page_id', [1, 2, 3, 5])
                    ->orderBy('page_order')
                    ->get(),
                'support' => Pages::where(['page_parent' => 0, 'page_status' => '1', 'page_footer_status' => '1'])
                    ->whereIn('page_id', [7, 8, 9, 12])
                    ->orderBy('page_order')
                    ->get(),
                'other' => Pages::where(['page_parent' => 0, 'page_status' => '1', 'page_footer_status' => '1'])
                    ->whereIn('page_id', [4, 6])
                    ->orderBy('page_order')
                    ->get(),
            ];

            return [
                'headerPages' => $headerPages,
                'subPagesByParent' => $subPagesByParent,
                'headerCategories' => $headerCategories,
                'footerColumns' => $footerColumns,
            ];
        });
    }

    /**
     * Memoize unread chat count per request so header & dashboard menus don't duplicate queries.
     */
    public static function getUnreadChatCount(?int $customerId): int
    {
        if (!$customerId || $customerId <= 0) {
            return 0;
        }

        if (!isset(self::$unreadCountCache[$customerId])) {
            self::$unreadCountCache[$customerId] = Chat::where('receiver_id', $customerId)
                ->where('is_read', false)
                ->count();
        }

        return self::$unreadCountCache[$customerId];
    }

    /**
     * Strip dangerous HTML tags and event handlers while preserving safe formatting tags.
     */
    public static function sanitizeHtml(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Remove dangerous blocks with their inner contents first
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|svg)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html);
        $allowed = '<p><br><ul><ol><li><strong><b><em><i><u><table><thead><tbody><tr><th><td><h3><h4><h5><blockquote>';
        $clean = strip_tags($clean ?? '', $allowed);

        // Strip inline JS event handlers and javascript: URIs
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $clean);

        return trim($clean ?? '');
    }

    /**
     * Resolve customer avatar URL cleanly without checking disk repeatedly when empty.
     */
    public static function getCustomerAvatarUrl(?string $filename): string
    {
        if (!empty($filename) && is_file(public_path('uploads/customer/' . basename($filename)))) {
            return asset('uploads/customer/' . basename($filename));
        }

        return asset('image/avatar-01.jpg');
    }

    /**
     * Build cache-busted asset URL using filemtime instead of time().
     */
    public static function versionedAsset(string $relativePath): string
    {
        $cleanPath = ltrim($relativePath, '/');
        $fullPath = public_path($cleanPath);
        $version = is_file($fullPath) ? filemtime($fullPath) : '1';

        return asset($cleanPath) . '?v=' . $version;
    }

    /**
     * Flush cached settings/navigation when admin updates them.
     */
    public static function clearSiteCache(): void
    {
        Cache::forget('yanzzo_settings');
        Cache::forget('yanzzo_navigation_v1');
    }
}
