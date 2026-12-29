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
