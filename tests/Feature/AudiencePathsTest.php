<?php

use App\Support\AudiencePaths;

test('the homepage project chooser is shown to everyone', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('class="section who-paths"')
        ->toContain('Tell us about your project')
        ->toContain('id="who-paths-top"')
        ->toContain('id="who-paths-foot"')
        ->not->toContain('who-paths bing-only')
        ->toContain('href="/for/homeowners"')
        ->toContain('href="/for/hoas"')
        ->toContain('href="/for/property-managers"')
        ->toContain('href="/for/designers-architects"')
        ->toContain('href="/for/builders"')
        ->toContain('Who We Serve')
        ->toContain('dropdown-who-menu')
        ->toContain('Tell us about your project, in your own words')
        ->toContain('/webflow-assets/images/project-sketch.svg')
        ->toContain('data-open-who-own')
        ->toContain('Who: Write your own')
        ->toContain('class="bing-hide"');

    $brands = strpos($html, 'class="brand-strip');
    $chooserTop = strpos($html, 'id="who-paths-top"');
    expect($brands)->toBeInt()->toBeLessThan($chooserTop);

    $script = file_get_contents(public_path('webflow-overrides/site-custom.js'));
    expect($script)
        ->toContain('a.who-card[href]')
        ->toContain('lead_param_')
        ->toContain('dw_audience_preview');
});

test('an audience page is noindex and remembers the visit', function () {
    $html = $this->get('/for/homeowners')->assertOk()->getContent();

    expect($html)
        ->toContain('name="robots" content="noindex,nofollow"')
        ->toContain('dw_who_paths=1')
        ->not->toContain("location.replace('/')")
        ->toContain('Windows and doors for the home you love')
        ->toContain('Who: Homeowners')
        ->toContain('data-audience-form')
        ->toContain('What is bothering you most?')
        ->toContain('audience-homeowners-form.jpg');

    $this->get('/for/not-a-path')->assertNotFound();
});

test('all five audience pages render tailored hero, process, systems, faq, and form sections', function () {
    foreach (AudiencePaths::all() as $audience) {
        $html = $this->get(AudiencePaths::url($audience['slug']))->assertOk()->getContent();

        expect($html)
            ->toContain('class="who-hero"')
            ->toContain(e($audience['h1']))
            ->toContain(e($audience['eyebrow']))
            ->toContain(e($audience['hero_cta']))
            ->toContain(e($audience['process_title']))
            ->toContain(e($audience['systems_title']))
            ->toContain(e($audience['form_id']))
            ->toContain(e($audience['submit_label']))
            ->toContain(e($audience['faq'][0]['question']))
            ->toContain('who-page__others');
    }
});
