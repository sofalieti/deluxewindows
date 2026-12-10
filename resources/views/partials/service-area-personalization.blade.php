@once
@php($generalAreaPhone = ['name' => 'Bay Area', 'phone_display' => site_phone_display(), 'phone_tel' => site_phone_tel()])
<div id="townPicker" class="town-picker" hidden aria-hidden="true">
  <div class="town-picker__backdrop" data-town-close></div>
  <div class="town-picker__dialog" role="dialog" aria-modal="true" aria-labelledby="townPickerTitle">
    <button type="button" class="town-picker__close" data-town-close aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h2 id="townPickerTitle" class="town-picker__title">Which town?</h2>
    <button type="button" class="town-picker__town town-picker__region" data-town-slug="bay-area">
      Bay Area <span>Use our main number</span>
    </button>
    <input class="town-picker__search" type="search" data-town-search placeholder="Search towns" autocomplete="off" />
    <div class="town-picker__list" data-town-list></div>
  </div>
</div>
<script>
  (function () {
    // Visitors arriving from a geo targeted ad carry ?utm_city=.
    // Google fills {loc_physical_ms} (Google criteria id); Bing fills
    // {loc_physical} (Bing location id). The maps live in separate tables.
    var ENDPOINT = @json(route('service-area-phones'));
    var STORAGE_KEY = 'lead_param_utm_city';
    var CACHE_KEY = 'dw_service_area_phones_v6';
    var CITY_COOKIE = 'dw_city';
    var CITY_FOR_COOKIE = 'dw_city_for';
    var BAY_AREA = 'bay-area';
    var general = @json($generalAreaPhone);
    var activeSlug = '';
    var tableCache = null;

    function storageGet(key) {
      try {
        return localStorage.getItem(key) || '';
      } catch (_) {
        return '';
      }
    }

    function queryParam(name) {
      try {
        return new URLSearchParams(window.location.search).get(name) || '';
      } catch (_) {
        return '';
      }
    }

    function unwrapUtmCity(value) {
      value = String(value || '').trim();
      var match;
      while ((match = value.match(/^utm_city=(.*)$/i))) {
        value = match[1].trim();
      }
      return value;
    }

    function getCookie(name) {
      try {
        var match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[.$?*|{}()[\]\\/+^]/g, '\\$1') + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : '';
      } catch (_) {
        return '';
      }
    }

    function setCookie(name, value) {
      try {
        var secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = name + '=' + encodeURIComponent(value) + '; path=/; max-age=31536000; SameSite=Lax' + secure;
      } catch (_) {}
    }

    function rawCity() {
      var fromUrl = unwrapUtmCity(queryParam('utm_city'));
      if (fromUrl) return fromUrl;
      return unwrapUtmCity(storageGet(STORAGE_KEY));
    }

    function utmCity() {
      var raw = rawCity();
      var picked = unwrapUtmCity(getCookie(CITY_COOKIE));
      var pickedFor = unwrapUtmCity(getCookie(CITY_FOR_COOKIE));
      if (picked && (!raw || raw === picked || raw === pickedFor)) return picked;
      return raw;
    }

    function platformHint() {
      var source = (queryParam('utm_source') || storageGet('lead_param_utm_source') || '').toLowerCase();
      var msclkid = queryParam('msclkid') || storageGet('lead_param_msclkid') || '';
      var gclid = queryParam('gclid') || storageGet('lead_param_gclid') || '';
      var gbraid = queryParam('gbraid') || storageGet('lead_param_gbraid') || '';
      var wbraid = queryParam('wbraid') || storageGet('lead_param_wbraid') || '';

      if (msclkid) return 'bing';
      if (gclid || gbraid || wbraid) return 'google';
      if (
        source === 'bing' ||
        source === 'msn' ||
        source.indexOf('bing') !== -1 ||
        source.indexOf('microsoft') !== -1
      ) {
        return 'bing';
      }
      if (source === 'google' || source === 'adwords' || source.indexOf('google') !== -1) {
        return 'google';
      }
      return null;
    }

    function loadTable() {
      var cached = '';
      try {
        cached = sessionStorage.getItem(CACHE_KEY) || '';
      } catch (_) {
        cached = '';
      }

      if (cached) {
        try {
          return Promise.resolve(JSON.parse(cached));
        } catch (_) {
          // Fall through to a fresh fetch.
        }
      }

      return fetch(ENDPOINT, { credentials: 'same-origin' })
        .then(function (response) {
          return response.ok ? response.json() : null;
        })
        .then(function (data) {
          if (data) {
            try {
              sessionStorage.setItem(CACHE_KEY, JSON.stringify(data));
            } catch (_) {
              // Quota or private mode; the fetch is cached by the browser anyway.
            }
          }
          return data;
        })
        .catch(function () {
          return null;
        });
    }

    function slugify(value) {
      return String(value)
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    }

    function geoMaps(table) {
      return {
        google: table.geo_google || table.geo || {},
        bing: table.geo_bing || {}
      };
    }

    function resolve(table, raw, platform) {
      if (!table || !raw) return null;

      if (!/^\d+$/.test(raw)) {
        var namedSlug = slugify(raw);
        var namedCity = (table.cities || {})[namedSlug];
        return namedCity ? { slug: namedSlug, city: namedCity } : null;
      }

      var maps = geoMaps(table);
      var order = platform === 'bing'
        ? ['bing', 'google']
        : platform === 'google'
          ? ['google', 'bing']
          : ['google', 'bing'];

      for (var i = 0; i < order.length; i++) {
        var slug = (maps[order[i]] || {})[raw];
        if (!slug) continue;
        var city = (table.cities || {})[slug];
        if (city) return { slug: slug, city: city };
      }

      return null;
    }

    function applyAreaLabel(name) {
      var labels = document.querySelectorAll('[data-area-label]');
      for (var i = 0; i < labels.length; i++) {
        labels[i].textContent = name;
      }
      var cityMarkers = document.querySelectorAll('h2[data-city]');
      for (var j = 0; j < cityMarkers.length; j++) {
        cityMarkers[j].setAttribute('data-city', name);
      }
    }

    function setText(selector, value) {
      var nodes = document.querySelectorAll(selector);
      for (var i = 0; i < nodes.length; i++) {
        nodes[i].textContent = value;
      }
    }

    function reveal(selector) {
      var nodes = document.querySelectorAll(selector);
      for (var i = 0; i < nodes.length; i++) {
        nodes[i].removeAttribute('hidden');
      }
    }

    function conceal(selector) {
      var nodes = document.querySelectorAll(selector);
      for (var i = 0; i < nodes.length; i++) {
        nodes[i].setAttribute('hidden', '');
      }
    }

    function applyPhone(city, isGeneral) {
      // Single number spots (mobile hero promo, bottom CTA) swap in place.
      var links = document.querySelectorAll('[data-area-phone]');
      for (var i = 0; i < links.length; i++) {
        links[i].setAttribute('href', 'tel:' + city.phone_tel);
        if (links[i].hasAttribute('aria-label')) {
          links[i].setAttribute('aria-label', 'Call ' + city.phone_display);
        }
      }
      setText('[data-area-phone-number]', city.phone_display);
      setText('[data-area-mobile-picker]', isGeneral ? 'Choose a town' : 'Not your town?');
      reveal('[data-area-mobile-picker]');

      reveal('[data-area-phones]');
      if (isGeneral) {
        conceal('[data-header-phone-local], [data-area-phones-local], [data-area-phones-local-wrap]');
        reveal('[data-area-phones-general], [data-area-phones-general-wrap], [data-area-phones-general-picker]');
        return;
      }

      var headerLocals = document.querySelectorAll('[data-header-phone-local]');
      for (var h = 0; h < headerLocals.length; h++) {
        headerLocals[h].setAttribute('href', 'tel:' + city.phone_tel);
        headerLocals[h].setAttribute('aria-label', 'Call ' + city.phone_display);
      }
      setText('[data-header-phone-local-number]', city.phone_display);
      reveal('[data-header-phone-local]');

      // Once the town is known the hero keeps only that number.
      var locals = document.querySelectorAll('[data-area-phones-local]');
      for (var j = 0; j < locals.length; j++) {
        locals[j].setAttribute('href', 'tel:' + city.phone_tel);
        if (locals[j].hasAttribute('aria-label')) {
          locals[j].setAttribute('aria-label', 'Call ' + city.phone_display);
        }
      }
      setText('[data-area-phones-local-number]', city.phone_display);
      setText('[data-area-phones-local-label]', city.name);
      reveal('[data-area-phones-local]');
      reveal('[data-area-phones-local-wrap]');
      conceal('[data-area-phones-general], [data-area-phones-general-wrap]');
    }

    function applyTown(slug, city) {
      activeSlug = slug;
      var isGeneral = slug === BAY_AREA;
      applyAreaLabel(city.name);
      applyPhone(city, isGeneral);
      document.querySelectorAll('[data-project-town-count]').forEach(function (badge) {
        if (isGeneral) {
          badge.hidden = true;
          badge.textContent = '';
          return;
        }
        var counts = JSON.parse(badge.dataset.projectTownCounts);
        var count = Object.prototype.hasOwnProperty.call(counts, slug) ? counts[slug] : 0;
        badge.textContent = count.toLocaleString('en-US') + ' in ' + city.name;
        badge.hidden = false;
      });
      if (isGeneral) delete document.documentElement.dataset.activeServiceTown;
      else document.documentElement.dataset.activeServiceTown = slug;
      document.dispatchEvent(new CustomEvent('dw:town-change', { detail: { slug: isGeneral ? '' : slug } }));
    }

    function rememberCity(slug) {
      var raw = rawCity() || slug;
      setCookie(CITY_COOKIE, slug);
      setCookie(CITY_FOR_COOKIE, raw);
      if (slug === BAY_AREA) return;
      try {
        localStorage.setItem(STORAGE_KEY, slug);
      } catch (_) {}
    }

    function picker() {
      return document.getElementById('townPicker');
    }

    function closePicker() {
      var modal = picker();
      if (!modal) return;
      modal.setAttribute('hidden', '');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('town-picker-open');
    }

    function cityRows(table) {
      var cities = (table && table.cities) || {};
      return Object.keys(cities).map(function (slug) {
        return { slug: slug, city: cities[slug] };
      }).filter(function (row) {
        return row.city && row.city.name;
      }).sort(function (a, b) {
        return a.city.name.localeCompare(b.city.name);
      });
    }

    function renderTowns(table, query) {
      var list = document.querySelector('[data-town-list]');
      if (!list) return;
      var needle = String(query || '').trim().toLowerCase();
      list.textContent = '';
      var rows = cityRows(table).filter(function (row) {
        return !needle || row.city.name.toLowerCase().indexOf(needle) !== -1;
      });
      if (!rows.length) {
        var empty = document.createElement('p');
        empty.className = 'town-picker__empty';
        empty.textContent = 'No matching town.';
        list.appendChild(empty);
        return;
      }
      rows.forEach(function (row) {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'town-picker__town';
        button.setAttribute('data-town-slug', row.slug);
        if (row.slug === activeSlug) button.setAttribute('aria-current', 'true');
        button.textContent = row.city.name;
        list.appendChild(button);
      });
    }

    function openPicker() {
      var modal = picker();
      if (!modal) return;
      modal.removeAttribute('hidden');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('town-picker-open');
      var region = modal.querySelector('[data-town-slug="bay-area"]');
      if (activeSlug === BAY_AREA) region.setAttribute('aria-current', 'true');
      else region.removeAttribute('aria-current');
      var search = modal.querySelector('[data-town-search]');
      if (search) {
        search.value = '';
        search.focus();
      }
      loadTable().then(function (table) {
        tableCache = table;
        renderTowns(table, search ? search.value : '');
      });
    }

    function chooseTown(slug) {
      var table = tableCache;
      var city = slug === BAY_AREA ? general : (table && table.cities ? table.cities[slug] : null);
      if (!city) return;
      rememberCity(slug);
      applyTown(slug, city);
      closePicker();
    }

    document.addEventListener('click', function (event) {
      var open = event.target && event.target.closest ? event.target.closest('[data-open-town-picker]') : null;
      if (open) {
        event.preventDefault();
        openPicker();
        return;
      }
      var town = event.target && event.target.closest ? event.target.closest('[data-town-slug]') : null;
      if (town) {
        chooseTown(town.getAttribute('data-town-slug'));
        return;
      }
      if (event.target && event.target.closest && event.target.closest('[data-town-close]')) {
        closePicker();
      }
    });

    document.addEventListener('input', function (event) {
      if (!event.target || !event.target.matches || !event.target.matches('[data-town-search]')) return;
      renderTowns(tableCache, event.target.value);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closePicker();
    });

    function run() {
      var raw = utmCity();
      if (!raw) return;
      if (raw === BAY_AREA) {
        applyTown(BAY_AREA, general);
        return;
      }

      var platform = platformHint();

      loadTable().then(function (table) {
        var match = resolve(table, raw, platform);
        if (!match) return;

        applyTown(match.slug, match.city);
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', run);
    } else {
      run();
    }
  })();
</script>
@endonce
