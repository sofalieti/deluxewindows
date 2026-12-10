(function () {
  "use strict";

  const cdn = ["https://cdn.jsdelivr.net/npm/", "https://unpkg.com/"];
  const area = { south: 37.00, west: -123.12, north: 38.82, east: -121.42 };
  const number = new Intl.NumberFormat("en-US");

  function asset(url) {
    return new Promise((resolve, reject) => {
      const el = document.createElement("script");
      const timer = setTimeout(fail, 7000);
      function fail() {
        clearTimeout(timer);
        el.remove();
        reject(new Error("Map asset failed to load"));
      }
      el.onerror = fail;
      el.onload = () => {
        clearTimeout(timer);
        resolve();
      };
      el.src = url;
      el.async = true;
      document.head.append(el);
    });
  }

  function library(path) {
    return cdn.reduce((attempt, base) => attempt.catch(() => asset(base + path)), Promise.reject());
  }

  function googleMaps(key, onAuthFailure) {
    if (window.google?.maps?.OverlayView) return Promise.resolve(window.google.maps);
    return new Promise((resolve, reject) => {
      const callback = "dwPreviousJobsMapsReady";
      const previousAuthFailure = window.gm_authFailure;
      const url = new URL("https://maps.googleapis.com/maps/api/js");
      url.search = new URLSearchParams({ key, v: "quarterly", loading: "async", callback });
      const timer = setTimeout(fail, 9000);
      function fail() {
        clearTimeout(timer);
        reject(new Error("Google Maps unavailable"));
        onAuthFailure();
      }
      window.gm_authFailure = function () {
        fail();
        if (typeof previousAuthFailure === "function") previousAuthFailure();
      };
      window[callback] = () => {
        clearTimeout(timer);
        delete window[callback];
        if (window.google?.maps?.OverlayView) resolve(window.google.maps);
        else fail();
      };
      asset(url.href).catch(fail);
    });
  }

  function label(item) {
    return `${number.format(item.count)} completed ${item.count === 1 ? "project" : "projects"}`;
  }

  function popup(point) {
    const body = document.createElement("div");
    body.className = "jobs-map-popup";
    const title = document.createElement("strong");
    title.textContent = label(point);
    const records = point.areas.flatMap(({ city, zip, projects }) => (
      projects.map((project) => ({ ...project, city, zip }))
    ));
    const details = document.createElement("div");
    details.className = "jobs-map-project-details";
    details.setAttribute("aria-live", "polite");
    const place = document.createElement("strong");
    const summary = document.createElement("p");
    details.append(place, summary);

    function show(i) {
      const { city, zip, year, windows, doors } = records[i];
      place.textContent = zip ? `${city}, ${zip}` : city;
      const fields = [year && `Completed in ${year}`];
      if (windows > 0) fields.push(`${number.format(windows)} ${windows === 1 ? "window" : "windows"}`);
      if (doors > 0) fields.push(`${number.format(doors)} ${doors === 1 ? "door" : "doors"}`);
      summary.textContent = fields.filter(Boolean).join(" · ") || "Completed project";
    }

    body.append(title);
    if (records.length > 1) {
      const controls = document.createElement("div");
      controls.className = "jobs-map-project-controls";
      const select = document.createElement("select");
      select.setAttribute("aria-label", "Choose an individual project");
      records.forEach((_, i) => {
        const option = document.createElement("option");
        option.value = i;
        option.textContent = `Project ${number.format(i + 1)} of ${number.format(records.length)}`;
        select.append(option);
      });
      function step(label, symbol, delta) {
        const button = document.createElement("button");
        button.type = "button";
        button.setAttribute("aria-label", label);
        button.textContent = symbol;
        button.addEventListener("click", () => selectProject(select.selectedIndex + delta));
        return button;
      }
      const previous = step("Previous project", "‹", -1);
      const next = step("Next project", "›", 1);
      function selectProject(i) {
        select.selectedIndex = i;
        previous.disabled = i === 0;
        next.disabled = i === records.length - 1;
        show(i);
      }
      select.addEventListener("change", () => selectProject(select.selectedIndex));
      controls.append(previous, select, next);
      body.append(controls);
      selectProject(0);
    } else {
      show(0);
    }
    const note = document.createElement("small");
    note.textContent = "Approximate location";
    body.append(details, note);
    return body;
  }

  function getMarkers(index, zoom) {
    return index.getClusters([-180, -85, 180, 85], Math.max(0, Math.floor(zoom))).map((feature) => {
      const [lng, lat] = feature.geometry.coordinates;
      const item = feature.properties;
      const count = item.count;
      return {
        position: { lat, lng },
        item,
        size: count >= 100 ? 54 : count >= 10 ? 46 : 36,
        text: number.format(count),
        title: label(item) + (item.cluster ? ", zoom in" : " near " + item.areas[0].city + ", view details"),
        nextZoom: item.cluster ? index.getClusterExpansionZoom(item.cluster_id) : null,
      };
    });
  }

  function mountGoogle(maps, host, index, towns, ready) {
    const startingTown = document.documentElement.dataset.activeServiceTown;
    const startingCenter = towns[startingTown]?.center;
    const map = new maps.Map(host, {
      center: startingCenter || { lat: 37.87, lng: -122.27 },
      zoom: startingCenter ? 12 : 8, maxZoom: 18,
      gestureHandling: "cooperative", disableDefaultUI: true, zoomControl: true,
      clickableIcons: false,
    });
    const info = new maps.InfoWindow({ pixelOffset: new maps.Size(0, -18) });
    let markers = [];
    class Marker extends maps.OverlayView {
      constructor(marker) {
        super();
        this.marker = marker;
        this.setMap(map);
      }
      onAdd() {
        const { item, title, size, text, nextZoom, position } = this.marker;
        const button = document.createElement("button");
        button.type = "button";
        button.className = "jobs-map-marker" + (item.cluster ? "" : " jobs-map-marker--detail");
        button.setAttribute("aria-label", title);
        button.textContent = text;
        Object.assign(button.style, {
          position: "absolute", width: `${size}px`, height: `${size}px`, transform: "translate(-50%, -50%)",
        });
        maps.OverlayView.preventMapHitsAndGesturesFrom(button);
        button.addEventListener("click", () => {
          if (nextZoom !== null) {
            info.close();
            map.setCenter(position);
            map.setZoom(Math.max(nextZoom, Math.floor(map.getZoom()) + 1));
          } else {
            info.setContent(popup(item));
            info.setPosition(position);
            info.open({ map });
          }
        });
        this.button = button;
        this.getPanes().overlayMouseTarget.append(button);
      }
      draw() {
        const xy = this.getProjection().fromLatLngToDivPixel(new maps.LatLng(this.marker.position));
        if (!xy || !this.button) return;
        this.button.style.left = `${xy.x}px`;
        this.button.style.top = `${xy.y}px`;
      }
      onRemove() {
        this.button?.remove();
      }
    }

    function render() {
      markers.forEach((marker) => marker.setMap(null));
      markers = getMarkers(index, map.getZoom()).map((marker) => new Marker(marker));
    }
    map.addListener("zoom_changed", render);
    maps.event.addListenerOnce(map, "tilesloaded", ready);
    function reset() {
      info.close();
      map.fitBounds(area, 28);
    }
    function focusTown(event) {
      const { slug } = event.detail;
      if (!slug) return reset();
      const center = towns[slug]?.center;
      if (!center) return;
      info.close();
      map.setCenter(center);
      map.setZoom(12);
    }
    document.addEventListener("dw:town-change", focusTown);
    if (!startingCenter) reset();
    render();
    return {
      reset,
      destroy() {
        document.removeEventListener("dw:town-change", focusTown);
        info.close();
        markers.forEach((marker) => marker.setMap(null));
        maps.event.clearInstanceListeners(map);
      },
    };
  }

  async function start(root) {
    const status = root.querySelector("[data-jobs-map-status]");
    const reset = root.querySelector("[data-jobs-map-reset]");
    const host = root.querySelector("[data-jobs-map-canvas]");
    const guide = root.closest(".previous-jobs-map-section").querySelector("[data-jobs-map-guide]");
    const key = root.dataset.googleMapsKey;
    status.hidden = false;
    let mounted;
    let tilesTimer;
    let failed = false;

    function ready() {
      if (failed) return;
      clearTimeout(tilesTimer);
      root.dataset.jobsProvider = "google";
      status.hidden = true;
      reset.hidden = false;
      reset.onclick = () => mounted?.reset();
    }
    function unavailable() {
      if (failed) return;
      failed = true;
      clearTimeout(tilesTimer);
      root.dataset.jobsMapState = "unavailable";
      delete root.dataset.jobsProvider;
      reset.hidden = true;
      host.hidden = true;
      guide.hidden = true;
      status.hidden = false;
      status.textContent = "The project map is temporarily unavailable.";
      mounted?.destroy();
    }

    if (!key) return unavailable();
    try {
      const [payload, maps] = await Promise.all([
        fetch(root.dataset.jobsUrl).then((response) => {
          if (!response.ok) throw new Error("Missing projects");
          return response.json();
        }),
        googleMaps(key, unavailable),
        library("supercluster@8.0.1/dist/supercluster.min.js"),
      ]);
      if (failed) return;
      if (!payload.points.length) throw new Error("No projects");
      const index = new window.Supercluster({
        // Match the CSS-sized circles to Google's 256px world tile.
        radius: 55, extent: 256, maxZoom: 14,
        map: ({ count }) => ({ count }),
        reduce: (sum, point) => { sum.count += point.count; },
      }).load(payload.points.map((point) => ({
        type: "Feature",
        geometry: { type: "Point", coordinates: [point.lng, point.lat] },
        properties: { count: point.count, areas: point.areas },
      })));

      tilesTimer = setTimeout(unavailable, 12000);
      mounted = mountGoogle(maps, host, index, payload.towns, ready);
      if (failed) mounted.destroy();
    } catch (_) {
      unavailable();
    }
  }

  document.querySelectorAll("[data-jobs-map]").forEach((root) => {
    if (!("IntersectionObserver" in window)) return start(root);
    const observer = new IntersectionObserver((entries) => {
      if (!entries.some((entry) => entry.isIntersecting)) return;
      observer.disconnect();
      start(root);
    }, { rootMargin: "350px" });
    observer.observe(root);
  });
})();
