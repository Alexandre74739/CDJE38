(function () {
  "use strict";

  var lignesVisibles = 20;

  document.querySelectorAll("[data-classement]").forEach(function (classement) {
    var filtres = classement.querySelector("[data-classement-filtres]");
    var boutonTout = classement.querySelector("[data-classement-tout]");
    var lignes = Array.prototype.slice.call(
      classement.querySelectorAll(".classement__ligne"),
    );
    var categorie = "";
    var toutAfficher = !boutonTout;

    var afficher = function () {
      var rang = 0;
      lignes.forEach(function (ligne) {
        var retenue = !categorie || ligne.dataset.categorie === categorie;
        if (retenue) {
          rang += 1;
        }
        ligne.hidden =
          !retenue || (!categorie && !toutAfficher && rang > lignesVisibles);
      });
      classement.classList.toggle("classement--filtre", Boolean(categorie));
      if (boutonTout) {
        boutonTout.hidden = Boolean(categorie);
        boutonTout.setAttribute(
          "aria-expanded",
          toutAfficher ? "true" : "false",
        );
      }
    };

    if (filtres) {
      filtres.hidden = false;
      filtres.addEventListener("click", function (evenement) {
        var bouton = evenement.target.closest("[data-categorie]");
        if (!bouton) {
          return;
        }
        categorie = bouton.dataset.categorie;
        filtres.querySelectorAll("[data-categorie]").forEach(function (autre) {
          autre.setAttribute(
            "aria-pressed",
            autre === bouton ? "true" : "false",
          );
        });
        afficher();
      });
    }

    if (boutonTout) {
      boutonTout.addEventListener("click", function () {
        toutAfficher = !toutAfficher;
        afficher();
      });
    }

    afficher();
  });
})();
