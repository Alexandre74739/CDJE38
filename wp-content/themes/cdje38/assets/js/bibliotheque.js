(function () {
  "use strict";

  var Motion = window.Motion;
  var animationsReduites = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  document.querySelectorAll("[data-bibliotheque]").forEach(function (bibliotheque) {
    var menu = bibliotheque.querySelector(".bibliotheque__menu");
    var choix = menu && menu.querySelector("select");
    var groupes = bibliotheque.querySelectorAll("[data-groupe]");

    if (!choix) {
      return;
    }

    menu.hidden = false;

    choix.addEventListener("change", function () {
      var dossier = choix.value;
      var lignes = [];

      groupes.forEach(function (groupe) {
        groupe.hidden = Boolean(dossier) && groupe.getAttribute("data-groupe") !== dossier;
        if (!groupe.hidden) {
          lignes.push(groupe.querySelector(".bibliotheque__entete"));
          groupe.querySelectorAll(".bibliotheque__liste > li").forEach(function (ligne) {
            lignes.push(ligne);
          });
        }
      });

      if (animationsReduites || !Motion || !Motion.animate || !Motion.stagger) {
        return;
      }

      Motion.animate(
        lignes.filter(Boolean),
        { opacity: [0, 1] },
        { duration: 0.3, ease: "easeOut", delay: Motion.stagger(0.03) },
      );
    });

    function ouvrirDossierDemande() {
      var demande = decodeURIComponent(window.location.hash.slice(1));
      var liste = Array.prototype.slice.call(groupes);
      var cible;

      if (!demande) {
        return;
      }

      cible =
        liste.find(function (groupe) {
          return groupe.id === demande;
        }) ||
        liste.find(function (groupe) {
          return groupe.id.indexOf(demande) === 0;
        });

      if (!cible) {
        return;
      }

      choix.value = cible.getAttribute("data-groupe");
      choix.dispatchEvent(new Event("cdje38:synchroniser"));
      choix.dispatchEvent(new Event("change"));
    }

    ouvrirDossierDemande();
    window.addEventListener("hashchange", ouvrirDossierDemande);
  });
})();
