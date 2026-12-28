(function (blocs, editeur, element, composants, rendu, donneesWp) {
  "use strict";

  var el = element.createElement;
  var donnees = window.cdje38Blocs || {};
  var logo = donnees.logo;
  var typesEvenement = donnees.types || [];

  blocs.registerBlockType("cdje38/logo-anime", {
    edit: function () {
      return el(
        "div",
        editeur.useBlockProps({ className: "bandeau__logo-editeur" }),
        logo
          ? el("img", { className: "bandeau__logo", src: logo, alt: "" })
          : "Choisissez le logo dans Personnaliser > Identité du site.",
      );
    },
    save: function () {
      return null;
    },
  });

  var modeleEntete = [
    [
      "core/heading",
      {
        level: 2,
        content: "Où jouer aux échecs en Isère ces prochaines semaines",
      },
    ],
    [
      "core/paragraph",
      {
        content:
          "Premier tournoi ou habitué des opens, vous trouverez ici les compétitions organisées près de chez vous par les clubs et le comité. Ouvrez celle qui vous tente pour connaître l'horaire, l'adresse de la salle et la façon de vous inscrire.",
      },
    ],
    [
      "core/buttons",
      {},
      [
        [
          "core/button",
          {
            className: "is-style-dore",
            text: "Voir tous les tournois de la saison",
            url: "/actualites/",
          },
        ],
      ],
    ],
  ];

  blocs.registerBlockType("cdje38/prochains-tournois", {
    edit: function (proprietes) {
      var attributs = proprietes.attributes;
      var types = attributs.types || [];

      var basculerType = function (slug, coche) {
        var suivants = types.filter(function (type) {
          return type !== slug;
        });
        if (coche) {
          suivants.push(slug);
        }
        proprietes.setAttributes({ types: suivants });
      };

      return el(
        "section",
        editeur.useBlockProps({ className: "tournois" }),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Événements affichés" },
            el(
              "p",
              null,
              "La liste se remplit seule avec les prochains événements du menu Agenda, du plus proche au plus lointain.",
            ),
            el(composants.RangeControl, {
              label: "Nombre d'événements",
              min: 3,
              max: 6,
              value: attributs.nombre,
              onChange: function (valeur) {
                proprietes.setAttributes({ nombre: valeur });
              },
            }),
            el("p", null, "Types affichés (aucun coché : tous les types)"),
            typesEvenement.map(function (type) {
              return el(composants.CheckboxControl, {
                key: type.slug,
                label: type.nom,
                checked: types.indexOf(type.slug) !== -1,
                onChange: function (coche) {
                  basculerType(type.slug, coche);
                },
              });
            }),
          ),
        ),
        el(
          "div",
          { className: "tournois__grille conteneur" },
          el(
            "div",
            editeur.useInnerBlocksProps(
              { className: "tournois__entete" },
              { template: modeleEntete },
            ),
          ),
          el(rendu, {
            block: "cdje38/prochains-tournois",
            attributes: { nombre: attributs.nombre, types: types },
            urlQueryArgs: { cdje38_liste_seule: 1 },
            className: "apercu-editeur",
          }),
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  var modeleActualites = [
    [
      "core/heading",
      { level: 2, content: "Les dernières nouvelles des échecs en Isère" },
    ],
    [
      "core/paragraph",
      {
        content:
          "Résultats des championnats départementaux, nouvelles des clubs, échos de la presse : le comité rassemble ici ce qui fait bouger les échiquiers isérois.",
      },
    ],
    [
      "core/paragraph",
      {
        content:
          "Que vous jouiez en club, en compétition ou simplement pour le plaisir, vous suivez la saison au fil des semaines, sans rien manquer.",
      },
    ],
    [
      "core/buttons",
      {},
      [
        [
          "core/button",
          {
            className: "is-style-outline",
            text: "Toutes les actualités",
            url: "/actualites/",
          },
        ],
      ],
    ],
  ];

  blocs.registerBlockType("cdje38/dernieres-actualites", {
    edit: function (proprietes) {
      var attributs = proprietes.attributes;

      return el(
        "section",
        editeur.useBlockProps({ className: "actualites" }),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Actualités affichées" },
            el(
              "p",
              null,
              "La liste se remplit seule avec les derniers articles du menu Articles, le plus récent en premier.",
            ),
            el(composants.RangeControl, {
              label: "Nombre d'actualités",
              min: 3,
              max: 7,
              value: attributs.nombre,
              onChange: function (valeur) {
                proprietes.setAttributes({ nombre: valeur });
              },
            }),
          ),
        ),
        el(
          "div",
          { className: "actualites__grille conteneur" },
          el(
            "div",
            editeur.useInnerBlocksProps(
              { className: "actualites__entete" },
              { template: modeleActualites },
            ),
          ),
          el(rendu, {
            block: "cdje38/dernieres-actualites",
            attributes: { nombre: attributs.nombre },
            urlQueryArgs: { cdje38_liste_seule: 1 },
            className: "apercu-editeur",
          }),
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  var modeleCarteClubs = [
    [
      "core/heading",
      { level: 2, content: "Un club d'échecs près de chez vous" },
    ],
    [
      "core/paragraph",
      {
        content:
          "Apprendre à jouer, reprendre après des années ou trouver enfin des adversaires à votre niveau, sans faire des kilomètres chaque semaine : c'est souvent ce qui pousse la porte d'un club. Partout en Isère, des bords du Rhône jusqu'aux vallées des Alpes, seize clubs accueillent les débutants comme les joueurs aguerris.",
      },
    ],
    [
      "core/paragraph",
      {
        content:
          "Repérez le plus proche sur la carte ou choisissez-le dans la liste. Sa fiche vous donne l'adresse de la salle et vous mène à son site pour prendre contact.",
      },
    ],
  ];

  blocs.registerBlockType("cdje38/carte-clubs", {
    edit: function () {
      return el(
        "section",
        editeur.useBlockProps({ className: "carte-clubs" }),
        el(
          "div",
          { className: "carte-clubs__grille conteneur" },
          el(
            "div",
            { className: "carte-clubs__texte" },
            el(editeur.InnerBlocks, { template: modeleCarteClubs }),
          ),
          el(
            "p",
            { className: "carte-clubs__apercu" },
            "La carte des clubs s'affiche ici sur le site. Les clubs se gèrent dans le menu Clubs de l'administration.",
          ),
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  var modeleListeClubs = [
    [
      "core/heading",
      { level: 2, content: "Tous les clubs d'échecs, d'un coup d'œil" },
    ],
    [
      "core/paragraph",
      {
        content:
          "Salle, soirs de jeu, téléphone : comparez les clubs en un instant, puis ouvrez la fiche de celui qui vous tente pour voir ses tournois et ses actualités.",
      },
    ],
  ];

  blocs.registerBlockType("cdje38/liste-clubs", {
    edit: function () {
      return el(
        "section",
        editeur.useBlockProps({ className: "agenda liste-clubs" }),
        el(
          "div",
          { className: "conteneur" },
          el(
            "div",
            { className: "liste-clubs__entete" },
            el(editeur.InnerBlocks, { template: modeleListeClubs }),
          ),
          el(rendu, {
            block: "cdje38/liste-clubs",
            urlQueryArgs: { cdje38_liste_seule: 1 },
            className: "apercu-editeur",
          }),
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  var photoDuComite = function (proprietes, role, libelle) {
    var idPhoto = proprietes.attributes[role];
    var media = donneesWp.useSelect(
      function (selection) {
        return idPhoto ? selection("core").getMedia(idPhoto) : null;
      },
      [idPhoto],
    );
    var tailles = (media && media.media_details && media.media_details.sizes) || {};
    var adresse = media
      ? (tailles.large || tailles.full || {}).source_url || media.source_url
      : "";

    return el(
      "figure",
      { className: "comite__photo comite__photo--" + role },
      adresse
        ? el("img", { src: adresse, alt: media.alt_text || "" })
        : el("span", { className: "photos-comite__vide" }, libelle),
      el(
        editeur.MediaUploadCheck,
        null,
        el(editeur.MediaUpload, {
          allowedTypes: ["image"],
          value: idPhoto,
          onSelect: function (choix) {
            var changement = {};
            changement[role] = choix.id;
            proprietes.setAttributes(changement);
          },
          render: function (outils) {
            return el(
              "button",
              {
                type: "button",
                className: "photos-comite__changer",
                onClick: outils.open,
              },
              adresse ? "Changer la photo" : "Choisir une photo",
            );
          },
        }),
      ),
    );
  };

  blocs.registerBlockType("cdje38/photos-comite", {
    edit: function (proprietes) {
      return el(
        "div",
        editeur.useBlockProps({ className: "comite__photos" }),
        photoDuComite(proprietes, "principale", "Photo principale"),
        photoDuComite(proprietes, "secondaire", "Seconde photo"),
      );
    },
    save: function () {
      return null;
    },
  });
})(
  window.wp.blocks,
  window.wp.blockEditor,
  window.wp.element,
  window.wp.components,
  window.wp.serverSideRender,
  window.wp.data,
);
