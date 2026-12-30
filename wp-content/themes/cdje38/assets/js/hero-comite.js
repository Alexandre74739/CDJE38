(function () {
  "use strict";

  var Motion = window.Motion;
  var hero = document.querySelector("[data-hero-comite]");

  if (!hero) {
    return;
  }

  var reveler = function () {
    hero.classList.add("est-pret");
  };

  if (
    !Motion ||
    !Motion.animate ||
    !Motion.stagger ||
    window.matchMedia("(prefers-reduced-motion: reduce)").matches
  ) {
    reveler();
    return;
  }

  var douceur = [0.22, 1, 0.36, 1];
  var photo = hero.querySelector(".hero-comite__fond img");

  reveler();

  if (photo) {
    Motion.animate(
      photo,
      { scale: [1.12, 1] },
      { duration: 1.8, ease: douceur },
    );
  }

  Motion.animate(
    hero.querySelectorAll(".hero-comite__texte > *"),
    { opacity: [0, 1], y: [32, 0] },
    { duration: 0.8, ease: douceur, delay: Motion.stagger(0.1) },
  );
})();
