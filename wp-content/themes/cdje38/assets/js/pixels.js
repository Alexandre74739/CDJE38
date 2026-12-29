(function () {
  "use strict";

  var motifs = document.querySelectorAll(".pixels-cote pattern");

  if (!motifs.length) {
    return;
  }

  var aligner = function () {
    motifs.forEach(function (motif) {
      var hauteur = parseFloat(motif.getAttribute("height"));
      var haut =
        motif.closest(".pixels-cote").getBoundingClientRect().top +
        window.scrollY;
      motif.setAttribute("y", String(-(haut % hauteur)));
    });
  };

  aligner();
  window.addEventListener("load", aligner);
  window.addEventListener("resize", aligner);
})();
