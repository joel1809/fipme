(function () {
  "use strict";

  /*
   * Préparation du balisage, avant main.js : les titres animés sont découpés
   * lettre par lettre, leur texte complet reste donc lu par les lecteurs d'écran.
   */
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  document.querySelectorAll(".rts-slide-anim, .rts-horizontal-anim").forEach((element) => {
    if (reducedMotion) {
      element.classList.remove("rts-slide-anim", "rts-horizontal-anim");
    } else if (element.classList.contains("rts-slide-anim")) {
      element.setAttribute("aria-label", element.textContent.trim());
    }
  });

  const normalize = (text) =>
    text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();

  document.querySelectorAll("[data-live-filter]").forEach((filter) => {
    const list = document.querySelector(filter.dataset.liveFilter);
    const input = filter.querySelector("input");
    const count = filter.querySelector("[data-filter-count]");
    const empty = document.querySelector("[data-filter-empty]");
    const items = [...list.querySelectorAll("[data-filter-item]")].map((element) => ({
      element,
      text: normalize(element.textContent),
    }));

    const update = () => {
      const terms = normalize(input.value).split(/\s+/).filter(Boolean);
      let visible = 0;

      items.forEach(({ element, text }) => {
        const matches = terms.every((term) => text.includes(term));
        element.hidden = !matches;
        visible += matches ? 1 : 0;
      });

      list.querySelectorAll("[data-filter-group]").forEach((group) => {
        group.hidden = !group.querySelector("[data-filter-item]:not([hidden])");
      });

      count.textContent = visible + (visible > 1 ? " résultats" : " résultat");
      empty.hidden = visible > 0;
    };

    input.addEventListener("input", update);
    update();
  });

  /*
   * Bannière d'accueil : sa hauteur est fixe, et ne grandit que si le texte d'un slide
   * a besoin de plus de place.
   */
  document.querySelectorAll(".rts-banner-slider-area").forEach((banner) => {
    const texts = [...banner.querySelectorAll(".rts-banner-content-wrappper")];
    const observer = new ResizeObserver(() => {
      banner.style.minHeight = `${Math.max(...texts.map((text) => text.offsetHeight))}px`;
    });

    texts.forEach((text) => observer.observe(text));
  });

  /*
   * Compte à rebours du prochain événement. Une fois l'heure venue, le message
   * « C'est en ce moment » prend sa place.
   */
  document.querySelectorAll("[data-countdown]").forEach((countdown) => {
    const start = Date.parse(countdown.dataset.countdown);
    const units = countdown.querySelectorAll("[data-countdown-unit]");
    let timer;

    const update = () => {
      const seconds = Math.floor((start - Date.now()) / 1000);

      if (seconds <= 0) {
        clearInterval(timer);
        countdown.querySelector("[data-countdown-running]").hidden = true;
        countdown.querySelector("[data-countdown-message]").hidden = false;
        return;
      }

      const values = {
        days: Math.floor(seconds / 86400),
        hours: Math.floor(seconds / 3600) % 24,
        minutes: Math.floor(seconds / 60) % 60,
        seconds: seconds % 60,
      };

      units.forEach((unit) => {
        unit.textContent = String(values[unit.dataset.countdownUnit]).padStart(2, "0");
      });
    };

    timer = setInterval(update, 1000);
    update();
  });

  /*
   * Infos flash : la liste et sa copie défilent l'une derrière l'autre, sans fin. Le mouvement
   * s'arrête au survol ou sous le doigt, et au clavier. Quand le visiteur a demandé moins
   * d'animations, rien ne bouge : il fait défiler les messages lui-même.
   */
  document.querySelectorAll("[data-flash-news]").forEach((banner) => {
    if (reducedMotion) {
      return;
    }

    const FIRST_READING = 2000;
    const PIXELS_PER_SECOND = 60;

    const viewport = banner.querySelector(".flash-news__window");
    const track = banner.querySelector(".flash-news__track");
    const list = track.querySelector("ul");
    const copy = list.cloneNode(true);

    copy.setAttribute("aria-hidden", "true");
    copy.querySelectorAll("a").forEach((link) => link.setAttribute("tabindex", "-1"));
    track.append(copy);

    const animation = track.animate(
      { transform: ["none", "translateX(-50%)"] },
      { delay: FIRST_READING, iterations: Infinity }
    );
    let isHovered = false;
    let isFocused = false;

    const refresh = () => {
      if (isHovered || isFocused) {
        animation.pause();
      } else {
        animation.play();
      }
    };

    // La vitesse reste la même quelle que soit la longueur des messages, et l'endroit atteint est gardé.
    new ResizeObserver(() => {
      const { progress } = animation.effect.getComputedTiming();
      const duration = (list.offsetWidth / PIXELS_PER_SECOND) * 1000;

      animation.effect.updateTiming({ duration });

      if (progress !== null) {
        animation.currentTime = FIRST_READING + progress * duration;
      }
    }).observe(list);

    viewport.addEventListener("pointerenter", () => {
      isHovered = true;
      refresh();
    });
    viewport.addEventListener("pointerleave", () => {
      isHovered = false;
      refresh();
    });

    // Au clavier, le message atteint vient se placer au début du bandeau.
    viewport.addEventListener("focusin", (event) => {
      isFocused = true;
      refresh();

      if (event.target.matches(":focus-visible")) {
        const { duration } = animation.effect.getTiming();
        animation.currentTime = FIRST_READING + (event.target.closest("li").offsetLeft / list.offsetWidth) * duration;
      }
    });
    viewport.addEventListener("focusout", () => {
      isFocused = false;
      refresh();
    });
    viewport.addEventListener("scroll", () => {
      viewport.scrollLeft = 0;
    });
  });

  /*
   * Nos activités : quatre cartes de front sur grand écran, qui avancent d'une carte à la fois, sans fin.
   * Le mouvement s'arrête au survol et au clavier. Il ne démarre pas quand le visiteur a demandé moins
   * d'animations. Swiper est chargé après ce fichier : le carrousel attend que la page soit prête.
   */
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-activities]").forEach((carousel) => {
      const count = carousel.querySelectorAll(".swiper-slide").length;
      const canMove = count > 1;
      const cards = (wanted) => ({ slidesPerView: Math.min(wanted, count) });

      // Les copies qui permettent la boucle ne sont ni lues, ni atteintes au clavier.
      const hideCopies = () => {
        carousel.querySelectorAll(".swiper-slide-duplicate").forEach((copy) => {
          copy.setAttribute("aria-hidden", "true");
          copy.querySelectorAll("a").forEach((link) => link.setAttribute("tabindex", "-1"));
        });
      };

      const swiper = new Swiper(carousel, {
        ...cards(1),
        breakpoints: { 576: cards(2), 992: cards(3), 1200: cards(4) },
        spaceBetween: 24,
        speed: reducedMotion ? 0 : 800,
        loop: canMove,
        allowTouchMove: canMove,
        autoplay: canMove && !reducedMotion && { delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true },
        pagination: canMove && { el: ".rts-service-pagination", clickable: true },
        a11y: { paginationBulletMessage: "Afficher l’activité {{index}}", slideLabelMessage: "{{index}} sur {{slidesLength}}" },
        on: { init: hideCopies, breakpoint: hideCopies },
      });

      if (!swiper.params.autoplay.enabled) {
        return;
      }

      carousel.addEventListener("focusin", (event) => {
        if (event.target.matches(":focus-visible")) {
          swiper.autoplay.stop();
        }
      });
      carousel.addEventListener("focusout", () => swiper.autoplay.start());
    });
  });

  /*
   * Galerie : une photo introuvable est retirée, ainsi que le filtre d'un album
   * devenu vide, puis Isotope recalcule la grille.
   */
  document.querySelectorAll("[data-gallery]").forEach((gallery) => {
    const grid = gallery.querySelector(".filter");

    const removePhoto = (image) => {
      image.closest(".element-item").remove();

      gallery.querySelectorAll(".filters-button-group [data-filter^='.']").forEach((button) => {
        button.hidden = !grid.querySelector(button.dataset.filter);
      });
      gallery.hidden = !grid.querySelector(".element-item");

      const isotope = window.Isotope && window.Isotope.data(grid);

      if (isotope) {
        isotope.reloadItems();
        isotope.arrange();
      }
    };

    grid.querySelectorAll("img").forEach((image) => {
      if (image.complete && image.naturalWidth === 0) {
        removePhoto(image);
      } else {
        image.addEventListener("error", () => removePhoto(image));
      }
    });
  });

  document.addEventListener("click", (event) => {
    if (event.target.closest(".search-icon")) {
      setTimeout(() => document.querySelector(".rts-search-modal .search-input").focus({ preventScroll: true }));
    }

    if (event.target.closest(".main-nav-area > ul > .has-dropdown > a")) {
      event.preventDefault();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") {
      return;
    }

    document
      .querySelectorAll(".rts-offcanvas-area, .rts-search-modal, .rts-offcanvas-overlay")
      .forEach((element) => element.classList.remove("active"));
  });
})();
