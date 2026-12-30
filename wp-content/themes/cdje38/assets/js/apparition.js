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

  var animer = function (section) {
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
    Motion.animate(
      section.querySelectorAll(
        ".comite__texte > *, .presentation__texte > :not(ul), .presentation__texte li, .recompense__texte > *",
      ),
      { opacity: [0, 1], y: [24, 0] },
      {
        duration: 0.6,
        ease: douceur,
        delay: Motion.stagger(0.07, { startDelay: 0.2 }),
      },
    );
    Motion.animate(
      section.querySelectorAll(
        ".comite__photo--principale, .presentation__photo",
      ),
      {
        opacity: [0, 1],
        clipPath: ["inset(0 100% 0 0)", "inset(0 0% 0 0)"],
      },
      { duration: 1, ease: douceur },
    );
    Motion.animate(
      section.querySelectorAll(".actus-bureau__visuel"),
      { clipPath: ["inset(100% 0 0 0)", "inset(0% 0 0 0)"] },
      {
        duration: 0.9,
        ease: douceur,
        delay: Motion.stagger(0.12, { startDelay: 0.3 }),
      },
    );
    Motion.animate(
      section.querySelectorAll(".actus-bureau__date"),
      { opacity: [0, 1], scale: [0.4, 1], rotate: [-12, 0] },
      {
        duration: 0.5,
        ease: [0.34, 1.56, 0.64, 1],
        delay: Motion.stagger(0.12, { startDelay: 0.75 }),
      },
    );
    Motion.animate(
      section.querySelectorAll(".comite__photo--secondaire"),
      { opacity: [0, 1], y: [48, 0] },
      { duration: 0.8, ease: douceur, delay: 0.4 },
    );
    Motion.animate(
      section.querySelectorAll(
        ".textes-officiels > :not(.textes-officiels__liste)",
      ),
      { opacity: [0, 1], x: [-48, 0] },
      {
        duration: 0.7,
        ease: douceur,
        delay: Motion.stagger(0.08),
      },
    );
    Motion.animate(
      section.querySelectorAll(".textes-officiels__carte"),
      { opacity: [0, 1], y: [32, 0] },
      {
        duration: 0.6,
        ease: douceur,
        delay: Motion.stagger(0.12, { startDelay: 0.3 }),
      },
    );
    Motion.animate(
      section.querySelectorAll(".faq__entete > *"),
      { opacity: [0, 1], x: [-48, 0] },
      { duration: 0.7, ease: douceur, delay: Motion.stagger(0.08) },
    );
    Motion.animate(
      section.querySelectorAll(".faq__liste > *"),
      { opacity: [0, 1], y: [24, 0] },
      {
        duration: 0.6,
        ease: douceur,
        delay: Motion.stagger(0.07, { startDelay: 0.25 }),
      },
    );
    Motion.animate(
      section.querySelectorAll(".recompense__fond img"),
      { scale: [1.08, 1] },
      { duration: 1.4, ease: douceur },
    );
    Motion.animate(
      section.querySelectorAll(".recompense__trophee"),
      {
        opacity: [0, 1],
        y: [-96, 0],
        rotate: [-18, 14],
        scale: [0.6, 1],
      },
      { duration: 1.1, ease: [0.34, 1.56, 0.64, 1], delay: 0.35 },
    );
    Motion.animate(
      section.querySelectorAll(".presentation__badge"),
      { opacity: [0, 1], scale: [0.6, 1], rotate: [-90, 0] },
      { duration: 0.8, ease: douceur, delay: 0.5 },
    );
    if (section.hasAttribute("data-apparition-enfants")) {
      Motion.animate(
        section.querySelectorAll(":scope > :not(.pixels-cote)"),
        { opacity: [0, 1], y: [24, 0] },
        { duration: 0.6, ease: douceur, delay: Motion.stagger(0.07) },
      );
    }
  };

  sections.forEach(function (section) {
    if (section.getBoundingClientRect().top < window.innerHeight * 0.88) {
      animer(section);
      return;
    }
    section.classList.add("est-en-attente");
    Motion.inView(
      section,
      function () {
        animer(section);
      },
      { margin: "0px 0px -12% 0px" },
    );
  });
})();
