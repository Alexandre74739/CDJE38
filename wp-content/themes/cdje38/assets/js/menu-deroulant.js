(function () {
  var compteur = 0;

  function creerMenu(conteneur) {
    var natif = conteneur.querySelector("select");
    var libelle = conteneur.querySelector(".champ__libelle");
    var cadre = conteneur.querySelector(".menu-deroulant__cadre");
    if (
      !natif ||
      !libelle ||
      !cadre ||
      conteneur.classList.contains("est-ameliore")
    ) {
      return;
    }

    compteur++;
    var identifiant = "menu-deroulant-" + compteur;
    var bouton = document.createElement("button");
    var liste = document.createElement("ul");
    var options = [];
    var indexActif = natif.selectedIndex;

    bouton.type = "button";
    bouton.className = "champ__saisie menu-deroulant__bouton";
    bouton.id = identifiant + "-bouton";
    bouton.setAttribute("aria-haspopup", "listbox");
    bouton.setAttribute("aria-expanded", "false");
    bouton.setAttribute("aria-controls", identifiant + "-liste");
    bouton.setAttribute("aria-labelledby", libelle.id + " " + bouton.id);

    liste.className = "menu-deroulant__liste";
    liste.id = identifiant + "-liste";
    liste.setAttribute("role", "listbox");
    liste.setAttribute("tabindex", "-1");
    liste.setAttribute("aria-labelledby", libelle.id);
    liste.hidden = true;

    Array.prototype.forEach.call(natif.options, function (option, index) {
      var element = document.createElement("li");
      element.id = identifiant + "-option-" + index;
      element.className = "menu-deroulant__option";
      element.setAttribute("role", "option");
      element.textContent = option.textContent;
      element.addEventListener("click", function () {
        choisir(index);
        fermer(true);
      });
      element.addEventListener("mousemove", function () {
        activer(index);
      });
      liste.appendChild(element);
      options.push(element);
    });

    libelle.removeAttribute("for");
    libelle.addEventListener("click", function () {
      bouton.focus();
    });
    natif.tabIndex = -1;
    natif.setAttribute("aria-hidden", "true");
    cadre.appendChild(bouton);
    cadre.appendChild(liste);
    conteneur.classList.add("est-ameliore");

    function synchroniser() {
      indexActif = natif.selectedIndex;
      bouton.textContent = natif.options[natif.selectedIndex]
        ? natif.options[natif.selectedIndex].textContent
        : "";
      options.forEach(function (element, index) {
        element.setAttribute(
          "aria-selected",
          index === natif.selectedIndex ? "true" : "false",
        );
      });
    }

    function activer(index) {
      indexActif = Math.max(0, Math.min(options.length - 1, index));
      options.forEach(function (element, position) {
        element.classList.toggle("est-actif", position === indexActif);
      });
      liste.setAttribute("aria-activedescendant", options[indexActif].id);
      var haut = options[indexActif].offsetTop;
      var bas = haut + options[indexActif].offsetHeight;
      if (haut < liste.scrollTop) {
        liste.scrollTop = haut;
      } else if (bas > liste.scrollTop + liste.clientHeight) {
        liste.scrollTop = bas - liste.clientHeight;
      }
    }

    function choisir(index) {
      if (natif.selectedIndex !== index) {
        natif.selectedIndex = index;
        synchroniser();
        natif.dispatchEvent(new Event("change", { bubbles: true }));
      }
    }

    function ouvrir() {
      liste.hidden = false;
      bouton.setAttribute("aria-expanded", "true");
      conteneur.classList.add("est-ouvert");
      activer(natif.selectedIndex);
      liste.focus();
      document.addEventListener("pointerdown", clicExterieur);
    }

    function fermer(rendreFocus) {
      liste.hidden = true;
      bouton.setAttribute("aria-expanded", "false");
      conteneur.classList.remove("est-ouvert");
      document.removeEventListener("pointerdown", clicExterieur);
      if (rendreFocus) {
        bouton.focus();
      }
    }

    function clicExterieur(evenement) {
      if (!conteneur.contains(evenement.target)) {
        fermer(false);
      }
    }

    bouton.addEventListener("click", function () {
      if (liste.hidden) {
        ouvrir();
      } else {
        fermer(true);
      }
    });

    bouton.addEventListener("keydown", function (evenement) {
      if ("ArrowDown" === evenement.key || "ArrowUp" === evenement.key) {
        evenement.preventDefault();
        ouvrir();
      }
    });

    liste.addEventListener("keydown", function (evenement) {
      switch (evenement.key) {
        case "ArrowDown":
          evenement.preventDefault();
          activer(indexActif + 1);
          break;
        case "ArrowUp":
          evenement.preventDefault();
          activer(indexActif - 1);
          break;
        case "Home":
          evenement.preventDefault();
          activer(0);
          break;
        case "End":
          evenement.preventDefault();
          activer(options.length - 1);
          break;
        case "Enter":
        case " ":
          evenement.preventDefault();
          choisir(indexActif);
          fermer(true);
          break;
        case "Escape":
          evenement.preventDefault();
          fermer(true);
          break;
        case "Tab":
          choisir(indexActif);
          fermer(false);
          break;
      }
    });

    liste.addEventListener("blur", function () {
      window.setTimeout(function () {
        if (!liste.hidden && !conteneur.contains(document.activeElement)) {
          fermer(false);
        }
      }, 0);
    });

    natif.addEventListener("cdje38:synchroniser", synchroniser);
    synchroniser();
  }

  document.querySelectorAll("[data-menu-deroulant]").forEach(creerMenu);
})();
