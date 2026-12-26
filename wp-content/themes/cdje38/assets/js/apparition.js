(function () {
  "use strict";

  var Motion = window.Motion;
  var sections = document.querySelectorAll("[data-apparition]");

  if (
    !sections.length ||
    !Motion ||
    !Motion.animate ||
    !Motion.stagger ||
    !Motion.inView ||
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  ) {
    return;
  }

  var douceur = [0.22, 1, 0.36, 1];

  sections.forEach(function (section) {
    section.classList.add("est-en-attente");

    Motion.inView(
      section,
      function () {
        section.classList.remove("est-en-attente");
        Motion.animate(
          section.querySelectorAll("[data-apparition-entete] > *"),
          { opacity: [0, 1], x: [-48, 0] },
          { duration: 0.7, ease: douceur, delay: Motion.stagger(0.08) },
        );
        Motion.animate(
          section.querySelectorAll("[data-apparition-element]"),
          { opacity: [0, 1], y: [28, 0] },
          {
            duration: 0.6,
            ease: douceur,
            delay: Motion.stagger(0.12, { startDelay: 0.3 }),
          },
        );
      },
      { amount: 0.2 },
    );
  });
})();
