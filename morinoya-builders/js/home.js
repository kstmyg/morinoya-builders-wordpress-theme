(() => {
  const filterButtons = document.querySelectorAll("[data-filter]");
  const workCards = document.querySelectorAll("[data-category]");
  const heroSlides = document.querySelectorAll("[data-hero-slide]");
  const heroDots = document.querySelectorAll("[data-hero-dot]");
  const heroNewsItems = document.querySelectorAll("[data-hero-news-item]");
  const heroReducedMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");

  let heroSlideIndex = 0;
  let heroSlideTimer = null;

  const showHeroSlide = (index) => {
    if (!heroSlides.length) {
      return;
    }

    heroSlideIndex = (index + heroSlides.length) % heroSlides.length;

    heroSlides.forEach((slide, slideIndex) => {
      slide.classList.toggle("is-active", slideIndex === heroSlideIndex);
    });

    heroDots.forEach((dot, dotIndex) => {
      dot.classList.toggle("is-active", dotIndex === heroSlideIndex);
      dot.setAttribute("aria-current", String(dotIndex === heroSlideIndex));
    });

    if (heroNewsItems.length) {
      heroNewsItems.forEach((item, itemIndex) => {
        const isActive = itemIndex === heroSlideIndex % heroNewsItems.length;
        item.classList.toggle("is-active", isActive);
        item.setAttribute("aria-hidden", String(!isActive));
      });
    }
  };

  const stopHeroSlider = () => {
    if (!heroSlideTimer) {
      return;
    }

    window.clearInterval(heroSlideTimer);
    heroSlideTimer = null;
  };

  const startHeroSlider = () => {
    stopHeroSlider();

    if (heroReducedMotionQuery.matches || heroSlides.length < 2) {
      return;
    }

    heroSlideTimer = window.setInterval(() => {
      showHeroSlide(heroSlideIndex + 1);
    }, 6200);
  };

  showHeroSlide(0);
  startHeroSlider();

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
      stopHeroSlider();
      return;
    }

    startHeroSlider();
  });

  heroReducedMotionQuery.addEventListener?.("change", startHeroSlider);

  heroDots.forEach((dot) => {
    dot.addEventListener("click", () => {
      showHeroSlide(Number(dot.dataset.heroDot));
      startHeroSlider();
    });
  });

  filterButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const filter = button.dataset.filter;

      filterButtons.forEach((item) => {
        const isActive = item === button;
        item.classList.toggle("is-active", isActive);
        item.setAttribute("aria-selected", String(isActive));
      });

      workCards.forEach((card) => {
        const categories = card.dataset.category?.split(" ") || [];
        const shouldShow = filter === "all" || categories.includes(filter);
        card.classList.toggle("is-hidden", !shouldShow);
      });
    });
  });
})();
