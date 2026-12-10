(function () {
  "use strict";

  const cdn = ["https://cdn.jsdelivr.net/npm/", "https://unpkg.com/"];
  const area = { south: 37.00, west: -123.12, north: 38.82, east: -121.42 };
  const number = new Intl.NumberFormat("en-US");

  function asset(url, stylesheet) {
    return new Promise((resolve, reject) => {
      const el = document.createElement(stylesheet ? "link" : "script");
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
      if (stylesheet) {
        el.href = url;
        el.rel = "stylesheet";
      } else {
        el.src = url;
        el.async = true;
      }
      document.head.append(el);
    });
  }

  function library(path, stylesheet = false) {
    return cdn.reduce((attempt, base) => attempt.catch(() => asset(base + path, stylesheet)), Promise.reject());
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
      asset(url.href, false).catch(fail);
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
    const list = document.createElement("ul");
    point.areas.forEach((area) => {
      const line = document.createElement("li");
      const location = area.zip ? `${area.city} ${area.zip}` : `${area.city} (city only)`;
      line.textContent = `${location}: ${number.format(area.count)}`;
      list.append(line);
    });
    const note = document.createElement("small");
    note.textContent = "Approximate location";
    body.append(title, list, note);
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
        title: label(item) + (item.cluster ? ", zoom in" : " near " + item.areas[0].city),
        nextZoom: item.cluster ? index.getClusterExpansionZoom(item.cluster_id) : null,
      };
    });
  }

  function mountGoogle(maps, host, index) {
    const map = new maps.Map(host, {
      center: { lat: 37.87, lng: -122.27 }, zoom: 8, maxZoom: 18,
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
    const idle = map.addListener("zoom_changed", render);
    function reset() {
      info.close();
      map.fitBounds(area, 28);
    }
    reset();
    render();
    return {
      reset,
      destroy() {
        idle.remove();
        info.close();
        markers.forEach((marker) => marker.setMap(null));
        maps.event.clearInstanceListeners(map);
      },
    };
  }

  async function mountLeaflet(host, index) {
    await Promise.all([
      library("leaflet@1.9.4/dist/leaflet.css", true),
      window.L ? Promise.resolve() : library("leaflet@1.9.4/dist/leaflet.js"),
    ]);
    const L = window.L;
    const map = L.map(host, { scrollWheelZoom: false, maxZoom: 18 });
    L.tileLayer("https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png", {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
      subdomains: "abcd",
    }).addTo(map);
    const layer = L.layerGroup().addTo(map);
    function render() {
      layer.clearLayers();
      getMarkers(index, map.getZoom()).forEach(({ position, item, size, text, title, nextZoom }) => {
        const badge = document.createElement("span");
        badge.className = "jobs-map-marker" + (item.cluster ? "" : " jobs-map-marker--detail");
        badge.textContent = text;
        const marker = L.marker(position, {
          title,
          icon: L.divIcon({ className: "", html: badge, iconSize: [size, size] }),
        }).addTo(layer);
        marker.getElement()?.setAttribute("aria-label", title);
        if (nextZoom !== null) {
          marker.on("click", () => map.setView(position, Math.max(nextZoom, map.getZoom() + 1)));
        } else {
          marker.bindPopup(popup(item));
        }
      });
    }
    function reset() {
      map.closePopup();
      map.fitBounds([[area.south, area.west], [area.north, area.east]], { padding: [28, 28] });
    }
    reset();
    map.on("zoomend", render);
    render();
    return { reset, destroy: () => map.remove() };
  }

  async function start(root) {
    const status = root.querySelector("[data-jobs-map-status]");
    const reset = root.querySelector("[data-jobs-map-reset]");
    status.hidden = false;
    let host = root.querySelector("[data-jobs-map-canvas]");
    let mounted;
    let fallback;
    let index;

    function ready(provider) {
      root.dataset.jobsProvider = provider;
      status.hidden = true;
      reset.hidden = false;
      reset.onclick = () => mounted.reset();
    }
    function unavailable() {
      status.hidden = false;
      status.textContent = "The project map is temporarily unavailable.";
    }
    function useFallback() {
      if (fallback || !index) return fallback;
      mounted?.destroy();
      const newHost = host.cloneNode(false);
      newHost.removeAttribute("style");
      host.replaceWith(newHost);
      host = newHost;
      fallback = mountLeaflet(host, index).then((rendered) => {
        mounted = rendered;
        ready("leaflet");
      }).catch(unavailable);
      return fallback;
    }

    try {
      const [payload] = await Promise.all([
        fetch(root.dataset.jobsUrl).then((response) => {
          if (!response.ok) throw new Error("Missing projects");
          return response.json();
        }),
        library("supercluster@8.0.1/dist/supercluster.min.js"),
      ]);
      if (!payload.points.length) throw new Error("No projects");
      index = new window.Supercluster({
        // Both maps use a 256px world tile, so use the same extent for the CSS-sized circles.
        radius: 55, extent: 256, maxZoom: 14,
        map: ({ count }) => ({ count }),
        reduce: (sum, point) => { sum.count += point.count; },
      }).load(payload.points.map((point) => ({
        type: "Feature",
        geometry: { type: "Point", coordinates: [point.lng, point.lat] },
        properties: { count: point.count, areas: point.areas },
      })));

      const key = root.dataset.googleMapsKey;
      if (key) {
        try {
          const maps = await googleMaps(key, useFallback);
          if (fallback) return;
          mounted = mountGoogle(maps, host, index);
          ready("google");
          return;
        } catch (_) {
          // Keep the projects and zoom interaction available if Google cannot load.
        }
      }
      await useFallback();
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
