<section class="previous-jobs-map-section" aria-labelledby="previous-jobs-title">
  <div class="title-left---content-right dva">
    <h2 class="heading-23" id="previous-jobs-title">Our Previous Jobs</h2>
  </div>
  <p class="jobs-map-guide" data-jobs-map-guide>
    Select a circle to zoom in or open a pin for project details. Dashed circles show approximate locations.
  </p>
  <div class="jobs-map" data-jobs-map
    data-jobs-url="/data/previous-jobs.json?v={{ filemtime(public_path('data/previous-jobs.json')) }}"
    data-google-maps-key="{{ config('services.google_maps.browser_key') }}"
  >
    <p class="jobs-map-status" data-jobs-map-status role="status" hidden>Loading project map…</p>
    <div class="jobs-map-canvas" data-jobs-map-canvas role="region" aria-label="Map of completed Bay Area projects"></div>
    <button class="jobs-map-reset" type="button" data-jobs-map-reset hidden>View all Bay Area</button>
    <p class="jobs-map-credit">*Sold by Felix in his previous capacity working with Bay Area Window Pros.</p>
    <noscript><p class="jobs-map-status">Enable JavaScript to explore completed projects on the map.</p></noscript>
  </div>
</section>
@once
  <link rel="stylesheet" href="/webflow-overrides/previous-jobs-map.css?v={{ filemtime(public_path('webflow-overrides/previous-jobs-map.css')) }}">
  <script src="/webflow-overrides/previous-jobs-map.js?v={{ filemtime(public_path('webflow-overrides/previous-jobs-map.js')) }}" defer></script>
@endonce
