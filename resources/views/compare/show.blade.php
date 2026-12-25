@extends('layouts.classic')

@section('bodyClass', 'compare-page')
@section('metadataFaqRendered', '1')

@section('content')
@php
  $phoneDisplay = site_phone_display();
  $phoneTel = site_phone_tel();
  $cslb = \App\Services\Seo\OrganizationSchema::CSLB_LICENSE;
  $quoteQuestion = 'Do you already have a quote from another company?';
  $saleHeadlineHtml = app(\App\Services\PromotionControlService::class)->saleHeadlineHtml(
      includeLead: true,
      includePromoName: true,
      includePercent: true,
  );
@endphp

<article class="cmp">
  <header class="cmp-hero">
    <div class="cmp-hero__media" aria-hidden="true">
      <x-img
        :src="$compare['hero_image']"
        preset="hero_bg"
        :alt="$compare['hero_image_alt']"
        loading="eager"
        fetchpriority="high"
        class="cmp-hero__bg"
      />
      <div class="cmp-hero__scrim"></div>
    </div>

    <div class="w-layout-blockcontainer container-default w-container cmp-hero__inner">
      <div class="cmp-hero__grid">
        <div class="cmp-hero__copy">
          <span class="cmp-eyebrow">{{ $compare['eyebrow'] }}</span>
          <h1 class="cmp-hero__title">{{ $compare['h1'] }}</h1>
          <p class="cmp-hero__lede">{{ $compare['lede'] }}</p>
          <ul class="cmp-checks">
            @foreach($compare['checklist'] as $item)
              <li><span class="cmp-check" aria-hidden="true">✓</span><span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </div>

        <div class="inner-container _660px _100-tablet hero-page" id="estimate">
          <div class="form-block-2 w-form">
            <form
              method="POST"
              action="{{ route('contact.submit') }}"
              class="form-3"
              data-compared-label="{{ \App\Support\CompetitorCompare::messageLabel($compare['slug']) }}"
            >
              @csrf
              <input type="hidden" name="form_id" value="compare" />
              <input type="hidden" name="compared_with" value="{{ $compare['slug'] }}" />
              <div class="div-block-22">
                <div data-estimate-form-promo data-page-promotion="global" class="estimate-form-promo promo-offer-context--form">
                  {!! $saleHeadlineHtml !!}
                </div>
              </div>
              <div class="div-block-23">
                <div>
                  <label for="compare-name" class="field-label">Full name*</label>
                  <div class="input-wrapper">
                    <input class="input icon-left w-input" maxlength="256" name="Name" placeholder="Full name" type="text" id="compare-name" autocomplete="name" required value="{{ old('full_name') }}" />
                    <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                  </div>
                </div>
                <div class="div-block-29">
                  <label for="compare-email" class="field-label-2">Email*</label>
                  <div class="input-wrapper">
                    <input class="input icon-left w-input" maxlength="256" name="Email" placeholder="example@email.com" type="email" id="compare-email" autocomplete="email" required value="{{ old('email') }}" />
                    <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                  </div>
                </div>
                <div>
                  <label for="compare-phone" class="field-label-3">Phone*</label>
                  <div class="input-wrapper">
                    <input class="input icon-left w-input" maxlength="256" name="Phone" placeholder="{{ $phoneDisplay }}" type="tel" id="compare-phone" autocomplete="tel" inputmode="tel" required value="{{ old('phone') }}" data-clarity-mask="true" />
                    <div class="input-line-icon-wrapper"><div class="filled-icons-font"></div></div>
                  </div>
                </div>
                <div>
                  <label for="compare-city" class="field-label-4">City</label>
                  <div class="input-wrapper">
                    <input class="input icon-left w-input" maxlength="256" name="Subject" placeholder="San Francisco" type="text" id="compare-city" autocomplete="address-level2" value="{{ old('city') }}" data-clarity-mask="true" />
                    <div class="input-line-icon-wrapper">
                      <img loading="eager" src="/webflow-assets/images/6841ddf8ace3d9d9facb194d_star-icon-property-x-webflow-template.svg" alt="" style="width:18px;height:18px;object-fit:contain;" />
                    </div>
                  </div>
                </div>
                <div class="cmp-quote-field qty-pick">
                  <label for="compare-quote" class="field-label">{{ $quoteQuestion }}*</label>
                  <div class="input-wrapper">
                    <select id="compare-quote" class="qty-pick__select" name="audience_answers[0][answer]" data-audience-question="{{ $quoteQuestion }}" data-styled-menu>
                      <option value="" disabled @selected(old('audience_answers.0.answer') === null)>Select…</option>
                      <option value="Yes" @selected(old('audience_answers.0.answer') === 'Yes')>Yes</option>
                      <option value="Not yet" @selected(old('audience_answers.0.answer') === 'Not yet')>Not yet</option>
                    </select>
                  </div>
                  <input type="hidden" name="audience_answers[0][question]" value="{{ $quoteQuestion }}" />
                </div>
                <div class="text-area-wrapper">
                  <label for="compare-message" class="field-label-5">Description</label>
                  <div class="input-wrapper">
                    <textarea id="compare-message" name="Message" maxlength="5000" placeholder="Write your message here..." class="text-area icon-left w-input">{{ old('message') }}</textarea>
                    <div class="text-area-icon-wrapper">
                      <img loading="eager" src="/webflow-assets/images/6841ddf8ace3d9d9facb192f_lisiting-icon-property-x-webflow-template.svg" alt="" style="width:18px;height:18px;object-fit:contain;" />
                    </div>
                  </div>
                </div>
              </div>
              @include('partials.sms-consent')
              <div class="primary-button space-between-v1">
                <input type="submit" data-wait="Please wait..." class="inside-input-button text-light w-button" value="Request a Free Estimate" />
              </div>
              @include('partials.hero-form-offer-footer')
            </form>
            <div class="w-form-done" tabindex="-1" role="region" aria-label="Compare form success">
              <div>Thank you! Your submission has been received!</div>
            </div>
            <div class="w-form-fail" tabindex="-1" role="region" aria-label="Compare form failure">
              <div>Oops! Something went wrong while submitting the form.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  @include('partials.trust-badges')
  @include('partials.brands')

  <section class="cmp-section cmp-section--white" aria-labelledby="cmp-table-heading">
    <div class="w-layout-blockcontainer container-default w-container">
      <h2 id="cmp-table-heading" class="cmp-h2">{{ $compare['compare_title'] }}</h2>
      <p class="cmp-intro">{{ $compare['compare_intro'] }}</p>
      <div class="cmp-table-wrap">
        <table class="cmp-table">
          <thead>
            <tr>
              <th>What to check</th>
              <th class="cmp-table__us">Deluxe Windows</th>
              <th>{{ $compare['ask_column'] }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($compare['rows'] as $row)
              <tr>
                <td>{{ $row['label'] }}</td>
                <td class="cmp-table__us"><span class="cmp-yes">✓</span>{{ $row['us'] }}</td>
                <td class="cmp-table__ask">{{ $row['ask'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p class="cmp-note">Brand and warranty details vary by product. Ask us for the written terms on the products in your quote. CA Lic. #{{ $cslb }}.</p>
    </div>
  </section>

  <section class="cmp-section">
    <div class="w-layout-blockcontainer container-default w-container">
      <div class="cmp-band">
        <div>
          <h2 class="cmp-band__title">{{ $compare['band_title'] }}</h2>
          <p>{{ $compare['band_text'] }}</p>
        </div>
        <div class="cmp-band__actions">
          <a class="cmp-btn" href="#estimate">Get My Free Quote Review</a>
          <a class="cmp-btn cmp-btn--ghost" href="tel:{{ $phoneTel }}">Call {{ $phoneDisplay }}</a>
        </div>
      </div>
    </div>
  </section>

  <section class="cmp-section cmp-section--white" aria-labelledby="cmp-steps-heading">
    <div class="w-layout-blockcontainer container-default w-container">
      <h2 id="cmp-steps-heading" class="cmp-h2">How It Works</h2>
      <div class="cmp-cards">
        @foreach($compare['steps'] as $index => $step)
          <article class="cmp-card">
            <div class="cmp-card__num">{{ $index + 1 }}</div>
            <h3>{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  @include('partials.guarantee', ['guaranteeContext' => $compare['doors'] ? 'doors' : null])

  @include('partials.reviews')

  <section class="cmp-section" aria-labelledby="cmp-faq-heading">
    <div class="w-layout-blockcontainer container-default w-container">
      <h2 id="cmp-faq-heading" class="cmp-h2">Questions Homeowners Ask When Comparing</h2>
      <div class="cmp-faq">
        @foreach($compare['faq'] as $item)
          <details>
            <summary>{{ $item['question'] }}</summary>
            <p>{{ $item['answer'] }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  <section class="cmp-final">
    <div class="w-layout-blockcontainer container-default w-container">
      <h2>{{ $compare['final_title'] }}</h2>
      <p>Over 30 years in the Bay Area. Certified installers. A warranty that transfers when you sell.</p>
      <div class="cmp-final__actions">
        <a class="cmp-btn" href="#estimate">Request a Free Estimate</a>
        <a class="cmp-btn cmp-btn--ghost" href="tel:{{ $phoneTel }}">Call {{ $phoneDisplay }}</a>
      </div>
    </div>
  </section>

  @if($compare['disclaimer'])
    <p class="cmp-disclaimer">{{ $compare['disclaimer'] }}</p>
  @endif
</article>

<div class="cmp-mbar">
  <a class="cmp-btn cmp-btn--ghost" href="tel:{{ $phoneTel }}">Call Now</a>
  <a class="cmp-btn" href="#estimate">Free Estimate</a>
</div>

<script>
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: 'compare_page_view',
    compared_with: @json($compare['slug'])
  });
</script>
@endsection
