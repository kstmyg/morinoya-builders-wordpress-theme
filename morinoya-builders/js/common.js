(() => {
  const header = document.querySelector("[data-header]");
  const nav = document.querySelector("[data-nav]");
  const navToggle = document.querySelector("[data-nav-toggle]");
  const reducedMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  const pageTransitionScopeSelector =
    ".site-header, .site-footer, .hero-actions, .hero-panel, .work-card, .event-card, .story-copy";
  const pageTransitionExcludeSelector =
    "[data-no-transition], .no-transition, #wpadminbar, .ab-top-menu";
  const smoothAnchorScopeSelector = "[data-smooth-anchor], .scroll-cue";

  let scrollAnimationId = null;

  document.body.classList.add("is-page-ready");
  document.querySelectorAll("img").forEach((image) => {
    if (!image.hasAttribute("decoding")) {
      image.decoding = "async";
    }
  });

  const setHeaderState = () => {
    const isLowerPage = !document.body.classList.contains("page-home");
    const isScrolled = isLowerPage || window.scrollY > 24;
    header?.classList.toggle("is-scrolled", isScrolled);
  };

  const easeOutQuart = (value) => 1 - Math.pow(1 - value, 4);

  const getAnchorTarget = (hash) => {
    if (!hash || hash === "#") {
      return null;
    }

    if (hash === "#top") {
      return document.getElementById("top") || document.body;
    }

    return document.getElementById(decodeURIComponent(hash.slice(1)));
  };

  const scrollToTarget = (target, hash) => {
    if (!target) {
      return;
    }

    if (scrollAnimationId) {
      cancelAnimationFrame(scrollAnimationId);
    }

    const headerOffset = header?.offsetHeight || 0;
    const pageTop = target === document.body ? 0 : target.getBoundingClientRect().top + window.scrollY;
    const targetTop = Math.max(pageTop - headerOffset - 12, 0);
    const startTop = window.scrollY;
    const distance = targetTop - startTop;
    const duration = Math.min(Math.max(Math.abs(distance) * 0.45, 420), 900);
    const startTime = performance.now();

    if (reducedMotionQuery.matches || Math.abs(distance) < 2) {
      window.scrollTo({ top: targetTop, left: 0, behavior: "auto" });
      history.pushState(null, "", hash);
      return;
    }

    const step = (currentTime) => {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const nextTop = startTop + distance * easeOutQuart(progress);

      window.scrollTo(0, nextTop);

      if (progress < 1) {
        scrollAnimationId = requestAnimationFrame(step);
        return;
      }

      scrollAnimationId = null;
      history.pushState(null, "", hash);
    };

    scrollAnimationId = requestAnimationFrame(step);
  };

  setHeaderState();

  window.addEventListener("pageshow", () => {
    document.body.classList.remove("is-page-leaving");
  });

  window.addEventListener("scroll", setHeaderState, { passive: true });

  navToggle?.addEventListener("click", () => {
    const isOpen = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", String(!isOpen));
    nav?.classList.toggle("is-open", !isOpen);
    header?.classList.toggle("is-open", !isOpen);
    document.body.classList.toggle("is-nav-open", !isOpen);
  });

  nav?.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      navToggle?.setAttribute("aria-expanded", "false");
      nav.classList.remove("is-open");
      header?.classList.remove("is-open");
      document.body.classList.remove("is-nav-open");
    });
  });

  document.addEventListener("click", (event) => {
    const link = event.target?.closest?.("a[href]");

    if (!link) {
      return;
    }

    const url = new URL(link.href, window.location.href);
    const isSamePageAnchor =
      url.pathname === window.location.pathname && url.hash && url.hash !== window.location.hash;
    const isDocumentLink = ["http:", "https:", "file:"].includes(url.protocol);
    const isScopedLink = Boolean(link.closest(pageTransitionScopeSelector));
    const isExcludedLink = Boolean(link.closest(pageTransitionExcludeSelector));
    const isPageLink =
      isScopedLink &&
      !isExcludedLink &&
      isDocumentLink &&
      url.origin === window.location.origin &&
      !isSamePageAnchor &&
      !link.target &&
      !link.hasAttribute("download") &&
      !event.defaultPrevented &&
      !event.metaKey &&
      !event.ctrlKey &&
      !event.shiftKey &&
      !event.altKey;

    if (!isPageLink || reducedMotionQuery.matches) {
      return;
    }

    event.preventDefault();
    document.body.classList.add("is-page-leaving");
    window.setTimeout(() => {
      window.location.href = url.href;
    }, 180);
  });

  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (event) => {
      if (!link.closest(smoothAnchorScopeSelector)) {
        return;
      }

      const target = getAnchorTarget(link.hash);

      if (!target) {
        return;
      }

      event.preventDefault();
      scrollToTarget(target, link.hash);
    });
  });

  const revealItems = document.querySelectorAll(".reveal");
  const revealItem = (item) => {
    const images = Array.from(item.querySelectorAll("img"));

    if (!images.length || !("decode" in HTMLImageElement.prototype)) {
      requestAnimationFrame(() => item.classList.add("is-visible"));
      return;
    }

    Promise.allSettled(images.map((image) => image.decode())).finally(() => {
      requestAnimationFrame(() => item.classList.add("is-visible"));
    });
  };

  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            revealItem(entry.target);
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "180px 0px", threshold: 0.08 }
    );

    revealItems.forEach((item) => revealObserver.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  }
})();
