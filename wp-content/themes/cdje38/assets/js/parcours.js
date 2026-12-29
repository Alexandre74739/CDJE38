(function () {
  "use strict";

  var Motion = window.Motion;
  var mouvementReduit = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  document.querySelectorAll("[data-parcours]").forEach(function (parcours) {
    var listeOnglets = parcours.querySelector("[data-parcours-onglets]");
    var onglets = Array.prototype.slice.call(
      parcours.querySelectorAll(".parcours__onglet"),
    );
    var panneaux = onglets.map(function (onglet) {
      return document.getElementById(onglet.getAttribute("aria-controls"));
    });

    if (!listeOnglets || onglets.length < 2) {
      return;
    }

    var choisir = function (index, avecFocus, avecAnimation) {
      onglets.forEach(function (onglet, position) {
        var actif = position === index;
        onglet.setAttribute("aria-selected", actif ? "true" : "false");
        onglet.tabIndex = actif ? 0 : -1;
        panneaux[position].hidden = !actif;
      });
      if (avecFocus) {
        onglets[index].focus();
      }
      if (avecAnimation && Motion && Motion.animate && !mouvementReduit) {
        Motion.animate(
          panneaux[index].querySelectorAll(".parcours__element"),
          { opacity: [0, 1], y: [16, 0] },
          {
            duration: 0.45,
            ease: [0.22, 1, 0.36, 1],
            delay: Motion.stagger(0.08),
          },
        );
      }
    };

    listeOnglets.setAttribute("role", "tablist");
    listeOnglets.hidden = false;
    parcours.classList.add("parcours--onglets");
    onglets.forEach(function (onglet, index) {
      onglet.setAttribute("role", "tab");
      panneaux[index].setAttribute("role", "tabpanel");
      panneaux[index].setAttribute("aria-labelledby", onglet.id);
      panneaux[index].tabIndex = 0;

      onglet.addEventListener("click", function () {
        if (onglet.getAttribute("aria-selected") !== "true") {
          choisir(index, false, true);
        }
      });

      onglet.addEventListener("keydown", function (evenement) {
        var cible = {
          ArrowRight: (index + 1) % onglets.length,
          ArrowLeft: (index - 1 + onglets.length) % onglets.length,
          Home: 0,
          End: onglets.length - 1,
        }[evenement.key];
        if (cible !== undefined) {
          evenement.preventDefault();
          choisir(cible, true, true);
        }
      });
    });

    var depart = panneaux.findIndex(function (panneau) {
      return "#" + panneau.id === window.location.hash;
    });
    choisir(Math.max(depart, 0), false, false);
  });
})();
