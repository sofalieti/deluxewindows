      @php
          $projectData = \Illuminate\Support\Facades\File::json(public_path('data/previous-jobs.json'));
          $projectTowns = array_map(static fn (array $town): int => $town['count'], $projectData['towns'] ?? []);
          $projectTownCount = $projectTowns[$projectTownSlug ?? ''] ?? 0;
          $projectTownName = $projectTownName ?? '';
          $trustReviewsInHero = $trustReviewsInHero ?? false;
      @endphp
      <div class="trust-badges-bar{{ $trustReviewsInHero ? ' trust-badges-bar--without-review' : '' }}" id="trustBadgesBar">
        <div class="w-layout-blockcontainer container-default w-container">
          <div class="w-layout-grid grid grid-543">
            @unless($trustReviewsInHero)
            <div class="ms-review-cell @if(!empty($trustReviewBadgeBingHide)) bing-hide @endif">
              <div class="w-embed w-script">
                @include('partials.trust-rating', ['transferToBingHero' => true])
              </div>
              <script>
                if (document.documentElement.classList.contains('dw-bing')) {
                  var reviewBadge = document.querySelector('[data-ms-review-source]');
                  var reviewSlot = document.querySelector('[data-ms-review-slot]');
                  if (reviewBadge && reviewSlot) {
                    var reviewCell = reviewBadge.closest('.ms-review-cell');
                    reviewSlot.appendChild(reviewBadge);
                    if (reviewCell) reviewCell.classList.add('bing-hide');
                  }
                }
              </script>
            </div>
            @endunless
            <div class="div-block-65 trust-badge--license{{ $trustReviewsInHero ? '' : ' bing-only' }}">
              <div class="text-block-46" aria-hidden="true">&#10003;</div>
              <span class="trust-badge-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg></span>
              <div class="text-block-47">
                <span class="trust-badge__title">CA Lic. #{{ \App\Services\Seo\OrganizationSchema::CSLB_LICENSE }}</span>
                <span class="trust-badge__sub bing-only">Licensed, bonded &amp; insured</span>
              </div>
            </div>
            <div class="div-block-65">
              <div class="text-block-46" aria-hidden="true">&#10003;</div>
              <span class="trust-badge-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="M8.5 14.5 7 21l5-2.5L17 21l-1.5-6.5"/></svg></span>
              <div class="text-block-47">
                <span class="bing-hide">AAMA Certified Installers</span>
                <span class="bing-only trust-badge__title">AAMA Certified Installers</span>
                <span class="bing-only trust-badge__sub">100% employee-owned team</span>
              </div>
            </div>
            <div class="div-block-65">
              <div class="text-block-46" aria-hidden="true">&#10003;</div>
              <span class="trust-badge-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></span>
              <div class="text-block-47">
                <span class="bing-hide">Financing Available</span>
                <span class="bing-only trust-badge__title">Financing Available</span>
                <span class="bing-only trust-badge__sub">From $0 down</span>
              </div>
            </div>
            <div class="div-block-65">
              <div class="text-block-46" aria-hidden="true">&#10003;</div>
              <span class="trust-badge-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
              <div class="text-block-47">
                <span class="trust-badge__title">{{ number_format($projectData['total']) }} completed Bay Area projects</span>
                <span class="trust-badge__sub" data-project-town-count data-project-town-counts="{{ json_encode((object) $projectTowns) }}" @if($projectTownName === '') hidden @endif>@if($projectTownName !== ''){{ number_format($projectTownCount) }} in {{ $projectTownName }}@endif</span>
              </div>
            </div>
          </div>
        </div>
      </div>
