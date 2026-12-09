<?php

declare(strict_types=1);

use App\Services\HeroVariantService;
use App\Services\Media\ImageThumbnailService;
use App\Services\PromotionControlService;
use App\Services\PromotionSettingsService;
use App\Services\ServiceAreaRegions;

if (! function_exists('site_phone_display')) {
    function site_phone_display(): string
    {
        try {
            return app(PromotionControlService::class)->phoneDisplay();
        } catch (\Throwable) {
            return PromotionControlService::DEFAULT_PHONE_DISPLAY;
        }
    }
}

if (! function_exists('site_phone_tel')) {
    function site_phone_tel(): string
    {
        try {
            return app(PromotionControlService::class)->phoneTel();
        } catch (\Throwable) {
            return PromotionControlService::DEFAULT_PHONE_TEL;
        }
    }
}

if (! function_exists('hero_variant_default')) {
    /** Site-wide variant chosen on the admin dashboard, falling back to config. */
    function hero_variant_default(): string
    {
        try {
            return app(HeroVariantService::class)->variant();
        } catch (\Throwable) {
            $allowed = (array) config('hero.variants', ['old', 'new']);

            return in_array((string) config('hero.variant'), $allowed, true)
                ? (string) config('hero.variant')
                : 'new';
        }
    }
}

if (! function_exists('hero_variant')) {
    /**
     * Active hero block version: ?hero= override, then cookie, then the admin setting.
     */
    function hero_variant(): string
    {
        /** @var list<string> $allowed */
        $allowed = (array) config('hero.variants', ['old', 'new']);
        $default = hero_variant_default();

        try {
            $request = request();
        } catch (\Throwable) {
            return $default;
        }

        $override = strtolower(trim((string) $request->query('hero', '')));
        if (in_array($override, $allowed, true)) {
            return $override;
        }

        // ?hero=default drops the personal override, starting with this request.
        if ($override === 'default') {
            return $default;
        }

        $cookie = strtolower(trim((string) $request->cookie((string) config('hero.cookie', 'hero_variant'), '')));
        if (in_array($cookie, $allowed, true)) {
            return $cookie;
        }

        return $default;
    }
}

if (! function_exists('hero_is_new')) {
    function hero_is_new(): bool
    {
        return hero_variant() === 'new';
    }
}

if (! function_exists('home_brands_is_new')) {
    /**
     * Home page brand logos variant: `?new-brands=true` shows the overlay card
     * under the hero instead of the marquee strip. Preview-only switch.
     */
    function home_brands_is_new(): bool
    {
        try {
            $value = strtolower(trim((string) request()->query('new-brands', '')));
        } catch (\Throwable) {
            return false;
        }

        return in_array($value, ['1', 'true', 'yes', 'on'], true);
    }
}

if (! function_exists('family_hero_variant')) {
    /**
     * Microsoft-only redraw of a local hero. Regular visitors keep $source.
     * vinyl-windows.avif -> vinyl-windows-family.webp when that file exists.
     */
    function family_hero_variant(?string $source): ?string
    {
        if ($source === null || trim($source) === '') {
            return null;
        }

        $path = parse_url($source, PHP_URL_PATH);
        $path = ltrim(is_string($path) && $path !== '' ? $path : $source, '/');
        if (! str_starts_with($path, 'webflow-assets/images/')) {
            return null;
        }

        $absolute = public_path($path);
        $filename = pathinfo($absolute, PATHINFO_FILENAME);
        $filename = preg_replace('/-hero-bg-v1$/', '', (string) $filename) ?: $filename;
        $directory = dirname($absolute);
        $family = null;
        foreach (['avif', 'webp'] as $extension) {
            $candidate = $directory.DIRECTORY_SEPARATOR.$filename.'-family.'.$extension;
            if (is_file($candidate)) {
                $family = $candidate;
                break;
            }
        }
        if ($family === null) {
            return null;
        }

        $relative = str_replace('\\', '/', substr($family, strlen(rtrim(public_path(), '\\/')) + 1));
        $version = @filemtime($family) ?: 1;

        return '/'.$relative.'?v='.$version;
    }
}

if (! function_exists('family_hero_cycle')) {
    /**
     * Bing hero sequence: white family, then East Asian, then Hispanic.
     * Files live in a separate folder and crossfade only for Microsoft visitors.
     *
     * @return list<string>
     */
    function family_hero_cycle(?string $source): array
    {
        if ($source === null || trim($source) === '') {
            return [];
        }

        $path = parse_url($source, PHP_URL_PATH);
        $path = ltrim(is_string($path) && $path !== '' ? $path : $source, '/');
        if (! str_starts_with($path, 'webflow-assets/images/')) {
            return [];
        }

        $absolute = public_path($path);
        $filename = pathinfo($absolute, PATHINFO_FILENAME);
        $filename = preg_replace('/-hero-bg-v1$/', '', (string) $filename) ?: $filename;
        $directory = basename(dirname($absolute));
        $urls = [];
        foreach (['white', 'asian', 'hispanic'] as $group) {
            $found = null;
            foreach (['avif', 'webp'] as $extension) {
                $candidate = public_path("webflow-assets/images/bing-hero-cycle/{$group}/{$directory}/{$filename}.{$extension}");
                if (is_file($candidate)) {
                    $found = $candidate;
                    break;
                }
            }
            if ($found === null) {
                return [];
            }
            $relative = str_replace('\\', '/', substr($found, strlen(rtrim(public_path(), '\\/')) + 1));
            $version = @filemtime($found) ?: 1;
            $urls[] = '/'.$relative.'?v='.$version;
        }

        return $urls;
    }
}

if (! function_exists('family_hero_cycle_mobile')) {
    /**
     * Phone-sized left crop of the white family only.
     * The Asian and Hispanic frames are not referenced, so a phone does not download them.
     */
    function family_hero_cycle_mobile(?string $source): ?string
    {
        if ($source === null || trim($source) === '') {
            return null;
        }

        $path = parse_url($source, PHP_URL_PATH);
        $path = ltrim(is_string($path) && $path !== '' ? $path : $source, '/');
        if (! str_starts_with($path, 'webflow-assets/images/')) {
            return null;
        }

        $absolute = public_path($path);
        $filename = pathinfo($absolute, PATHINFO_FILENAME);
        $filename = preg_replace('/-hero-bg-v1$/', '', (string) $filename) ?: $filename;
        $directory = basename(dirname($absolute));
        $candidate = public_path("webflow-assets/images/bing-hero-cycle/mobile/{$directory}/{$filename}.avif");
        if (! is_file($candidate)) {
            return null;
        }

        $relative = str_replace('\\', '/', substr($candidate, strlen(rtrim(public_path(), '\\/')) + 1));
        $version = @filemtime($candidate) ?: 1;

        return '/'.$relative.'?v='.$version;
    }
}

if (! function_exists('hero_background_style')) {
    /**
     * Inline hero background. Where the three-family cycle exists, every visitor
     * gets it through --dw-family-hero. Older single redraws stay on --dw-family-hero
     * only when no cycle file is present.
     */
    function hero_background_style(?string $source, ?string $familySource = null): string
    {
        $url = thumbnail_url($source, 'hero_bg');
        $position = 'background-position:center center;background-size:cover;background-repeat:no-repeat;';
        $cycleSource = $familySource ?: $source;
        $cycle = family_hero_cycle($cycleSource);
        if ($cycle === [] && $familySource !== null) {
            $cycle = family_hero_cycle($source);
        }
        $family = family_hero_variant($cycleSource);
        if ($family === null && $familySource !== null) {
            $family = family_hero_variant($source);
        }
        if ($family === null && $cycle === []) {
            return "background-image:url('{$url}');{$position}";
        }

        // The old photo stays in an unused variable for everyone else.
        // Microsoft uses the family file, or the white → Asian → Hispanic cycle.
        if ($cycle !== []) {
            $mobile = family_hero_cycle_mobile($cycleSource);
            if ($mobile === null && $familySource !== null) {
                $mobile = family_hero_cycle_mobile($source);
            }
            $mobileVar = $mobile !== null ? "--dw-family-hero-m:url('{$mobile}');" : '';

            return "--dw-hero:url('{$url}');--dw-family-hero:url('{$cycle[0]}');--dw-family-hero-b:url('{$cycle[1]}');--dw-family-hero-c:url('{$cycle[2]}');{$mobileVar}{$position}";
        }

        return "--dw-hero:url('{$url}');--dw-family-hero:url('{$family}');{$position}";
    }
}

if (! function_exists('brand_strip_items')) {
    /**
     * Brand logos shown on the home page strip (and its overlay variant).
     *
     * @return list<array{href: string, image: string, alt: string}>
     */
    function brand_strip_items(): array
    {
        return [
            ['href' => '/brands/marvin', 'image' => '/webflow-assets/images/6915aaca08003de3e1e57018_marvin-logo-black.svg', 'alt' => 'Marvin'],
            ['href' => '/brands/milgard', 'image' => '/webflow-assets/images/6915aaea85f921adbca8a4e7_milgard.svg', 'alt' => 'Milgard'],
            ['href' => '/brands/anlin', 'image' => '/webflow-assets/images/6915c80af96503367881f15f_anlin2.svg', 'alt' => 'Anlin'],
            ['href' => '/brands/jeld-wen', 'image' => '/webflow-assets/images/6915aa60264a3c99f69524c6_jv.svg', 'alt' => 'Jeld Wen'],
            ['href' => '/brands/andersen', 'image' => '/webflow-assets/images/6915aaaa3027924fb18fb47c_andersen_logo_tm_rectangle_rgb.svg', 'hero_image' => '/webflow-assets/images/andersen-wordmark.svg', 'alt' => 'Andersen'],
            ['href' => '/brands/all-weather-architectural-aluminum', 'image' => '/webflow-assets/images/6915bedcc5e0152198130ace_footer-logo__1__2-removebg-preview.avif', 'alt' => 'All Weather'],
            ['href' => '/brands/western-window-systems', 'image' => '/webflow-assets/images/6915b390bad100b6e6176ea7_westerngroup.svg', 'alt' => 'Western Window Systems'],
            ['href' => '/brands/alside', 'image' => '/webflow-assets/images/6915b29da8bcdcb16ec593b6_alside-logo.svg', 'alt' => 'Alside'],
            ['href' => '/brands/simonton', 'image' => '/webflow-assets/images/6915aa3a24afaaa0a93dd455_Simonton_PrimaryLogo_Inline_RGB_Gradient_0822-1-2048x427.avif', 'alt' => 'Simonton'],
            ['href' => '/brands/italwindows', 'image' => '/webflow-assets/images/6915bd3fcaf3c1f1ff04d9dd_italwindows.svg', 'alt' => 'Italwindows'],
            ['href' => '/brands/ply-gem', 'image' => '/webflow-assets/images/6915aa80238022f9197f6973_pl.svg', 'alt' => 'Ply Gem'],
        ];
    }
}

if (! function_exists('service_area_phone')) {
    /**
     * Local number for a service area, or null when the city has no dedicated
     * region or its region number equals the general site number.
     *
     * @return array{key: string, label: string, phone_display: string, phone_tel: string}|null
     */
    function service_area_phone(?string $citySlug): ?array
    {
        try {
            $regions = app(ServiceAreaRegions::class);
            $region = $regions->forCitySlug($citySlug);

            if ($region === null || $region['phone_tel'] === '' || $region['phone_tel'] === site_phone_tel()) {
                return null;
            }

            return $region;
        } catch (\Throwable) {
            return null;
        }
    }
}

if (! function_exists('webflow_image_url')) {
    /**
     * Resolve Webflow CDN or legacy image paths to a working local URL when possible.
     */
    function webflow_image_url(?string $source): string
    {
        if ($source === null || ($source = trim($source)) === '') {
            return '';
        }

        $alsideLogo = '6915b29da8bcdcb16ec593b6_alside-logo.svg';

        if (str_contains($source, '6915b29da8bcdcb16ec593b6')) {
            $local = public_path('webflow-assets/images/'.$alsideLogo);
            if (is_file($local)) {
                return '/webflow-assets/images/'.$alsideLogo;
            }
        }

        $path = parse_url($source, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return $source;
        }

        $basename = basename($path);
        if ($basename === '') {
            return $source;
        }

        $decodedBasename = rawurldecode($basename);
        $candidates = array_unique([
            $basename,
            $decodedBasename,
            str_replace(' ', '%20', $decodedBasename),
            \App\Support\WebflowAssetName::basename($source),
        ]);

        foreach ($candidates as $name) {
            $file = public_path('webflow-assets/images/'.$name);
            if (is_file($file)) {
                return '/webflow-assets/images/'.$name;
            }
        }

        // Last resort: sanitized WebflowAssetName path even if basename variants failed above.
        $sanitized = \App\Support\WebflowAssetName::localUrl($source);
        if ($sanitized !== '') {
            $path = ltrim((string) parse_url($sanitized, PHP_URL_PATH), '/');
            if ($path !== '' && is_file(public_path($path))) {
                return $sanitized;
            }
        }

        return $source;
    }
}

if (! function_exists('thumbnail_url')) {
    /**
     * Return a cached, resized image URL when the source is larger than the preset.
     *
     * @param  string|int  $presetOrWidth  Preset name (e.g. "card") or max width in pixels
     */
    function thumbnail_url(?string $source, string|int $presetOrWidth = 'card', ?int $height = null): string
    {
        return app(ImageThumbnailService::class)->url($source, $presetOrWidth, $height);
    }
}

if (! function_exists('thumbnail_responsive')) {
    /**
     * @return array{src: string, srcset: string|null, sizes: string|null}
     */
    function thumbnail_responsive(
        ?string $source,
        string|int $presetOrWidth = 'card',
        ?int $displayWidth = null,
        ?int $height = null,
        ?string $sizes = null,
    ): array {
        return app(ImageThumbnailService::class)->responsive($source, $presetOrWidth, $displayWidth, $height, $sizes);
    }
}

if (! function_exists('promotion_date')) {
    /** Formats: us-short, us-short-no-year, long */
    function promotion_date(string $format = 'us-short'): string
    {
        $date = app(PromotionControlService::class)->endDate();
        if ($date !== null) {
            return app(PromotionSettingsService::class)->format($date, $format);
        }

        return app(PromotionSettingsService::class)->formatGlobal($format);
    }
}

if (! function_exists('promotion_name')) {
    function promotion_name(): string
    {
        return app(PromotionControlService::class)->globalPromotionName();
    }
}

if (! function_exists('promotion_percent_label')) {
    function promotion_percent_label(): string
    {
        return app(PromotionControlService::class)->globalDiscountLabel();
    }
}

if (! function_exists('promotion_category')) {
    function promotion_category(): string
    {
        $path = trim(request()->path(), '/');

        if (preg_match('/^(doors(?:\/|$)|door-brands(?:\/|$)|door-types(?:\/|$))/', $path) === 1) {
            return 'doors';
        }

        if (preg_match('/^(windows(?:\/|$)|brands(?:\/|$)|brand-collections(?:\/|$)|window-type(?:\/|$)|window-replacement(?:\/|$))/', $path) === 1) {
            return 'windows';
        }

        return 'general';
    }
}

if (! function_exists('bing_offer_units')) {
    /**
     * What the 3+ project discount is counted in on the current page.
     */
    function bing_offer_units(): string
    {
        return match (promotion_category()) {
            'doors' => 'doors',
            'windows' => 'windows',
            default => 'windows or doors',
        };
    }
}

if (! function_exists('bing_offer_percent')) {
    function bing_offer_percent(): int
    {
        return app(PromotionControlService::class)->globalDiscountPercent();
    }
}

if (! function_exists('bing_offer_end_date')) {
    /**
     * Short promo end date ("Oct 25"), or '' when no end date is configured.
     */
    function bing_offer_end_date(): string
    {
        return trim(promotion_date('us-short-no-year'));
    }
}

if (! function_exists('bing_offer_savings')) {
    /**
     * Example saving for a minimum (3-unit) project at the page's promo price.
     *
     * @param  array{base?: string, final?: string}|null  $pricing
     * @return array{units: int, base: int, final: int, save: int}|null
     */
    function bing_offer_savings(?array $pricing, int $units = 3): ?array
    {
        if (! is_array($pricing)) {
            return null;
        }

        $amount = fn (mixed $value): int => (int) round((float) preg_replace('/[^\d.]/', '', (string) $value));
        $base = $amount($pricing['base'] ?? '');
        $final = $amount($pricing['final'] ?? '');
        if ($base <= 0 || $final <= 0 || $final >= $base) {
            return null;
        }

        return [
            'units' => $units,
            'base' => $base,
            'final' => $final,
            'save' => ($base - $final) * $units,
        ];
    }
}

if (! function_exists('site_css_bundle_url')) {
    /**
     * Concatenate several public CSS files into a single hash-named bundle
     * so the page loads one stylesheet instead of many render-blocking ones.
     * The bundle is rebuilt automatically whenever a source file changes.
     *
     * @param  list<string>  $publicPaths  Paths relative to public/ (all url() refs must be absolute)
     */
    function site_css_bundle_url(array $publicPaths, string $name = 'site'): string
    {
        $sources = [];
        $latest = 0;

        foreach ($publicPaths as $relative) {
            $file = public_path($relative);
            if (is_file($file)) {
                $sources[] = $file;
                $latest = max($latest, (int) filemtime($file));
            }
        }

        if ($sources === []) {
            return '';
        }

        $version = substr(md5(implode('|', $publicPaths).'|'.$latest), 0, 12);
        $bundleDir = public_path('build/css');
        $bundleFile = $bundleDir.'/'.$name.'-'.$version.'.css';

        if (! is_file($bundleFile)) {
            if (! is_dir($bundleDir)) {
                @mkdir($bundleDir, 0755, true);
            }

            $css = '';
            foreach ($sources as $file) {
                $css .= '/* '.basename($file)." */\n".file_get_contents($file)."\n";
            }

            $tmp = $bundleFile.'.'.getmypid().'.tmp';
            file_put_contents($tmp, $css);
            if (! @rename($tmp, $bundleFile)) {
                @unlink($tmp);
            }

            foreach (glob($bundleDir.'/'.$name.'-*.css') ?: [] as $old) {
                if ($old !== $bundleFile) {
                    @unlink($old);
                }
            }
        }

        return '/build/css/'.$name.'-'.$version.'.css';
    }
}

if (! function_exists('brand_sidebar_has_series')) {
    /**
     * @param  iterable<int, array{visible?: bool, collections?: iterable<mixed>}>|null  $groups
     */
    function brand_sidebar_has_series(mixed $groups = null): bool
    {
        return collect($groups ?? [])->contains(function ($group): bool {
            if (! is_array($group) || empty($group['visible'])) {
                return false;
            }

            $collections = $group['collections'] ?? [];

            return (is_countable($collections) ? count($collections) : 0) > 0;
        });
    }
}

if (! function_exists('promotion_home_html')) {
    function promotion_home_html(?string $category = null): string
    {
        return app(PromotionControlService::class)->homePriceHtml($category ?? promotion_category());
    }
}

if (! function_exists('promotion_hero_mobile_price_tag_html')) {
    function promotion_hero_mobile_price_tag_html(
        ?string $heroPricingHtml = null,
        bool $isCollection = false,
        bool $isWindowType = false,
        ?array $pricing = null,
        string $suffix = 'per window installed',
    ): string {
        return app(PromotionControlService::class)->resolveHeroMobilePriceTagHtml(
            $heroPricingHtml,
            $isCollection,
            $isWindowType,
            $pricing,
            $suffix,
        );
    }
}

if (! function_exists('screen_size_from_request')) {
    /**
     * Device screen size captured on the visitor's first page view.
     * Values outside a real display range are dropped.
     *
     * @return array{screen_width: int|null, screen_height: int|null}
     */
    function screen_size_from_request(): array
    {
        $width = (int) request()->input('screen_width');
        $height = (int) request()->input('screen_height');
        $valid = static fn (int $value): bool => $value >= 200 && $value <= 8000;

        return [
            'screen_width' => $valid($width) ? $width : null,
            'screen_height' => $valid($height) ? $height : null,
        ];
    }
}

if (! function_exists('tracking_ids_from_request')) {
    /**
     * First-party visitor and session ids from the browser tracker.
     * Invalid values are dropped so a bad id never rejects a lead or visit.
     *
     * @return array{visitor_id: string|null, session_id: string|null}
     */
    function tracking_ids_from_request(): array
    {
        $valid = static function (string $value): ?string {
            if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value) !== 1) {
                return null;
            }

            return strtolower($value);
        };

        return [
            'visitor_id' => $valid(trim((string) request()->input('visitor_id'))),
            'session_id' => $valid(trim((string) request()->input('session_id'))),
        ];
    }
}
