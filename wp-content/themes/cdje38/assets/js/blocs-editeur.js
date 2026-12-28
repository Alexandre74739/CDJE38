(function (blocs, editeur, element, composants, rendu) {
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
            { className: "tournois__entete" },
            el(editeur.InnerBlocks, { template: modeleEntete }),
          ),
          el(rendu, {
            block: "cdje38/prochains-tournois",
            attributes: { nombre: attributs.nombre, types: types },
            urlQueryArgs: { cdje38_liste_seule: 1 },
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
            { className: "actualites__entete" },
            el(editeur.InnerBlocks, { template: modeleActualites }),
          ),
          el(rendu, {
            block: "cdje38/dernieres-actualites",
            attributes: { nombre: attributs.nombre },
            urlQueryArgs: { cdje38_liste_seule: 1 },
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
})(
  window.wp.blocks,
  window.wp.blockEditor,
  window.wp.element,
  window.wp.components,
  window.wp.serverSideRender,
);
