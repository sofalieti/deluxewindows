{{--
  The Bing page is now the page for everyone: html.dw-bing is set before first
  paint so .bing-only / .bing-hide never flash the old copy.
  window.DeluxeAudience.bing stays the real Microsoft click. A Google Ads click
  still wins that flag, so audience links are not rewritten as Bing.
  ?audience=bing previews nothing extra now; it only keeps the old preview flag.
--}}
<script>
  (function () {
    var html = document.documentElement;
    var PAID = /(?:^|[_\-\s])(cpc|ppc|paid|paidsearch|sem)(?:$|[_\-\s])/;
    var PREVIEW_KEY = 'dw_audience_preview';

    function stored(key) {
      try {
        return String(localStorage.getItem(key) || '');
      } catch (_) {
        return '';
      }
    }

    function isBingSource(source) {
      source = String(source || '').toLowerCase();
      return source === 'msn' || source.indexOf('bing') !== -1 || source.indexOf('microsoft') !== -1;
    }

    function isPaid(medium) {
      return PAID.test(String(medium || '').toLowerCase());
    }

    var query;
    try {
      query = new URLSearchParams(window.location.search);
    } catch (_) {
      return;
    }

    var preview = String(query.get('audience') || '').toLowerCase();
    try {
      if (preview === 'bing') sessionStorage.setItem(PREVIEW_KEY, 'bing');
      if (preview === 'default') sessionStorage.removeItem(PREVIEW_KEY);
      preview = sessionStorage.getItem(PREVIEW_KEY) || '';
    } catch (_) {
      preview = preview === 'bing' ? 'bing' : '';
    }

    var bing;
    if (query.get('gclid') || query.get('gbraid') || query.get('wbraid')) {
      bing = false;
    } else if (query.get('msclkid')) {
      bing = true;
    } else if (query.get('utm_source')) {
      bing = isBingSource(query.get('utm_source')) && isPaid(query.get('utm_medium'));
    } else if (stored('lead_param_gclid') || stored('lead_param_gbraid') || stored('lead_param_wbraid')) {
      bing = false;
    } else if (stored('lead_param_msclkid') || stored('lead_param_first_msclkid')) {
      bing = true;
    } else {
      var source = stored('lead_param_utm_source') || stored('lead_param_first_utm_source');
      var medium = stored('lead_param_utm_medium') || stored('lead_param_first_utm_medium');
      bing = isBingSource(source) && isPaid(medium);
    }

    if (preview === 'bing') bing = true;

    window.DeluxeAudience = { bing: bing };
    html.classList.add('dw-bing');
  })();
</script>
