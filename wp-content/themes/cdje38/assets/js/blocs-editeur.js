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
            text: "Voir tout l'agenda de la saison",
            url: "/agenda/",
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
})(
  window.wp.blocks,
  window.wp.blockEditor,
  window.wp.element,
  window.wp.components,
  window.wp.serverSideRender,
);
