<?php

declare(strict_types=1);

namespace App\Support;

use App\Services\Seo\PageMetadata;

/**
 * Paid-search comparison landing. Competitor names render only from this list.
 * Any other ?vs= value falls back to the generic page and is never printed.
 */
final class CompetitorCompare
{
    /**
     * @return list<array{slug: string, name: string, doors: bool}>
     */
    public static function all(): array
    {
        return [
            ['slug' => 'bay-area-window-pros', 'name' => 'Bay Area Window Pros', 'doors' => false],
            ['slug' => 'alexander-window', 'name' => 'Alexander Window Company', 'doors' => false],
            ['slug' => 'sunlight-windows', 'name' => 'Sunlight Window & Door Systems', 'doors' => false],
            ['slug' => 'west-coast-windows', 'name' => 'West Coast Windows & Doors', 'doors' => false],
            ['slug' => 'custom-exteriors', 'name' => 'Custom Exteriors', 'doors' => false],
            ['slug' => 'caldwells-doors', 'name' => "Caldwell's Doors", 'doors' => true],
            ['slug' => 'cr-windows', 'name' => 'CR Windows', 'doors' => false],
            ['slug' => 'brothers-windows', 'name' => 'Brothers Windows & Doors', 'doors' => false],
            ['slug' => 'cal-coast', 'name' => 'Cal Coast Window & Door', 'doors' => false],
            ['slug' => 'my-window-door', 'name' => 'My Window & Door Solutions', 'doors' => false],
            ['slug' => 'truitt-white', 'name' => 'Truitt & White', 'doors' => false],
            ['slug' => 'renewal-by-andersen', 'name' => 'Renewal by Andersen', 'doors' => false],
        ];
    }

    /**
     * @return array{slug: string, name: string, doors: bool}|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::all() as $competitor) {
            if ($competitor['slug'] === $slug) {
                return $competitor;
            }
        }

        return null;
    }

    public static function acceptedSlug(?string $value): string
    {
        $slug = strtolower(trim((string) $value));
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug) ?? '';
        if ($slug === '' || $slug === 'generic' || self::find($slug) === null) {
            return 'generic';
        }

        return $slug;
    }

    public static function messageLabel(string $slug): string
    {
        return self::find($slug)['name'] ?? 'other installers';
    }

    /**
     * @return array<string, mixed>
     */
    public static function resolve(?string $vs): array
    {
        $slug = self::acceptedSlug($vs);
        $competitor = self::find($slug);

        if ($competitor === null) {
            return self::present(null);
        }

        return self::present($competitor);
    }

    /**
     * @param  array{slug: string, name: string, doors: bool}|null  $competitor
     * @return array<string, mixed>
     */
    private static function present(?array $competitor): array
    {
        $name = $competitor['name'] ?? null;
        $doors = (bool) ($competitor['doors'] ?? false);
        $named = $name !== null;

        $description = 'Comparing window and door installers in the Bay Area? See how Deluxe Windows compares: 30+ years, CA Lic. #695262, AAMA-certified installers, lifetime transferable warranty.';

        return [
            'slug' => $competitor['slug'] ?? 'generic',
            'name' => $name,
            'doors' => $doors,
            'eyebrow' => $doors
                ? 'Comparing door companies?'
                : ($named ? 'Comparing your options?' : 'Comparing window & door installers?'),
            'h1' => $named
                ? 'Comparing Deluxe Windows and '.$name.'?'
                : 'How Does Deluxe Windows Compare?',
            'lede' => $doors
                ? 'Before you sign with a door company, compare who installs the opening, which brands you can choose, and whether the warranty covers labor. Here is how Deluxe Windows stacks up.'
                : ($named
                    ? 'Smart move. Get quotes from both. Here is what to check side by side — and how Deluxe Windows stacks up on experience, installation, warranty, and price.'
                    : 'Smart move. Before you sign with anyone, see what to check — and how Deluxe Windows stacks up on experience, installation, warranty, and price.'),
            'compare_title' => $named
                ? 'Deluxe Windows vs. '.$name.': What to Check'
                : 'What to Compare Before You Choose an Installer',
            'compare_intro' => $doors
                ? 'The door slab is only half the job. The frame, the installers, and who stands behind the labor are what you live with every day.'
                : 'The window is only half the job. Installation, warranty, and who stands behind the work are what you will live with for the next 20+ years.',
            'ask_column' => $named ? 'Ask '.$name : 'Ask any other installer',
            'band_title' => $named
                ? 'Have a Quote from '.$name.'? Get a Free Second Opinion.'
                : 'Already Have a Quote? Get a Free Second Opinion.',
            'band_text' => 'Send us any window or door quote. We will go through it line by line — products, glass, installation method, warranty — and tell you honestly whether it is a good deal. If we can do better, we will show you how.',
            'final_title' => $named
                ? 'Get Both Quotes. Then Decide.'
                : 'Compare for Yourself — the Estimate Is Free',
            'title' => $named
                ? 'Deluxe Windows vs. '.$name.' | Compare Before You Choose'
                : 'How Deluxe Windows Compares | Bay Area Window & Door Replacement',
            'description' => $description,
            'disclaimer' => $named
                ? $name.' is a trademark of its owner. Deluxe Windows is not affiliated with or endorsed by '.$name.'.'
                : null,
            'hero_image' => $doors
                ? '/webflow-assets/images/684e94a86602a96b9775c003_Frame-48.avif'
                : '/webflow-assets/images/audience/audience-homeowners.jpg',
            'hero_image_alt' => $doors
                ? 'Fiberglass entry door installed by Deluxe Windows'
                : 'Bay Area home with newly installed replacement windows',
            'checklist' => $doors
                ? [
                    'Over 30 years in business · CA Lic. #695262',
                    'Entry, patio, and multi-slide doors installed by our own crew',
                    'Factory-trained, AAMA-certified installers',
                    'Milgard, Marvin, Andersen, Anlin, Jeld-Wen, and more under one roof',
                ]
                : [
                    'Over 30 years in business · CA Lic. #695262',
                    'Factory-trained, AAMA-certified installers',
                    'Lifetime transferable warranty on vinyl windows — parts and labor',
                    'Milgard, Marvin, Andersen, Anlin, Simonton, and more under one roof',
                ],
            'rows' => self::rows($doors),
            'steps' => [
                ['title' => 'Free consultation', 'text' => 'Tell us about your project. We will measure, walk through options, and answer every question — no pressure.'],
                ['title' => 'Clear, written quote', 'text' => 'Itemized pricing across the brands that fit your home and budget, with financing options if you want them.'],
                ['title' => 'Certified installation', 'text' => 'Factory-trained, AAMA-certified installers handle the job start to finish, backed by our warranty.'],
            ],
            'faq' => self::faq($doors),
            'fine_print' => $doors
                ? 'Price applies to the products and sizes in your written quote.'
                : 'Best for projects with 4+ windows. Price applies to a minimum window installation size of 24"x24".',
        ];
    }

    /**
     * @return list<array{label: string, us: string, ask: string}>
     */
    private static function rows(bool $doors): array
    {
        return [
            [
                'label' => 'Experience & license',
                'us' => 'Over 30 years in business. CA Lic. #695262 — verify it at cslb.ca.gov',
                'ask' => 'How long in business? What is your CSLB license number?',
            ],
            [
                'label' => 'Who does the install',
                'us' => $doors
                    ? 'Factory-trained installers for entry, patio, and multi-slide doors; every stage managed in-house'
                    : 'Factory-trained, AAMA-certified installers; every stage managed in-house',
                'ask' => 'Are installers certified? Employees or subcontractors?',
            ],
            [
                'label' => 'Brand choice',
                'us' => '11+ brands: Milgard, Marvin, Andersen, Anlin, Simonton, Jeld-Wen, Ply Gem, and more',
                'ask' => 'Do you sell one brand, or can I compare several?',
            ],
            [
                'label' => 'Warranty',
                'us' => 'Vinyl windows: full lifetime transferable warranty on parts and labor. Other parts: 10 years. Manufacturer warranty on glass and frame.',
                'ask' => 'Is labor covered? Is the warranty transferable if I sell?',
            ],
            [
                'label' => $doors ? 'Door types' : 'Window & door types',
                'us' => $doors
                    ? 'Entry, patio, French, and multi-slide doors, plus the windows in the rest of the house'
                    : 'Vinyl, wood, wood clad, fiberglass, aluminum, and steel — windows and entry or patio doors',
                'ask' => $doors
                    ? 'Can you handle every door opening, including multi-slide patio doors?'
                    : 'Can you handle every opening in my home, including doors?',
            ],
            [
                'label' => 'Price & financing',
                'us' => 'Free in-home estimate, written quote, and financing, plus the current promotion',
                'ask' => 'Is the quote itemized? Any pressure-to-sign-today discounts?',
            ],
            [
                'label' => 'Reviews',
                'us' => 'Verified Google and Yelp reviews from Bay Area homeowners',
                'ask' => 'Where can I read recent, verified reviews?',
            ],
        ];
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    private static function faq(bool $doors): array
    {
        return [
            [
                'question' => 'Is Deluxe Windows licensed and insured?',
                'answer' => 'Yes. Deluxe Windows is licensed in California under CA Lic. #695262. You can verify the license on the CSLB website.',
            ],
            [
                'question' => 'Which window and door brands do you install?',
                'answer' => 'Milgard, Marvin, Andersen, Anlin, Simonton, Jeld-Wen, Ply Gem, Alside, Western Window Systems, All Weather, Italwindows, and more — so you can compare options in one appointment.',
            ],
            [
                'question' => 'What does your warranty cover?',
                'answer' => 'Vinyl windows carry a full lifetime transferable warranty on parts and labor. Other parts carry a 10-year warranty, plus the manufacturer warranty on glass and frame. Ask us for the written terms for your products.',
            ],
            [
                'question' => 'Can you review a quote I got from another company?',
                'answer' => 'Yes. Send it over and we will review it for free, line by line, and give you an honest opinion.',
            ],
            [
                'question' => 'Do you offer financing?',
                'answer' => 'Yes, financing is available. We will walk you through options during your free estimate.',
            ],
            [
                'question' => $doors
                    ? 'Can one visit cover the doors and the windows?'
                    : 'Is it cheaper to replace all windows at once?',
                'answer' => $doors
                    ? 'Yes. The same crew can price entry and patio doors together with the windows in the rest of the house, so you are not coordinating two companies.'
                    : 'Usually yes. Larger projects reduce the per-window installation cost, which is why the current promotion is best for projects with 4 or more windows.',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $page
     */
    public static function metadata(array $page): PageMetadata
    {
        $base = rtrim((string) config('services.sitemap.base_url', 'https://www.deluxewindows.com'), '/');
        $title = (string) $page['title'];
        $description = (string) $page['description'];

        return new PageMetadata(
            key: 'compare-'.($page['slug'] ?? 'generic'),
            path: '/compare',
            title: $title,
            description: $description,
            canonical: $base.'/compare',
            ogTitle: $title,
            ogDescription: $description,
            ogImage: null,
            ogType: 'website',
            robots: 'noindex,nofollow',
            twitterTitle: $title,
            twitterDescription: $description,
            twitterImage: null,
            twitterCard: 'summary_large_image',
            h1: (string) $page['h1'],
            h1Subline: '',
            faq: is_array($page['faq'] ?? null) ? $page['faq'] : [],
            schema: ['primary_type' => 'WebPage'],
        );
    }
}
