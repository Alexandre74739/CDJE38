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

    fenetre.append(fermer, imageAgrandie);
    fenetre.addEventListener("click", function (evenement) {
      if (evenement.target !== imageAgrandie && evenement.target !== fermer) {
        fenetre.close();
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
    var vignette = lien.querySelector("img");
    declencheur = lien;
    imageAgrandie.alt = vignette
      ? vignette.alt.replace(/^Agrandir l’affiche : /, "Affiche : ")
      : "";
    imageAgrandie.src = adresse;
    fenetre.showModal();
    if (!mouvementReduit) {
      Motion.animate(
        imageAgrandie,
        { opacity: [0, 1], scale: [0.92, 1] },
        { duration: 0.45, ease: [0.22, 1, 0.36, 1] },
      );
    }
  });
})();
