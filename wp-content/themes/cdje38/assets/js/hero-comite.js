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
  var cases = hero.querySelectorAll(".damier-photos__case");

  reveler();

  Motion.animate(
    hero.querySelectorAll(".hero-comite__texte > :not(.hero-comite__chiffres)"),
    { opacity: [0, 1], x: [-48, 0] },
    { duration: 0.7, ease: douceur, delay: Motion.stagger(0.08) },
  );

  Motion.animate(
    hero.querySelectorAll(".hero-comite__chiffres li"),
    { opacity: [0, 1], y: [24, 0] },
    {
      duration: 0.6,
      ease: douceur,
      delay: Motion.stagger(0.08, { startDelay: 0.35 }),
    },
  );

  Array.prototype.forEach.call(cases, function (caseDamier) {
    var diagonale = Number(caseDamier.getAttribute("data-diagonale")) || 0;
    Motion.animate(
      caseDamier,
      { opacity: [0, 1], scale: [0.4, 1] },
      { duration: 0.5, ease: douceur, delay: 0.1 + diagonale * 0.06 },
    );
  });
})();
