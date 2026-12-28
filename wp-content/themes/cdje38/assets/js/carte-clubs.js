(function () {
  "use strict";

  var L = window.L;
  var cartes = document.querySelectorAll("[data-carte-clubs]");
  var sansAnimation = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  if (!L || !cartes.length) {
    return;
  }

  var geoplateforme =
    "https://data.geopf.fr/wmts?SERVICE=WMTS&REQUEST=GetTile&VERSION=1.0.0&TILEMATRIXSET=PM&TILEMATRIX={z}&TILEROW={y}&TILECOL={x}";

  function lireClubs(element) {
    try {
      var clubs = JSON.parse(element.getAttribute("data-carte-clubs") || "[]");
      return Array.isArray(clubs) ? clubs : [];
    } catch (erreur) {
      return [];
    }
  }

  function remplirAdresse(conteneur, texte) {
    conteneur.textContent = "";
    String(texte || "")
      .split(/\n+/)
      .filter(Boolean)
      .forEach(function (ligne, position) {
        if (position) {
          conteneur.appendChild(document.createElement("br"));
        }
        conteneur.appendChild(document.createTextNode(ligne));
      });
  }

  function lancer(element) {
    var clubs = lireClubs(element);
    var seule = element.hasAttribute("data-carte-seule");
    var bloc = element.closest(
      seule ? ".fiche-evenement__carte" : ".carte-clubs",
    );
    var fiche = bloc && bloc.querySelector("[data-fiche-club]");
    if (!clubs.length || !bloc || (!seule && !fiche)) {
      return;
    }

    var nom = fiche && fiche.querySelector("[data-fiche-nom]");
    var adresse = fiche && fiche.querySelector("[data-fiche-adresse]");
    var site = fiche && fiche.querySelector("[data-fiche-site]");
    var page = fiche && fiche.querySelector("[data-fiche-page]");
    var fermer = fiche && fiche.querySelector("[data-fermer-fiche]");
    var choix = bloc.querySelector(".carte-clubs__choix select");

    var carte = L.map(element, {
      zoomControl: false,
      scrollWheelZoom: !seule,
      wheelPxPerZoomLevel: 90,
      maxZoom: 19,
      zoomAnimation: !sansAnimation,
      fadeAnimation: !sansAnimation,
      markerZoomAnimation: !sansAnimation,
    });

    var limites = L.latLngBounds(
      clubs.map(function (club) {
        return [club.latitude, club.longitude];
      }),
    );
    var marges = { padding: [32, 32] };
    if (seule) {
      carte.setView(limites.getCenter(), 17, { animate: false });
      carte.setMinZoom(10);
    } else {
      carte.fitBounds(limites, Object.assign({ animate: false }, marges));
      carte.setMinZoom(carte.getZoom());
    }

    L.control
      .zoom({
        position: "bottomright",
        zoomInTitle: "Zoomer",
        zoomOutTitle: "Dézoomer",
      })
      .addTo(carte);
    carte.attributionControl.setPrefix(
      '<a href="https://leafletjs.com">Leaflet</a>',
    );

    var attributionIgn =
      'Photos, plan et relief <a href="https://geoservices.ign.fr/">IGN</a>';

    function creerCouche(calque, reglages) {
      return L.tileLayer(geoplateforme + calque, reglages);
    }

    var fonds = {
      satellite: L.layerGroup([
        creerCouche(
          "&LAYER=ORTHOIMAGERY.ORTHOPHOTOS&STYLE=normal&FORMAT=image/jpeg",
          { maxZoom: 19, attribution: attributionIgn },
        ),
        creerCouche(
          "&LAYER=ELEVATION.ELEVATIONGRIDCOVERAGE.SHADOW&STYLE=estompage_grayscale&FORMAT=image/png",
          { maxZoom: 13, opacity: 0.55, className: "carte-clubs__relief" },
        ),
      ]),
      relief: L.layerGroup([
        creerCouche(
          "&LAYER=GEOGRAPHICALGRIDSYSTEMS.PLANIGNV2&STYLE=normal&FORMAT=image/png",
          {
            maxZoom: 19,
            attribution: attributionIgn,
            className: "carte-clubs__plan",
          },
        ),
        creerCouche(
          "&LAYER=ELEVATION.ELEVATIONGRIDCOVERAGE.SHADOW&STYLE=estompage_grayscale&FORMAT=image/png",
          {
            maxZoom: 19,
            maxNativeZoom: 15,
            opacity: 0.9,
            className: "carte-clubs__ombre",
          },
        ),
        creerCouche(
          "&LAYER=ELEVATION.CONTOUR.LINE&STYLE=normal&FORMAT=image/png",
          {
            maxZoom: 19,
            maxNativeZoom: 18,
            opacity: 0.28,
            className: "carte-clubs__courbes",
          },
        ),
      ]),
    };
    var fondActif = "satellite";
    fonds.satellite.addTo(carte);

    var calques = bloc.querySelector("[data-calques]");
    if (calques) {
      calques.hidden = false;
      calques.querySelectorAll("[data-calque]").forEach(function (bouton) {
        bouton.addEventListener("click", function () {
          var choisi = bouton.getAttribute("data-calque");
          if (choisi === fondActif || !fonds[choisi]) {
            return;
          }
          carte.removeLayer(fonds[fondActif]);
          fonds[choisi].addTo(carte);
          fondActif = choisi;
          calques.querySelectorAll("[data-calque]").forEach(function (autre) {
            autre.setAttribute(
              "aria-pressed",
              String(autre.getAttribute("data-calque") === choisi),
            );
          });
        });
      });
    }

    var marqueurs = {};
    var clubOuvert = "";
    var retour = null;

    function synchroniserChoix(valeur) {
      if (!choix || choix.value === valeur) {
        return;
      }
      choix.value = valeur;
      choix.dispatchEvent(new Event("cdje38:synchroniser"));
    }

    function marquerActif(idClub) {
      Object.keys(marqueurs).forEach(function (cle) {
        var icone = marqueurs[cle].getElement();
        if (!icone) {
          return;
        }
        icone.classList.toggle("est-actif", cle === idClub);
        marqueurs[cle].setZIndexOffset(cle === idClub ? 1000 : 0);
        if (cle === idClub) {
          icone.setAttribute("aria-current", "true");
        } else {
          icone.removeAttribute("aria-current");
        }
      });
    }

    function montrer(position) {
      carte.flyTo(position, Math.max(carte.getZoom(), 17), {
        animate: !sansAnimation,
        duration: 0.8,
      });
    }

    function ouvrirFiche(club, origine, porterLeFocus) {
      clubOuvert = String(club.id);
      retour = origine || null;

      nom.textContent = club.nom;
      remplirAdresse(adresse, club.adresse || club.ville);
      if (/^https?:\/\//i.test(club.site || "")) {
        site.href = club.site;
        site.hidden = false;
      } else {
        site.removeAttribute("href");
        site.hidden = true;
      }
      if (page) {
        var lienFiche = club.fiche || "";
        var memeSite = lienFiche.indexOf(window.location.origin + "/") === 0;
        if (memeSite) {
          page.href = lienFiche;
        } else {
          page.removeAttribute("href");
        }
        page.hidden = !memeSite;
      }

      fiche.hidden = false;
      marquerActif(clubOuvert);
      synchroniserChoix(clubOuvert);

      montrer(marqueurs[clubOuvert].getLatLng());

      if (porterLeFocus) {
        nom.focus({ preventScroll: true });
      }
    }

    function fermerFiche(rendreLeFocus) {
      if (fiche.hidden) {
        return;
      }
      fiche.hidden = true;
      clubOuvert = "";
      marquerActif("");
      synchroniserChoix("");
      if (rendreLeFocus && retour) {
        retour.focus({ preventScroll: true });
      }
    }

    function toutVoir() {
      fermerFiche(false);
      carte.flyToBounds(limites, {
        padding: marges.padding,
        animate: !sansAnimation,
        duration: 0.8,
      });
    }

    clubs.forEach(function (club) {
      var marqueur = L.marker([club.latitude, club.longitude], {
        icon: L.divIcon({
          className: "carte-clubs__repere",
          html: "<span></span>",
          iconSize: [32, 40],
          iconAnchor: [16, 40],
        }),
        keyboard: !seule,
        interactive: !seule,
        riseOnHover: !seule,
      });
      marqueur.addTo(carte);
      marqueurs[club.id] = marqueur;
      if (seule) {
        return;
      }

      var icone = marqueur.getElement();
      icone.setAttribute("role", "button");
      icone.setAttribute(
        "aria-label",
        club.nom + (club.ville ? ", " + club.ville : ""),
      );

      marqueur.on("click", function () {
        ouvrirFiche(club, icone, false);
      });
      icone.addEventListener("keydown", function (evenement) {
        if (evenement.key === "Enter" || evenement.key === " ") {
          evenement.preventDefault();
          evenement.stopPropagation();
          ouvrirFiche(club, icone, true);
        }
      });
    });

    if (seule) {
      return;
    }

    fermer.addEventListener("click", function () {
      fermerFiche(true);
    });

    bloc.addEventListener("keydown", function (evenement) {
      if (
        evenement.key === "Escape" &&
        !fiche.hidden &&
        !evenement.target.closest(".menu-deroulant")
      ) {
        fermerFiche(true);
      }
    });

    if (choix) {
      choix.addEventListener("change", function () {
        var club = clubs.find(function (candidat) {
          return String(candidat.id) === choix.value;
        });
        if (!club) {
          toutVoir();
          return;
        }
        if (String(club.id) !== clubOuvert) {
          ouvrirFiche(
            club,
            bloc.querySelector(".menu-deroulant__bouton") || choix,
            false,
          );
        }
      });
    }
  }

  cartes.forEach(function (element) {
    if (!("IntersectionObserver" in window)) {
      lancer(element);
      return;
    }
    var observateur = new IntersectionObserver(
      function (entrees) {
        if (entrees[0].isIntersecting) {
          observateur.disconnect();
          lancer(element);
        }
      },
      { rootMargin: "0px 0px -15% 0px" },
    );
    observateur.observe(element);
  });
})();
