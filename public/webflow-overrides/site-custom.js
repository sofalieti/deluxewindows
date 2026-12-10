/* Consolidated custom UI scripts (navbar/menu/modal/trust badges). */
(function () {
  function onReady(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn, { once: true });
    } else {
      fn();
    }
  }

  // Mobile dropdown menu (simple panel under header).
  (function () {
    const NAVBAR = ".navbar-3";
    const STRIP = ".mobile-header-shell > .mobile-top-strip";
    const BTN = `${NAVBAR} .w-nav-button`;
    const MENU = `${NAVBAR} .nav-menu-wrapper-4.w-nav-menu`;
    const MOBILE = "(max-width: 991px)";
    const isMobile = () => window.matchMedia(MOBILE).matches;
    const isOpen = () => document.body.classList.contains("mobile-menu-open");

    const $ = (s) => document.querySelector(s);
    let barHeight = 0;
    let spacer = null;
    let scrollTicking = false;

    function ensureSpacer() {
      const bar = $(NAVBAR);
      if (!bar || spacer) return;
      spacer = document.createElement("div");
      spacer.className = "navbar-3-scroll-spacer";
      spacer.setAttribute("aria-hidden", "true");
      bar.insertAdjacentElement("afterend", spacer);
    }

    function measureBar() {
      const bar = $(NAVBAR);
      barHeight = bar ? Math.round(bar.getBoundingClientRect().height) : 0;
    }

    function shouldPinBar() {
      const strip = $(STRIP);
      if (!strip) return window.scrollY > 1;

      // Use the text strip position — fixed navbar always reports top: 0 in getBoundingClientRect
      return strip.getBoundingClientRect().bottom <= 0;
    }

    let applyingPin = false;

    function setPinnedState(bar, pinned) {
      // While the menu is open the bar must stay fixed in the viewport.
      if (isOpen()) {
        pinned = true;
      }

      applyingPin = true;
      bar.classList.toggle("navbar-3--pinned", pinned);
      bar.dataset.dwPinned = pinned ? "1" : "0";

      if (spacer) spacer.style.height = pinned ? `${barHeight}px` : "0px";
      applyingPin = false;
    }

    function updatePinnedBar() {
      if (!isMobile()) {
        const bar = $(NAVBAR);
        if (bar) setPinnedState(bar, false);
        return;
      }

      const bar = $(NAVBAR);
      if (!bar) return;
      ensureSpacer();
      measureBar();
      setPinnedState(bar, shouldPinBar() || isOpen());

      if (isOpen()) syncMenuPosition();
    }

    function onScrollPin() {
      if (scrollTicking) return;
      scrollTicking = true;
      requestAnimationFrame(() => {
        updatePinnedBar();
        scrollTicking = false;
      });
    }

    function syncMenuPosition() {
      const bar = $(NAVBAR);
      if (!bar) return;
      // Use bar height so top stays correct even if layout settles a frame later.
      const rect = bar.getBoundingClientRect();
      const bottom = Math.max(0, Math.round(rect.bottom));
      document.documentElement.style.setProperty("--mobile-nav-bottom", `${bottom}px`);
    }

    let scrollLockY = 0;

    function lockBodyScroll(lock) {
      if (lock) {
        scrollLockY = window.scrollY || window.pageYOffset || 0;
        document.body.style.position = "fixed";
        document.body.style.top = `-${scrollLockY}px`;
        document.body.style.left = "0";
        document.body.style.right = "0";
        document.body.style.width = "100%";
        return;
      }

      document.body.style.position = "";
      document.body.style.top = "";
      document.body.style.left = "";
      document.body.style.right = "";
      document.body.style.width = "";
      window.scrollTo(0, scrollLockY);
    }

    function setOpenState(shouldOpen) {
      const button = $(BTN);
      const menu = $(MENU);
      const bar = $(NAVBAR);

      document.body.classList.toggle("mobile-menu-open", shouldOpen);

      if (button) {
        button.classList.toggle("w--open", shouldOpen);
        button.setAttribute("aria-expanded", shouldOpen ? "true" : "false");
      }

      if (menu) {
        menu.classList.toggle("w--open", shouldOpen);
      }

      if (shouldOpen) {
        // Pin bar to viewport first, then place the panel under it.
        if (bar) {
          ensureSpacer();
          measureBar();
          setPinnedState(bar, true);
        }
        lockBodyScroll(true);
        requestAnimationFrame(() => {
          syncMenuPosition();
          requestAnimationFrame(syncMenuPosition);
        });
      } else {
        document.documentElement.style.removeProperty("--mobile-nav-bottom");
        lockBodyScroll(false);
        updatePinnedBar();
      }
    }

    function closeMenu() {
      setOpenState(false);
    }

    function toggleMenu() {
      if (!isMobile()) return;
      setOpenState(!isOpen());
    }

    document.addEventListener("click", (e) => {
      if (!isMobile()) return;

      if (e.target.closest(BTN)) {
        e.preventDefault();
        e.stopPropagation();
        toggleMenu();
        return;
      }

      if (isOpen() && !e.target.closest(MENU)) {
        closeMenu();
      }
    }, true);

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isOpen()) closeMenu();
    });

    window.addEventListener("resize", () => {
      measureBar();
      updatePinnedBar();
      if (!isMobile() && isOpen()) closeMenu();
      if (isOpen()) syncMenuPosition();
    }, { passive: true });

    window.addEventListener("scroll", onScrollPin, { passive: true });

    const pinObserver = new MutationObserver(() => {
      if (applyingPin || !isMobile()) return;
      const bar = $(NAVBAR);
      if (!bar) return;
      const shouldPin = shouldPinBar();
      if (shouldPin !== (bar.dataset.dwPinned === "1")) {
        updatePinnedBar();
      }
    });

    onReady(() => {
      measureBar();
      updatePinnedBar();
      const bar = $(NAVBAR);
      if (bar) {
        pinObserver.observe(bar, { attributes: true, attributeFilter: ["style", "class"] });
      }
    });

    window.addEventListener("load", () => {
      measureBar();
      updatePinnedBar();
    }, { passive: true });
  })();

  // Desktop mega-menu: clear stuck invisible hit-layers without breaking hover.
  (function () {
    const DESKTOP = "(min-width: 992px)";
    const HEADER = ".header-wrapper-2";

    function clearGhostDropdowns() {
      if (!window.matchMedia(DESKTOP).matches) return;
      document.querySelectorAll(`${HEADER} .w-dropdown-list`).forEach((list) => {
        const parentOpen = list.closest(".w-dropdown")?.classList.contains("w--open");
        const listOpen = list.classList.contains("w--open");
        if (parentOpen || listOpen) return;
        // Closed list should not remain a hittable layer over the hero.
        list.style.removeProperty("opacity");
        if (getComputedStyle(list).display !== "none") {
          list.style.display = "none";
        }
      });
    }

    document.addEventListener("click", (e) => {
      if (!window.matchMedia(DESKTOP).matches) return;
      if (e.target.closest(`${HEADER} .w-dropdown`)) return;
      clearGhostDropdowns();
    }, true);
  })();

  // Estimate modal open/close behavior.
  (function () {
    onReady(() => {
      const modal = document.getElementById("mobileEstimateModal");
      if (!modal) return;

      const openBtnSelector = "[data-open-estimate-modal]";
      const closeSelector = "[data-close-estimate-modal]";
      const form = modal.querySelector("form");
      const promoTarget = modal.querySelector("[data-estimate-modal-promo]");
      const defaultPromoHtml = promoTarget ? promoTarget.innerHTML : "";

      function syncModalPromo() {
        if (!promoTarget) return;

        const source = document.querySelector("#wf-form-Main-Form [data-estimate-form-promo]");
        const hasSpecificPagePromotion =
          source &&
          source.dataset.pagePromotion === "specific" &&
          source.innerHTML.trim();

        promoTarget.innerHTML = hasSpecificPagePromotion
          ? source.innerHTML
          : defaultPromoHtml;
      }

      function setOpenState(isOpen) {
        modal.classList.toggle("is-open", isOpen);
        modal.setAttribute("aria-hidden", isOpen ? "false" : "true");
        document.body.style.overflow = isOpen ? "hidden" : "";
      }

      function openModal() {
        syncModalPromo();
        setOpenState(true);
      }
      function closeModal() { setOpenState(false); }

      document.addEventListener("click", (e) => {
        const opener = e.target.closest(openBtnSelector);
        if (opener) {
          e.preventDefault();
          openModal();
          return;
        }
        if (e.target.closest(closeSelector)) {
          e.preventDefault();
          closeModal();
        }
      });

      document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
      });

      if (form) {
        form.addEventListener("submit", () => {
          setTimeout(() => {
            const done = modal.querySelector(".w-form-done");
            if (done && done.style.display === "block") closeModal();
          }, 350);
        });
      }
    });
  })();

  // Keep mobile menu button stable when Webflow mutates styles.
  (function () {
    const MOBILE = "(max-width: 991px)";
    let applying = false;
    let scheduled = false;

    function enforceMobileMenuButtonLock() {
      if (!window.matchMedia(MOBILE).matches) return;
      const btn = document.querySelector(".navbar-3 .menu-button.w-nav-button");
      if (!btn) return;

      applying = true;
      btn.style.width = "44px";
      btn.style.height = "44px";
      btn.style.margin = "0";
      btn.style.padding = "0";
      btn.style.transform = "none";
      btn.style.left = "auto";
      btn.style.right = "auto";
      btn.style.background = "transparent";
      btn.style.display = "inline-flex";
      btn.style.alignItems = "center";
      btn.style.justifyContent = "center";
      const icon = btn.querySelector(".icon");
      if (icon) {
        icon.style.display = "flex";
        icon.style.alignItems = "center";
        icon.style.justifyContent = "center";
        icon.style.width = "100%";
        icon.style.height = "100%";
        icon.style.margin = "0";
        icon.style.padding = "0";
        icon.style.lineHeight = "1";
        icon.style.position = "static";
        icon.style.color = "#0f172a";
        icon.style.transform = "none";
      }
      // Release after this turn so our own style writes do not re-enter the observer.
      queueMicrotask(() => {
        applying = false;
      });
    }

    function apply() {
      if (applying || scheduled) return;
      scheduled = true;
      requestAnimationFrame(() => {
        scheduled = false;
        enforceMobileMenuButtonLock();
      });
    }

    onReady(apply);
    window.addEventListener("resize", apply, { passive: true });

    onReady(() => {
      const btn = document.querySelector(".navbar-3 .menu-button.w-nav-button");
      if (!btn) return;
      const mo = new MutationObserver(() => {
        if (applying) return;
        apply();
      });
      // Observe only the button — watching documentElement caused a style/class feedback loop
      // that could freeze clicks (menu + estimate) on first paint.
      mo.observe(btn, {
        attributes: true,
        attributeFilter: ["style", "class"],
        subtree: true,
      });
    });
  })();

  // Hero parallax background effect (desktop only).
  (function () {
    var isDesktop = window.matchMedia("(hover: hover) and (pointer: fine) and (min-width: 992px)");
    var ticking = false;

    function updateParallax() {
      ticking = false;
      if (!isDesktop.matches) return;
      var bg = document.querySelector(".div-block-59 .div-block-61[data-parallax]");
      if (!bg) return;
      var hero = bg.closest(".div-block-59");
      if (!hero) return;
      var rect = hero.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > window.innerHeight) return;
      // Family cycle moves only a little. Other heroes keep the slower 25% lag.
      var gentle = (bg.getAttribute("style") || "").indexOf("--dw-family-hero-b") !== -1;
      var offset = -rect.top * (gentle ? 0.06 : 0.25);
      bg.style.transform = "translateY(" + offset + "px)";
    }

    function onScroll() {
      if (!ticking) {
        requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }

    function init() {
      var bg = document.querySelector(".div-block-59 .div-block-61[data-parallax]");
      if (!bg) return;
      window.addEventListener("scroll", onScroll, { passive: true });
      updateParallax();
    }

    onReady(init);
  })();

  // Mobile FAB: fade in after scrolling past the hero section.
  (function () {
    const MOBILE = "(max-width: 991px)";
    const FAB = ".mobile-fab-estimate";
    const HERO = ".div-block-59";
    let ticking = false;

    function shouldShowFab() {
      const hero = document.querySelector(HERO);
      if (hero) return hero.getBoundingClientRect().bottom <= 0;
      return window.scrollY > 80;
    }

    function updateFabVisibility() {
      ticking = false;
      const fab = document.querySelector(FAB);
      if (!fab) return;

      if (!window.matchMedia(MOBILE).matches) {
        fab.classList.remove("mobile-fab-estimate--visible");
        return;
      }

      fab.classList.toggle("mobile-fab-estimate--visible", shouldShowFab());
    }

    function onScroll() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(updateFabVisibility);
    }

    onReady(() => {
      updateFabVisibility();
      window.addEventListener("scroll", onScroll, { passive: true });
      window.addEventListener("resize", updateFabVisibility, { passive: true });
    });
  })();

  // Who Are You cards stay on the same Microsoft click. The next page
  // keeps msclkid, the utm fields, and the audience preview from this visit.
  // The Bing layout is now shown to everyone, so this follows the real click.
  (function () {
    if (!window.DeluxeAudience || !window.DeluxeAudience.bing) return;

    const KEYS = [
      "utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term",
      "matchtype", "device", "creative", "msclkid", "utm_city", "utm_redirect", "audience",
    ];

    function stored(key) {
      try {
        return localStorage.getItem(key) || "";
      } catch (e) {
        return "";
      }
    }

    function bingQuery() {
      const params = new URLSearchParams();
      let current;
      try {
        current = new URLSearchParams(window.location.search);
      } catch (e) {
        current = new URLSearchParams();
      }

      KEYS.forEach((key) => {
        const fromUrl = current.get(key);
        if (fromUrl) {
          params.set(key, fromUrl);
          return;
        }
        if (key === "audience") return;
        const fromStore = stored("lead_param_" + key) || stored("lead_param_first_" + key);
        if (fromStore) params.set(key, fromStore);
      });

      if (!params.get("audience")) {
        try {
          if (sessionStorage.getItem("dw_audience_preview") === "bing") params.set("audience", "bing");
        } catch (e) {}
      }

      return params;
    }

    onReady(() => {
      const params = bingQuery();
      if (!params.toString()) return;

      document.querySelectorAll("a.who-card[href], .who-page__others a[href]").forEach((link) => {
        let url;
        try {
          url = new URL(link.getAttribute("href") || "", window.location.href);
        } catch (e) {
          return;
        }
        if (url.origin !== window.location.origin || url.pathname.indexOf("/for/") !== 0) return;
        params.forEach((value, key) => {
          if (!url.searchParams.has(key)) url.searchParams.set(key, value);
        });
        link.href = url.pathname + url.search + url.hash;
      });
    });
  })();

  // Microsoft visitors: after they leave the landing page the hero is gone,
  // so a right-edge button opens the same estimate modal once they scroll.
  (function () {
    const html = document.documentElement;
    if (!html.classList.contains("dw-bing")) return;

    onReady(() => {
      const button = document.querySelector("[data-bing-edge-quote]");
      if (!button) return;

      function update() {
        const hero = document.querySelector(".div-block-59");
        const heroHidden = html.classList.contains("dw-bing-hide-hero") || !hero || getComputedStyle(hero).display === "none";
        const show = heroHidden
          ? window.scrollY > 160
          : hero.getBoundingClientRect().bottom < 72;
        button.classList.toggle("is-in", show);
      }

      update();
      window.addEventListener("scroll", update, { passive: true });
      window.addEventListener("resize", update, { passive: true });
    });
  })();

  // Menu: open the next page with the blue trust bar at the top.
  // Mobile does this for everyone. Desktop does it for Microsoft only.
  (function () {
    const KEY = "dwLandUnderTrust";
    const MOBILE = "(max-width: 991px)";
    const MOBILE_MENU = ".navbar-3 .nav-menu-wrapper-4";
    const DESKTOP_MENU = ".header-wrapper-2 .nav-menu-wrapper-2";
    let userMoved = false;

    function isMobile() {
      return window.matchMedia(MOBILE).matches;
    }

    function isBing() {
      return document.documentElement.classList.contains("dw-bing");
    }

    document.addEventListener("click", (event) => {
      if (!isMobile() && !isBing()) return;
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      const link = event.target.closest(`${isMobile() ? MOBILE_MENU : DESKTOP_MENU} a[href]`);
      if (!link) return;
      const href = link.getAttribute("href") || "";
      if (href.charAt(0) === "#" || /^(tel:|mailto:|javascript:)/i.test(href)) return;
      let url;
      try {
        url = new URL(link.href, window.location.href);
      } catch (e) {
        return;
      }
      if (url.origin !== window.location.origin) return;
      if (url.pathname === window.location.pathname && url.search === window.location.search) return;
      try {
        sessionStorage.setItem(KEY, "1");
      } catch (e) {}
    }, true);

    let placed = false;

    function reveal() {
      placed = true;
      document.documentElement.classList.remove("dw-land-pending");
    }

    function land(done) {
      if (!isMobile() && !isBing()) {
        reveal();
        return;
      }
      let flagged = false;
      try {
        flagged = sessionStorage.getItem(KEY) === "1";
      } catch (e) {
        reveal();
        return;
      }
      if (!flagged || userMoved) {
        reveal();
        return;
      }
      const bar = document.getElementById("trustBadgesBar");
      if (!bar) {
        try {
          sessionStorage.removeItem(KEY);
        } catch (e) {}
        reveal();
        return;
      }
      const header = document.querySelector(isMobile() ? ".navbar-3" : ".header-container-2");
      const headerH = header ? Math.round(header.getBoundingClientRect().height) : 0;
      const top = bar.getBoundingClientRect().top + window.scrollY - headerH;
      if ("scrollRestoration" in history) history.scrollRestoration = "manual";
      window.scrollTo(0, Math.max(0, Math.round(top)));
      if (!done) return;
      try {
        sessionStorage.removeItem(KEY);
      } catch (e) {}
      reveal();
    }

    window.addEventListener("touchstart", () => { if (placed) userMoved = true; }, { passive: true });
    window.addEventListener("wheel", () => { if (placed) userMoved = true; }, { passive: true });
    onReady(() => land(false));
    window.addEventListener("load", () => land(true));
    if (document.readyState === "complete") land(true);
  })();
})();

