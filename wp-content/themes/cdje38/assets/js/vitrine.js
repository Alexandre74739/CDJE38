(function () {
  "use strict";

  var Motion = window.Motion;
  var mouvementReduit =
    !Motion ||
    !Motion.animate ||
    !Motion.stagger ||
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var douceur = [0.22, 1, 0.36, 1];

  var tournois = document.querySelector(".tournois");

  if (!tournois || mouvementReduit || !Motion.inView) {
    return;
  }

  tournois.classList.add("est-en-attente");

  Motion.inView(
    tournois,
    function () {
      tournois.classList.remove("est-en-attente");
      Motion.animate(
        tournois.querySelectorAll(".tournois__entete > *"),
        { opacity: [0, 1], x: [-48, 0] },
        { duration: 0.7, ease: douceur, delay: Motion.stagger(0.08) },
      );
      Motion.animate(
        tournois.querySelectorAll(".vitrine__ligne"),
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
})();
