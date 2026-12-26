(function () {
  "use strict";

  var Motion = window.Motion;
  var mouvementReduit =
    !Motion ||
    !Motion.animate ||
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var extensionsImage = /\.(jpe?g|png|gif|webp|avif)$/i;
  var fenetre = null;
  var imageAgrandie = null;
  var declencheur = null;
  var boutonPrecedent = null;
  var boutonSuivant = null;
  var compteur = null;
  var serie = [];
  var position = 0;
  var departGlissement = null;
  var vientDeGlisser = false;
  var cheminChevron = {
    precedent: "M15 18l-6-6 6-6",
    suivant: "M9 18l6-6-6-6",
  };

  if (typeof HTMLDialogElement !== "function") {
    return;
  }

  var adresseImageSure = function (lien) {
    var adresse;
    try {
      adresse = new URL(lien.getAttribute("href") || "", window.location.href);
    } catch (erreur) {
      return null;
    }
    if (adresse.origin !== window.location.origin) {
      return null;
    }
    if (adresse.protocol !== "https:" && adresse.protocol !== "http:") {
      return null;
    }
    if (
      adresse.pathname.indexOf("/wp-content/uploads/") !== 0 ||
      !extensionsImage.test(adresse.pathname)
    ) {
      return null;
    }
    return adresse.href;
  };

  var texteAlternatif = function (lien) {
    var vignette = lien.querySelector("img");
    return vignette
      ? vignette.alt.replace(/^Agrandir l’affiche : /, "Affiche : ")
      : "";
  };

  var liensDeSerie = function (lien) {
    var galerie = lien.closest(".wp-block-gallery");
    if (!galerie) {
      return [lien];
    }
    return Array.prototype.filter.call(
      galerie.querySelectorAll("a[href]"),
      function (element) {
        return element.querySelector("img") && adresseImageSure(element);
      },
    );
  };

  var afficher = function (index, sens) {
    position = (index + serie.length) % serie.length;
    var lien = serie[position];
    imageAgrandie.alt = texteAlternatif(lien);
    imageAgrandie.src = adresseImageSure(lien);
    compteur.textContent =
      serie.length > 1 ? position + 1 + " / " + serie.length : "";
    if (!mouvementReduit) {
      Motion.animate(
        imageAgrandie,
        sens
          ? { opacity: [0, 1], x: [sens * 40, 0] }
          : { opacity: [0, 1], scale: [0.92, 1] },
        { duration: sens ? 0.3 : 0.45, ease: [0.22, 1, 0.36, 1] },
      );
    }
  };

  var creerBoutonNavigation = function (sens, libelle) {
    var bouton = document.createElement("button");
    bouton.type = "button";
    bouton.className =
      "affiche-agrandie__navigation affiche-agrandie__navigation--" + sens;
    bouton.setAttribute("aria-label", libelle);
    var espace = "http://www.w3.org/2000/svg";
    var icone = document.createElementNS(espace, "svg");
    icone.setAttribute("viewBox", "0 0 24 24");
    icone.setAttribute("width", "24");
    icone.setAttribute("height", "24");
    icone.setAttribute("aria-hidden", "true");
    icone.setAttribute("focusable", "false");
    var trait = document.createElementNS(espace, "path");
    trait.setAttribute("d", cheminChevron[sens]);
    trait.setAttribute("fill", "none");
    trait.setAttribute("stroke", "currentColor");
    trait.setAttribute("stroke-width", "2.5");
    trait.setAttribute("stroke-linecap", "round");
    trait.setAttribute("stroke-linejoin", "round");
    icone.append(trait);
    bouton.append(icone);
    bouton.addEventListener("click", function () {
      afficher(
        position + ("suivant" === sens ? 1 : -1),
        "suivant" === sens ? 1 : -1,
      );
    });
    return bouton;
  };

  var creerFenetre = function () {
    fenetre = document.createElement("dialog");
    fenetre.className = "affiche-agrandie";
    fenetre.setAttribute("aria-label", "Image agrandie");

    var fermer = document.createElement("button");
    fermer.type = "button";
    fermer.className = "affiche-agrandie__fermer";
    fermer.setAttribute("aria-label", "Fermer l’image");
    fermer.textContent = "×";
    fermer.addEventListener("click", function () {
      fenetre.close();
    });

    imageAgrandie = document.createElement("img");
    imageAgrandie.className = "affiche-agrandie__image";
    imageAgrandie.decoding = "async";

    boutonPrecedent = creerBoutonNavigation("precedent", "Image précédente");
    boutonSuivant = creerBoutonNavigation("suivant", "Image suivante");
    compteur = document.createElement("p");
    compteur.className = "affiche-agrandie__compteur";
    compteur.setAttribute("aria-live", "polite");

    fenetre.append(
      fermer,
      boutonPrecedent,
      imageAgrandie,
      boutonSuivant,
      compteur,
    );
    fenetre.addEventListener("click", function (evenement) {
      if (vientDeGlisser) {
        vientDeGlisser = false;
        return;
      }
      if (
        evenement.target !== imageAgrandie &&
        !evenement.target.closest("button")
      ) {
        fenetre.close();
      }
    });
    fenetre.addEventListener("keydown", function (evenement) {
      if (serie.length < 2) {
        return;
      }
      if ("ArrowRight" === evenement.key) {
        evenement.preventDefault();
        afficher(position + 1, 1);
      } else if ("ArrowLeft" === evenement.key) {
        evenement.preventDefault();
        afficher(position - 1, -1);
      }
    });
    var commencerGlissement = function (x, y) {
      departGlissement = { x: x, y: y };
    };
    var terminerGlissement = function (x, y) {
      if (null === departGlissement || serie.length < 2) {
        departGlissement = null;
        return;
      }
      var ecartX = x - departGlissement.x;
      var ecartY = y - departGlissement.y;
      departGlissement = null;
      if (Math.abs(ecartX) > 40 && Math.abs(ecartX) > Math.abs(ecartY)) {
        vientDeGlisser = true;
        window.setTimeout(function () {
          vientDeGlisser = false;
        }, 400);
        afficher(position + (ecartX < 0 ? 1 : -1), ecartX < 0 ? 1 : -1);
      }
    };
    fenetre.addEventListener(
      "touchstart",
      function (evenement) {
        commencerGlissement(
          evenement.changedTouches[0].clientX,
          evenement.changedTouches[0].clientY,
        );
      },
      { passive: true },
    );
    fenetre.addEventListener("touchend", function (evenement) {
      terminerGlissement(
        evenement.changedTouches[0].clientX,
        evenement.changedTouches[0].clientY,
      );
    });
    fenetre.addEventListener("pointerdown", function (evenement) {
      if ("mouse" === evenement.pointerType) {
        commencerGlissement(evenement.clientX, evenement.clientY);
      }
    });
    fenetre.addEventListener("pointerup", function (evenement) {
      if ("mouse" === evenement.pointerType) {
        terminerGlissement(evenement.clientX, evenement.clientY);
      }
    });
    fenetre.addEventListener("close", function () {
      imageAgrandie.removeAttribute("src");
      if (declencheur) {
        declencheur.focus();
      }
    });
    document.body.append(fenetre);
  };

  document.addEventListener("click", function (evenement) {
    if (
      evenement.defaultPrevented ||
      evenement.button !== 0 ||
      evenement.metaKey ||
      evenement.ctrlKey ||
      evenement.shiftKey ||
      evenement.altKey
    ) {
      return;
    }
    var lien = evenement.target.closest("a[href]");
    if (
      !lien ||
      (!lien.hasAttribute("data-agrandir-affiche") &&
        !lien.querySelector("img"))
    ) {
      return;
    }
    var adresse = adresseImageSure(lien);
    if (!adresse) {
      return;
    }
    evenement.preventDefault();
    if (!fenetre) {
      creerFenetre();
    }
    declencheur = lien;
    serie = liensDeSerie(lien);
    fenetre.classList.toggle("affiche-agrandie--serie", serie.length > 1);
    fenetre.showModal();
    afficher(Math.max(0, serie.indexOf(lien)), 0);
  });
})();
