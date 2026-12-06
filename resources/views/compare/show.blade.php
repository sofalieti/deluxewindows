@extends('layouts.classic')

@section('bodyClass', 'compare-page')
@section('metadataFaqRendered', '1')

@section('content')
@php
  $phoneDisplay = site_phone_display();
  $phoneTel = site_phone_tel();
  $cslb = \App\Services\Seo\OrganizationSchema::CSLB_LICENSE;
  $offer = promotion_percent_label();
  $offerDate = promotion_date('us-short-no-year');
  $quoteQuestion = 'Do you already have a quote from another company?';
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

        <div class="cmp-form-card" id="estimate">
          <h2 class="cmp-form-card__title">Get a Free Side-by-Side Estimate</h2>
          <p class="cmp-offer">{{ $offer }} — limited time. Offer expires <strong>{{ $offerDate }}</strong></p>
          @include('partials.contact-form', [
            'formId' => 'compare',
            'showWindowCount' => true,
            'comparedWith' => $compare['slug'],
            'comparedLabel' => \App\Support\CompetitorCompare::messageLabel($compare['slug']),
            'submitLabel' => 'Request a Free Estimate',
            'questions' => [[
              'label' => $quoteQuestion,
              'options' => ['Yes', 'Not yet'],
            ]],
          ])
          <p class="cmp-fine">{{ $compare['fine_print'] }}</p>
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
