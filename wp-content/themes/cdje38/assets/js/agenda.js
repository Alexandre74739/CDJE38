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
  var titrePage = document.querySelector(".semi-hero h1");
  var mouvementReduit = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  var animer = window.Motion && !mouvementReduit;
  var douceur = [0.22, 1, 0.36, 1];
  var delaiSaisie = 350;
  var minuteurSaisie = null;
  var requeteEnCours = null;

  function adresseDuFormulaire() {
    var donnees = new FormData(formulaire);
    var type = String(donnees.get("type_evenement") || "").trim();
    var saison = String(donnees.get("saison") || "");
    var recherche = String(donnees.get("recherche") || "").trim();
    var adresse = formulaire.action.replace(/\/?$/, "/");
    var parametres = new URLSearchParams();

    if (type) {
      adresse += "type/" + encodeURIComponent(type) + "/";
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

  function remplirFormulaire(adresse) {
    var url = new URL(adresse);
    var type = url.pathname.match(/\/type\/([^/]+)\/?/);
    champRecherche.value = url.searchParams.get("recherche") || "";
    if (menuSaison) {
      menuSaison.value = url.searchParams.get("saison") || saisonCourante;
      menuSaison.dispatchEvent(new Event("cdje38:synchroniser"));
    }
    formulaire
      .querySelectorAll('input[name="type_evenement"]')
      .forEach(function (choix) {
        choix.checked =
          choix.value === (type ? decodeURIComponent(type[1]) : "");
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
        var nouveauTitre = page.querySelector(".semi-hero h1");
        if (!nouveauxResultats) {
          throw new Error("contenu");
        }
        resultats.innerHTML = nouveauxResultats.innerHTML;
        resultats.removeAttribute("aria-busy");
        requeteEnCours = null;

        if (titrePage && nouveauTitre) {
          titrePage.textContent = nouveauTitre.textContent;
        }
        if ("ajout" === historique) {
          history.pushState({ agenda: true }, "", adresse);
        } else if ("remplacement" === historique) {
          history.replaceState({ agenda: true }, "", adresse);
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
    if (adresse === window.location.href) {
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

  window.addEventListener("popstate", function () {
    remplirFormulaire(window.location.href);
    charger(window.location.href, "");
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
