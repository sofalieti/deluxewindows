<!DOCTYPE html>
<html
  data-wf-domain="www.deluxewindows.com"
  data-wf-page="@yield('wfPage', '6841df5688ca2f74fd53ec90')"
  data-wf-site="6841ddf8ace3d9d9facb14fd"
  @hasSection('wfCollection') data-wf-collection="@yield('wfCollection')" @endif
  @hasSection('wfItemSlug') data-wf-item-slug="@yield('wfItemSlug')" @endif
  lang="en"
  class="@yield('htmlClass', 'w-mod-js w-mod-ix')"
>
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @include('partials.bing-audience-head')
    <script>
      (function () {
        var cookie = 'dw_who_paths=1';
        var paid = false;
        try {
          var query = new URLSearchParams(window.location.search);
          var source = (query.get('utm_source') || '').toLowerCase();
          paid = !!(query.get('gclid') || query.get('gbraid') || query.get('wbraid') || query.get('msclkid'))
            || source.indexOf('google') !== -1
            || source.indexOf('bing') !== -1
            || source.indexOf('microsoft') !== -1
            || source === 'adwords';
          if (!paid && document.referrer) {
            var host = new URL(document.referrer).hostname.toLowerCase();
            paid = /(^|\.)google\./.test(host) || /(^|\.)bing\.com$/.test(host) || /(^|\.)msn\.com$/.test(host);
          }
          if (paid) sessionStorage.setItem('dw_who_paid', '1');
          paid = paid || sessionStorage.getItem('dw_who_paid') === '1';
        } catch (e) {}
        if (paid || document.cookie.split('; ').indexOf(cookie) !== -1) {
          document.documentElement.classList.add('dw-who-top');
        }
      })();
    </script>
    <style>
      .div-block-61[style*="--dw-hero"]{background-image:var(--dw-hero);background-position:center center;background-size:cover;background-repeat:no-repeat}
      @media (max-width:991px){.div-block-61[style*="--dw-family-hero-m"]{background-image:var(--dw-family-hero-m)!important}}
      @media (min-width:992px){.div-block-61[style*="--dw-family-hero-b"]{background-image:var(--dw-family-hero)!important}}
    </style>
    <style>html.dw-land-pending body{visibility:hidden!important}</style>
    <script>
      (function () {
        try {
          if (sessionStorage.getItem('dwLandUnderTrust') !== '1') return;
        } catch (e) {
          return;
        }
        var mobile = window.matchMedia('(max-width: 991px)').matches;
        if (!mobile && !document.documentElement.classList.contains('dw-bing')) return;
        if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
        document.documentElement.classList.add('dw-land-pending');
      })();
    </script>
    @include('partials.clarity')
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-JHYBB0THJM"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag() { dataLayer.push(arguments); }
      gtag('js', new Date());
      gtag('config', 'G-JHYBB0THJM');
      gtag('config', 'AW-1030787786');

      function gtag_report_conversion(url, user) {
        var callback = function () {
          if (typeof url !== 'undefined') {
            window.location = url;
          }
        };
        gtag('event', 'conversion', {
          'send_to': 'AW-1030787786/Hs9eCP7MwngQyqXC6wM',
          'event_callback': callback
        });
        if (typeof window.uet_report_conversion === 'function') {
          window.uet_report_conversion(user);
        }
        return false;
      }
    </script>
    <script>
      (function(w, d, t, u, o) {
        w[u] = w[u] || [], o.ts = (new Date).getTime();
        var n = d.createElement(t);
        n.src = "https://bat.bing.net/bat.js?ti=" + o.ti + ("uetq" != u ? "&q=" + u : "");
        n.async = 1;
        n.onload = n.onreadystatechange = function() {
          var s = this.readyState;
          s && "loaded" !== s && "complete" !== s || (o.q = w[u], w[u] = new UET(o), w[u].push("pageLoad"), n.onload = n.onreadystatechange = null);
        };
        var i = d.getElementsByTagName(t)[0];
        i.parentNode.insertBefore(n, i);
      })(window, document, "script", "uetq", {
        ti: "97258460",
        enableAutoSpaTracking: true
      });

      // Mirror Google Ads lead conversion into Bing UET.
      // Goal: custom event "submit_lead_form". Optional Enhanced Conversions via pid.
      // Only a lead the server validated and stored (leadId) counts as a form lead.
      window.uet_report_conversion = function (user) {
        user = user || {};
        if (!String(user.leadId || '').trim()) {
          return;
        }
        window.uetq = window.uetq || [];
        var pid = {};
        var em = String(user.email || '').trim().toLowerCase();
        if (em) {
          pid.em = em;
        }
        @unless(\App\Support\SmsConsent::previewEnabled())
        var phDigits = String(user.phone || '').replace(/\D/g, '');
        if (phDigits.length === 10) {
          phDigits = '1' + phDigits;
        }
        if (phDigits.length >= 11) {
          pid.ph = '+' + phDigits;
        }
        @endunless
        if (pid.em || pid.ph) {
          window.uetq.push('set', { pid: pid });
        }
        window.uetq.push('event', 'submit_lead_form', {});
      };

      // Tap on a phone number: intent only, never a lead.
      window.uet_report_phone_click = function () {
        window.uetq = window.uetq || [];
        window.uetq.push('event', 'phone_click', {});
      };
    </script>
    @include('partials.seo-head')
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta name="theme-color" content="#0f4d89" />
    <link href="{{ site_css_bundle_url([
      'webflow-assets/css/webflow.min.css',
      'webflow-assets/css/fonts.css',
      'webflow-assets/css/promo-offer.css',
      'webflow-overrides/site-custom.css',
      'webflow-overrides/hero-new-mobile.css',
      'webflow-overrides/bing-offer.css',
      'webflow-overrides/town-picker.css',
      'webflow-overrides/audience-paths.css',
      'webflow-overrides/compare-landing.css',
    ]) }}" rel="stylesheet" type="text/css" />
    @if(\App\Support\SmsConsent::previewEnabled())
      <link href="{{ asset('webflow-overrides/sms-consent.css') }}" rel="stylesheet" />
    @endif
    <script type="text/javascript">
      document.documentElement.className = document.documentElement.className
        .replace(/\bwf-loading\b/g, 'wf-active')
        .replace(/\bwf-exo-[^\s]+/g, '');
    </script>
    <script type="text/javascript">
      !(function (o, c) {
        var n = c.documentElement, t = " w-mod-";
        n.className += t + "js";
        ("ontouchstart" in o || (o.DocumentTouch && c instanceof DocumentTouch)) && (n.className += t + "touch");
      })(window, document);
    </script>
    <link href="/webflow-assets/images/favicon.png" rel="shortcut icon" type="image/x-icon" />
    <link href="/webflow-assets/images/webclip-bg.png" rel="apple-touch-icon" />

    @include('partials.classic-layout-styles')

    @yield('head')

    <link href="https://core.service.elfsight.com/" rel="preconnect" crossorigin="" />
  </head>

  <body class="classic-public-page @yield('bodyClass')" data-hero-variant="{{ hero_variant() }}">
    <div class="page-wrapper @yield('pageWrapperClass')">
      @include('partials.navbar')

      @yield('content')

      @hasSection('metadataFaqRendered')
      @else
        @include('partials.page-metadata-faq')
      @endif

      @include('partials.footer')
    </div>

    @if(hero_is_new())
      @include('partials.mobile-sticky-cta')
    @endif

    <div id="menuDimmer"></div>

    @hasSection('bodyScripts')
      @yield('bodyScripts')
    @else
      @include('partials.classic-site-scripts')
    @endif

    @stack('scripts')
  </body>
</html>
