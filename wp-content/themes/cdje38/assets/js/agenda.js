(function () {
  var formulaire = document.querySelector(".agenda-outils");
  var resultats = document.getElementById("agenda-resultats");
  var annonce = document.getElementById("agenda-annonce");

  if (!formulaire || !resultats || !window.fetch || !window.URLSearchParams) {
    return;
  }

  var champRecherche = formulaire.querySelector('input[type="search"]');
  var menuSaison = formulaire.querySelector('select[name="saison"]');
  var saisonCourante = formulaire.getAttribute("data-saison-courante") || "";
  var nomFiltre =
    formulaire.getAttribute("data-nom-filtre") || "type_evenement";
  var cheminFiltre = formulaire.hasAttribute("data-chemin-filtre")
    ? formulaire.getAttribute("data-chemin-filtre")
    : "type/";
  var contenuEntete = document.querySelector(".semi-hero__contenu");
  var mouvementReduit = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  var animer = window.Motion && !mouvementReduit;
  var douceur = [0.22, 1, 0.36, 1];
  var delaiSaisie = 350;
  var minuteurSaisie = null;
  var requeteEnCours = null;
  var adresseAffichee = formulaire.action;
  var adresseActuelle = window.location.href;

  function adresseDuFormulaire() {
    var donnees = new FormData(formulaire);
    var filtre = String(donnees.get(nomFiltre) || "").trim();
    var saison = String(donnees.get("saison") || "");
    var recherche = String(donnees.get("recherche") || "").trim();
    var adresse = formulaire.action.replace(/\/?$/, "/");
    var parametres = new URLSearchParams();

    if (filtre) {
      adresse += cheminFiltre + encodeURIComponent(filtre) + "/";
    }
    if (saison && saison !== saisonCourante) {
      parametres.set("saison", saison);
    }
    if (recherche) {
      parametres.set("recherche", recherche);
    }
    var requete = parametres.toString();
    return new URL(adresse + (requete ? "?" + requete : "")).href;
  }

  function filtreDeAdresse(url) {
    var base = new URL(formulaire.action).pathname.replace(/\/?$/, "/");
    if (url.pathname.indexOf(base + cheminFiltre) !== 0) {
      return "";
    }
    var segment = url.pathname
      .slice((base + cheminFiltre).length)
      .split("/")[0];
    return segment && segment !== "page" ? decodeURIComponent(segment) : "";
  }

  function remplirFormulaire(adresse) {
    var url = new URL(adresse);
    var filtre = filtreDeAdresse(url);
    champRecherche.value = url.searchParams.get("recherche") || "";
    if (menuSaison) {
      menuSaison.value = url.searchParams.get("saison") || saisonCourante;
      menuSaison.dispatchEvent(new Event("cdje38:synchroniser"));
    }
    formulaire
      .querySelectorAll('input[name="' + nomFiltre + '"]')
      .forEach(function (choix) {
        choix.checked = choix.value === filtre;
      });
  }

  function animerCartes(attente) {
    if (!animer) {
      return;
    }
    Motion.animate(
      resultats.querySelectorAll(
        ".agenda__compte, .agenda__annee, .agenda-groupe__mois, .liste-evenements__element",
      ),
      { opacity: [0, 1], y: [16, 0] },
      {
        duration: 0.4,
        ease: douceur,
        delay: Motion.stagger(0.04, { startDelay: attente || 0 }),
      },
    );
  }

  function remonterVersFormulaire() {
    var haut = formulaire.getBoundingClientRect().top;
    if (haut < 0) {
      window.scrollTo({
        top: window.scrollY + haut - 16,
        behavior: mouvementReduit ? "auto" : "smooth",
      });
    }
  }

  function charger(adresse, historique) {
    if (requeteEnCours) {
      requeteEnCours.abort();
    }
    requeteEnCours = new AbortController();
    resultats.setAttribute("aria-busy", "true");

    fetch(adresse, {
      signal: requeteEnCours.signal,
      credentials: "same-origin",
      headers: { Accept: "text/html" },
    })
      .then(function (reponse) {
        if (!reponse.ok) {
          throw new Error(String(reponse.status));
        }
        return reponse.text();
      })
      .then(function (html) {
        var page = new DOMParser().parseFromString(html, "text/html");
        var nouveauxResultats = page.getElementById("agenda-resultats");
        var nouvelEntete = page.querySelector(".semi-hero__contenu");
        if (!nouveauxResultats) {
          throw new Error("contenu");
        }
        resultats.innerHTML = nouveauxResultats.innerHTML;
        resultats.removeAttribute("aria-busy");
        requeteEnCours = null;

        if (contenuEntete && nouvelEntete) {
          contenuEntete.innerHTML = nouvelEntete.innerHTML;
        }
        adresseActuelle = adresse;
        if ("ajout" === historique) {
          history.pushState({ agenda: adresse }, "", adresseAffichee);
        } else if ("remplacement" === historique) {
          history.replaceState({ agenda: adresse }, "", adresseAffichee);
        }
        if (page.title) {
          document.title = page.title;
        }

        var compte = resultats.querySelector(".agenda__compte");
        if (annonce && compte) {
          annonce.textContent = compte.textContent.trim();
        }
        animerCartes();
      })
      .catch(function (erreur) {
        if ("AbortError" === erreur.name) {
          return;
        }
        window.location.href = adresse;
      });
  }

  function actualiser(historique) {
    window.clearTimeout(minuteurSaisie);
    var adresse = adresseDuFormulaire();
    if (adresse === adresseActuelle) {
      return;
    }
    charger(adresse, historique);
  }

  champRecherche.addEventListener("input", function () {
    window.clearTimeout(minuteurSaisie);
    minuteurSaisie = window.setTimeout(function () {
      actualiser("remplacement");
    }, delaiSaisie);
  });

  formulaire.addEventListener("change", function (evenement) {
    if (evenement.target !== champRecherche) {
      actualiser("ajout");
    }
  });

  formulaire.addEventListener("submit", function (evenement) {
    evenement.preventDefault();
    actualiser("ajout");
  });

  resultats.addEventListener("click", function (evenement) {
    var lien = evenement.target.closest(
      ".nav-links a, .agenda__vide a, .agenda__autre-saison",
    );
    if (!lien || evenement.metaKey || evenement.ctrlKey || evenement.shiftKey) {
      return;
    }
    evenement.preventDefault();
    if (!lien.closest(".nav-links")) {
      remplirFormulaire(lien.href);
    }
    charger(lien.href, "ajout");
    remonterVersFormulaire();
  });

  history.replaceState({ agenda: adresseActuelle }, "", window.location.href);

  window.addEventListener("popstate", function (evenement) {
    var adresse =
      evenement.state && evenement.state.agenda
        ? evenement.state.agenda
        : window.location.href;
    remplirFormulaire(adresse);
    charger(adresse, "");
  });

  if (animer) {
    var semiHero = document.querySelector(".semi-hero");
    if (semiHero) {
      Motion.animate(
        semiHero.querySelectorAll(".semi-hero__contenu > *"),
        { opacity: [0, 1], x: [-32, 0] },
        { duration: 0.6, ease: douceur, delay: Motion.stagger(0.08) },
      );
    }
    animerCartes(0.3);
  }
})();
