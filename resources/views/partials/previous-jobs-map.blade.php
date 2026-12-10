<section class="previous-jobs-map-section" aria-labelledby="previous-jobs-title">
  <div class="title-left---content-right dva">
    <h2 class="heading-23" id="previous-jobs-title">Our Previous Jobs</h2>
  </div>
  <p class="jobs-map-guide">
    Explore completed projects across the Bay Area. Select a numbered circle to zoom in.
    Locations are approximate.
  </p>
  <div class="jobs-map" data-jobs-map
    data-jobs-url="/data/previous-jobs.json?v={{ filemtime(public_path('data/previous-jobs.json')) }}"
    data-google-maps-key="{{ config('services.google_maps.browser_key') }}"
  >
    <p class="jobs-map-status" data-jobs-map-status role="status" hidden>Loading project map…</p>
    <div class="jobs-map-canvas" data-jobs-map-canvas role="region" aria-label="Map of completed Bay Area projects"></div>
    <button class="jobs-map-reset" type="button" data-jobs-map-reset hidden>Reset view</button>
    <noscript><p class="jobs-map-status">Enable JavaScript to explore completed projects on the map.</p></noscript>
  </div>
  <p class="jobs-map-credit">Postal locations: <a href="https://www.geonames.org/">GeoNames</a> (<a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>).</p>
</section>
@once
  <link rel="stylesheet" href="/webflow-overrides/previous-jobs-map.css?v={{ filemtime(public_path('webflow-overrides/previous-jobs-map.css')) }}">
  <script src="/webflow-overrides/previous-jobs-map.js?v={{ filemtime(public_path('webflow-overrides/previous-jobs-map.js')) }}" defer></script>
@endonce
