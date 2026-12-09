@extends('layouts.classic')

@section('head')
  <style>html:not(.dw-bing) body{visibility:hidden!important}</style>
  <script>
    if (!document.documentElement.classList.contains('dw-bing')) {
      location.replace('/');
    }
  </script>
@endsection

@section('bodyClass', 'audience-page')
@section('metadataFaqRendered', '1')

@section('content')
@php
  $phoneDisplay = site_phone_display();
  $phoneTel = site_phone_tel();
  $cslb = \App\Services\Seo\OrganizationSchema::CSLB_LICENSE;
  $showroom = \App\Services\Seo\OrganizationSchema::showroomAddressLine();
  $saleHeadlineHtml = app(\App\Services\PromotionControlService::class)->saleHeadlineHtml(
      includeLead: true,
      includePromoName: true,
      includePercent: true,
  );
@endphp

  <article class="who-page who-page--{{ $audience['slug'] }}">
    {{-- Full-bleed architectural hero --}}
    <header class="who-hero">
      <div class="who-hero__media" aria-hidden="true">
        <x-img
          :src="$audience['hero_image']"
          preset="hero_bg"
          :alt="$audience['hero_image_alt']"
          loading="eager"
          fetchpriority="high"
          class="who-hero__bg"
          style="object-position: {{ $audience['hero_image_position'] ?? 'center center' }};"
        />
        <div class="who-hero__scrim"></div>
      </div>

      <div class="w-layout-blockcontainer container-default w-container who-hero__inner">
        <nav class="who-hero__crumbs" aria-label="Breadcrumb">
          <a href="/">Home</a>
          <span aria-hidden="true">/</span>
          <span>{{ $audience['title'] }}</span>
        </nav>

        <div class="who-hero__grid">
          <div class="who-hero__copy">
            <div class="who-hero__eyebrow">{{ $audience['eyebrow'] }}</div>
            <h1 class="who-hero__title">{{ $audience['h1'] }}</h1>
            <p class="who-hero__lede">{{ $audience['lede'] }}</p>

            <div class="who-hero__actions">
              <a href="#contact" class="who-btn who-btn--primary">
                <span>{{ $audience['hero_cta'] }}</span>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12"/><path d="m10 4 6 6-6 6"/></svg>
              </a>
              <a
                href="tel:{{ $phoneTel }}"
                class="who-btn who-btn--ghost"
                data-area-phone
                data-phone-source="audience-hero-phone"
                aria-label="Call Deluxe Windows at {{ $phoneDisplay }}"
              >
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1l-2.2 2.2Z"/></svg>
                <span>{{ $phoneDisplay }}</span>
              </a>
            </div>
          </div>

          <div class="who-hero__form hero-page" id="estimate">
            <div class="form-block-2 w-form">
              <form
                method="POST"
                action="{{ route('contact.submit') }}"
                class="form-3"
                data-form-id="{{ $audience['form_id'] }}"
              >
                @csrf
                <input type="hidden" name="form_id" value="{{ $audience['form_id'] }}" />
                <div class="div-block-22">
                  <div data-estimate-form-promo data-page-promotion="global" class="estimate-form-promo promo-offer-context--form">
                    {!! $saleHeadlineHtml !!}
                  </div>
                </div>
                <div class="div-block-23">
                  <div>
                    <label for="who-hero-name" class="field-label">Full name*</label>
                    <div class="input-wrapper">
                      <input class="input icon-left w-input" maxlength="256" name="Name" placeholder="Full name" type="text" id="who-hero-name" autocomplete="name" required value="{{ old('full_name') }}" />
                      <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                    </div>
                  </div>
                  <div class="div-block-29">
                    <label for="who-hero-email" class="field-label-2">Email*</label>
                    <div class="input-wrapper">
                      <input class="input icon-left w-input" maxlength="256" name="Email" placeholder="example@email.com" type="email" id="who-hero-email" autocomplete="email" required value="{{ old('email') }}" />
                      <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                    </div>
                  </div>
                  <div>
                    <label for="who-hero-phone" class="field-label-3">Phone*</label>
                    <div class="input-wrapper">
                      <input class="input icon-left w-input" maxlength="256" name="Phone" placeholder="{{ $phoneDisplay }}" type="tel" id="who-hero-phone" autocomplete="tel" inputmode="tel" required value="{{ old('phone') }}" data-clarity-mask="true" />
                      <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                    </div>
                  </div>
                  <div>
                    <label for="who-hero-city" class="field-label-4">City</label>
                    <div class="input-wrapper">
                      <input class="input icon-left w-input" maxlength="256" name="Subject" placeholder="San Francisco" type="text" id="who-hero-city" autocomplete="address-level2" value="{{ old('city') }}" data-clarity-mask="true" />
                      <div class="input-line-icon-wrapper">
                        <img loading="eager" src="/webflow-assets/images/6841ddf8ace3d9d9facb194d_star-icon-property-x-webflow-template.svg" alt="" style="width:18px;height:18px;object-fit:contain;" />
                      </div>
                    </div>
                  </div>
                  <div class="text-area-wrapper">
                    <label for="who-hero-message" class="field-label-5">Description</label>
                    <div class="input-wrapper">
                      <textarea id="who-hero-message" name="Message" maxlength="5000" placeholder="Write your message here..." required class="text-area icon-left w-input">{{ old('message') }}</textarea>
                      <div class="text-area-icon-wrapper">
                        <img loading="eager" src="/webflow-assets/images/6841ddf8ace3d9d9facb192f_lisiting-icon-property-x-webflow-template.svg" alt="" style="width:18px;height:18px;object-fit:contain;" />
                      </div>
                    </div>
                  </div>
                </div>
                <div class="primary-button space-between-v1">
                  <input type="submit" data-wait="Please wait..." class="inside-input-button text-light w-button bing-hide" value="Request a Free Estimate" />
                  <input type="submit" data-wait="Please wait..." class="inside-input-button text-light w-button bing-only" value="Quick Estimate" />
                </div>
                @include('partials.hero-form-offer-footer')
              </form>
              <div class="w-form-done" tabindex="-1" role="region" aria-label="Estimate form success">
                <div>Thank you! Your submission has been received!</div>
              </div>
              <div class="w-form-fail" tabindex="-1" role="region" aria-label="Estimate form failure">
                <div>Oops! Something went wrong while submitting the form.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    {{-- Flush signature Deluxe trust strip --}}
    <section class="who-trust" aria-label="Deluxe Windows credentials">
      <div class="w-layout-blockcontainer container-default w-container">
        <div class="who-trust__grid">
          <div class="who-trust__item who-trust__item--license">
            <span class="who-trust__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <div>
              <strong>CA Lic. #{{ $cslb }}</strong>
              <span>Licensed, bonded &amp; insured</span>
            </div>
          </div>
          <div class="who-trust__item">
            <span class="who-trust__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
            <div>
              <strong>30+ Years in the Bay Area</strong>
              <span>5,000+ completed installations</span>
            </div>
          </div>
          <div class="who-trust__item">
            <span class="who-trust__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 14.5 7 21l5-2.5L17 21l-1.5-6.5"/></svg>
            </span>
            <div>
              <strong>AAMA Certified Crews</strong>
              <span>100% employee-owned team</span>
            </div>
          </div>
          <div class="who-trust__item">
            <span class="who-trust__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 10h6"/><path d="M9 14h6"/></svg>
            </span>
            <div>
              <strong>{{ $audience['trust_fourth_title'] }}</strong>
              <span>{{ $audience['trust_fourth_sub'] }}</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- Asymmetric pillars section --}}
    <section class="section who-pillars" aria-labelledby="who-pillars-heading">
      <div class="w-layout-blockcontainer container-default w-container">
        <div class="who-pillars__layout">
          <div class="who-pillars__intro">
            <div class="who-kicker">{{ $audience['pillars_kicker'] }}</div>
            <h2 id="who-pillars-heading" class="display-8 mid who-pillars__heading">{{ $audience['pillars_title'] }}</h2>
            <p class="who-pillars__copy">{{ $audience['pillars_intro'] }}</p>
            <div class="who-pillars__cta">
              <a href="#contact" class="who-inline-link">
                <span>Tell us about your project</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </div>

          <div class="who-page__points" role="list">
            @foreach($audience['points'] as $idx => $point)
              <article class="who-pillar-card" role="listitem">
                <span class="who-pillar-card__num" aria-hidden="true">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3 class="who-pillar-card__title">{{ $point['title'] }}</h3>
                <p class="who-pillar-card__text">{{ $point['text'] }}</p>
              </article>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    {{-- Dark Deluxe navy split process panel --}}
    <section class="section top-none who-process" aria-labelledby="who-process-heading">
      <div class="w-layout-blockcontainer container-default w-container">
        <div class="who-process__shell">
          <div class="who-process__media">
            <x-img
              :src="$audience['process_image']"
              preset="hero_bg"
              loading="lazy"
              :alt="$audience['process_image_alt']"
              class="who-process__img"
            />
            <div class="who-process__note">
              <strong>{{ $audience['process_note_title'] }}</strong>
              <span>{{ $audience['process_note_text'] }}</span>
            </div>
          </div>

          <div class="who-process__body">
            <div class="who-process__kicker">{{ $audience['process_kicker'] }}</div>
            <h2 id="who-process-heading" class="who-process__title">{{ $audience['process_title'] }}</h2>
            <p class="who-process__intro">{{ $audience['process_intro'] }}</p>

            <ol class="who-process__list">
              @foreach($audience['steps'] as $idx => $step)
                <li class="who-process__item">
                  <span class="who-process__num" aria-hidden="true">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                  <div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                  </div>
                </li>
              @endforeach
            </ol>

            <div class="who-process__action">
              <a href="#contact" class="who-btn who-btn--primary">
                <span>{{ $audience['hero_cta'] }}</span>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12"/><path d="m10 4 6 6-6 6"/></svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- Tailored product systems + authorized brands --}}
    <section class="section top-none who-systems" aria-labelledby="who-systems-heading">
      <div class="w-layout-blockcontainer container-default w-container">
        <div class="who-systems__header">
          <div>
            <div class="who-kicker">{{ $audience['systems_kicker'] }}</div>
            <h2 id="who-systems-heading" class="display-8 mid who-systems__title">{{ $audience['systems_title'] }}</h2>
          </div>
          <p class="who-systems__intro">{{ $audience['systems_intro'] }}</p>
        </div>

        <div class="who-systems__grid">
          @foreach($audience['systems'] as $system)
            <a href="{{ $system['href'] }}" class="who-system-card">
              <span class="who-system-card__meta">{{ $system['meta'] }}</span>
              <h3 class="who-system-card__title">{{ $system['name'] }}</h3>
              <p class="who-system-card__text">{{ $system['description'] }}</p>
              <span class="who-system-card__link">
                <span>{{ $system['link_label'] }}</span>
                <span aria-hidden="true">→</span>
              </span>
            </a>
          @endforeach
        </div>

        <div class="who-brands">
          <div class="who-brands__label">Authorized Bay Area dealer across 11+ leading window &amp; door brands</div>
          @include('partials.brands')
        </div>
      </div>
    </section>

    {{-- Audience-specific FAQ --}}
    @if(!empty($audience['faq']))
      <section class="section top-none page-metadata-faq who-faq" aria-labelledby="who-faq-heading">
        <div class="w-layout-blockcontainer container-default w-container">
          <div class="w-layout-grid grid-2-columns faqs-grid-v3">
            <div class="sticky-top static---mbl">
              <div class="inner-container _450px---mbl">
                <div class="inner-container _275px---tablet _100-mbl">
                  <div class="inner-container _340px _100-mbl">
                    <div class="who-kicker">Common questions</div>
                    <div class="mg-top-extra-small">
                      <h2 id="who-faq-heading" class="heading-44">Questions from {{ $audience['title'] }}</h2>
                    </div>
                    <div class="div-block-49">
                      <p class="paragraph-2">
                        Prefer to talk it through? Call us at
                        <a href="tel:{{ $phoneTel }}" data-area-phone data-phone-source="audience-faq-phone">{{ $phoneDisplay }}</a>.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="inner-container _763px width-100">
              <div class="card accordion-card v2">
                <div class="w-layout-grid grid-1-column accordion-v6">
                  @foreach($audience['faq'] as $item)
                    <details class="accordion-item-wrapper v2{{ $loop->first ? ' first' : '' }}{{ $loop->last ? ' last' : '' }}">
                      <summary class="accordion-top">
                        <span class="text-titles">
                          <span class="faqs-title">{{ $item['question'] }}</span>
                        </span>
                        <span class="accordion-icon-wrapper" aria-hidden="true">
                          <span class="accordion-icon-line vertical"></span>
                          <span class="accordion-icon-line"></span>
                        </span>
                      </summary>
                      <div class="accordion-bottom v1">
                        <p class="accordion-paragraph">{{ $item['answer'] }}</p>
                      </div>
                    </details>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    @endif

    {{-- Project intake form section --}}
    <section class="who-page__ask" id="contact" aria-labelledby="who-contact-heading">
      <x-img
        :src="$audience['form_image']"
        preset="hero_bg"
        :alt="$audience['form_image_alt']"
        loading="lazy"
        class="who-page__ask-bg"
      />
      <div class="w-layout-blockcontainer container-default w-container who-page__ask-inner">
        <div class="who-page__ask-grid">
          <div class="who-page__ask-copy">
            <div class="who-ask__eyebrow">{{ $audience['form_kicker'] }}</div>
            <h2 id="who-contact-heading" class="who-page__ask-title">{{ $audience['form_title'] }}</h2>
            <p class="who-page__ask-lede">{{ $audience['form_intro'] }}</p>

            <div class="who-ask__meta">
              <div class="who-ask__meta-row">
                <span class="who-ask__meta-label">Call directly</span>
                <a href="tel:{{ $phoneTel }}" class="who-ask__meta-value" data-area-phone data-phone-source="audience-form-phone">{{ $phoneDisplay }}</a>
              </div>
              <div class="who-ask__meta-row">
                <span class="who-ask__meta-label">Bay Area Showroom</span>
                <span class="who-ask__meta-value">{{ $showroom }}</span>
              </div>
              <div class="who-ask__meta-row">
                <span class="who-ask__meta-label">Hours &amp; License</span>
                <span class="who-ask__meta-value">Mon–Fri 9am–7pm (PT) · CA Lic. #{{ $cslb }}</span>
              </div>
            </div>
          </div>

          <div class="who-page__ask-card">
            @include('partials.contact-form', [
              'formId' => $audience['form_id'],
              'questions' => $audience['questions'],
              'submitLabel' => $audience['submit_label'],
            ])
          </div>
        </div>
      </div>
    </section>

    {{-- Sibling audience paths (selector .who-page__others a[href] preserved for Bing query propagation) --}}
    <nav class="section top-none who-page__others" aria-label="Other paths">
      <div class="w-layout-blockcontainer container-default w-container">
        <div class="who-others__header">
          <div class="who-kicker">Explore another path</div>
          <h2 class="who-others__title">Working on a different kind of project?</h2>
        </div>
        <div class="who-page__other-row">
          @foreach($paths as $path)
            @continue($path['slug'] === $audience['slug'])
            <a class="who-other-card" href="{{ \App\Support\AudiencePaths::url($path['slug']) }}">
              <div class="who-other-card__thumb">
                <x-img
                  :src="$path['image']"
                  preset="card"
                  loading="lazy"
                  :alt="$path['image_alt']"
                  class="who-other-card__img"
                />
              </div>
              <div class="who-other-card__body">
                <span class="who-other-card__title">{{ $path['title'] }}</span>
                <span class="who-other-card__desc">{{ $path['card'] }}</span>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    </nav>
  </article>
@endsection
