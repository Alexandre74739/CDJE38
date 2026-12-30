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

  var competitions = donnees.competitions || [];

  var sectionAvecApercu = function (nomBloc, modele, attributs) {
    return el(
      "div",
      { className: "conteneur" },
      el(
        "div",
        { className: "section-entete" },
        el(editeur.InnerBlocks, { template: modele }),
      ),
      el(rendu, {
        block: nomBloc,
        attributes: attributs,
        urlQueryArgs: { cdje38_liste_seule: 1 },
        className: "apercu-editeur",
      }),
    );
  };

  var choixCompetition = function (proprietes, libelle, aide) {
    return el(
      composants.PanelBody,
      { title: "Compétition" },
      el(composants.SelectControl, {
        label: libelle,
        value: proprietes.attributes.competition,
        options: competitions.map(function (competition) {
          return { label: competition.nom, value: competition.slug };
        }),
        onChange: function (valeur) {
          proprietes.setAttributes({ competition: valeur });
        },
        __nextHasNoMarginBottom: true,
      }),
      el("p", null, aide),
    );
  };

  var blocSection = function (nom, classe, modele, panneaux, attributs) {
    blocs.registerBlockType(nom, {
      edit: function (proprietes) {
        return el(
          "section",
          editeur.useBlockProps({ className: "agenda " + classe }),
          el(editeur.InspectorControls, null, panneaux(proprietes)),
          sectionAvecApercu(nom, modele, attributs(proprietes.attributes)),
        );
      },
      save: function () {
        return el(editeur.InnerBlocks.Content);
      },
    });
  };

  var aucunAttribut = function () {
    return {};
  };

  var attributCompetition = function (attributs) {
    return { competition: attributs.competition };
  };

  blocSection(
    "cdje38/competitions",
    "competitions",
    [
      [
        "core/heading",
        { level: 2, content: "Votre parcours, de l'Isère au titre national" },
      ],
      [
        "core/paragraph",
        {
          content:
            "Choisissez votre profil : vous voyez par quelle compétition commencer en Isère, ce qu'elle permet d'atteindre ensuite et la date de chaque étape.",
        },
      ],
    ],
    function () {
      return el(
        composants.PanelBody,
        { title: "Parcours affichés" },
        el(
          "p",
          null,
          "Les parcours se construisent seuls avec le menu Agenda, Compétitions officielles : le public de chaque compétition donne l'onglet, la compétition suivante dessine le chemin, et les dates viennent des événements rattachés.",
        ),
      );
    },
    aucunAttribut,
  );

  blocSection(
    "cdje38/etapes-competition",
    "etapes",
    [
      ["core/heading", { level: 2, content: "Les étapes de la saison" }],
      [
        "core/paragraph",
        {
          content:
            "Une étape par mois environ, chaque fois dans un club différent. Touchez une étape pour l'adresse, l'horaire et l'inscription.",
        },
      ],
    ],
    function (proprietes) {
      return choixCompetition(
        proprietes,
        "Étapes de la compétition",
        "Les étapes sont les événements de l'agenda rattachés à cette compétition, numérotés par date dans chaque saison.",
      );
    },
    attributCompetition,
  );

  blocs.registerBlockType("cdje38/classement-competition", {
    edit: function (proprietes) {
      return el(
        "section",
        editeur.useBlockProps({ className: "agenda classement-competition" }),
        el(
          editeur.InspectorControls,
          null,
          choixCompetition(
            proprietes,
            "Classement de la compétition",
            "Le classement se calcule seul à partir des résultats publiés sur le site de la Fédération : il suffit d'indiquer le lien des résultats dans chaque étape de l'agenda.",
          ),
        ),
        sectionAvecApercu(
          "cdje38/classement-competition",
          [
            ["core/heading", { level: 2, content: "Le classement général" }],
            [
              "core/paragraph",
              {
                content:
                  "Mis à jour seul après chaque étape, dès que la Fédération publie les résultats. Filtrez par catégorie pour voir où vous en êtes.",
              },
            ],
          ],
          {
            competition: proprietes.attributes.competition,
          },
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  blocSection(
    "cdje38/palmares",
    "palmares",
    [
      ["core/heading", { level: 2, content: "Le palmarès" }],
      [
        "core/paragraph",
        {
          content:
            "Les vainqueurs de chaque édition, de la plus récente à la plus ancienne.",
        },
      ],
    ],
    function (proprietes) {
      return choixCompetition(
        proprietes,
        "Palmarès de la compétition",
        "Le palmarès se complète seul après chaque édition, à partir des résultats publiés par la Fédération. Son type, podium ou catégories, se règle sur la compétition.",
      );
    },
    attributCompetition,
  );

  blocs.registerBlockType("cdje38/feuille-notation", {
    edit: function (proprietes) {
      var attributs = proprietes.attributes;
      var champ = function (nom, libelle, multiligne, aide) {
        var controle = multiligne
          ? composants.TextareaControl
          : composants.TextControl;
        return el(controle, {
          label: libelle,
          help: aide,
          value: attributs[nom],
          rows: multiligne ? 12 : undefined,
          onChange: function (valeur) {
            var modification = {};
            modification[nom] = valeur;
            proprietes.setAttributes(modification);
          },
          __nextHasNoMarginBottom: true,
        });
      };
      return el(
        "div",
        editeur.useBlockProps(),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Feuille de notation" },
            champ("blancs", "Joueur avec les blancs"),
            champ("noirs", "Joueur avec les noirs"),
            champ("ronde", "Ronde"),
            champ("resultat", "Résultat", false, "1-0, 0-1 ou ½-½"),
            champ(
              "coups",
              "Coups",
              true,
              "Une ligne par coup : le coup des blancs puis celui des noirs, séparés par une espace. Exemple : e4 e5",
            ),
          ),
        ),
        attributs.coups
          ? el(rendu, {
              block: "cdje38/feuille-notation",
              attributes: attributs,
            })
          : el(
              "p",
              null,
              "Saisissez les coups dans le panneau de droite pour afficher la feuille.",
            ),
      );
    },
    save: function () {
      return null;
    },
  });

  blocs.registerBlockType("cdje38/lettres-pieces", {
    edit: function () {
      return el(
        "div",
        editeur.useBlockProps(),
        el(rendu, { block: "cdje38/lettres-pieces" }),
      );
    },
    save: function () {
      return null;
    },
  });

  var piecesCadre = [
    { label: "Aucune", value: "" },
    { label: "Pion", value: "pion" },
    { label: "Cavalier", value: "cavalier" },
    { label: "Fou", value: "fou" },
    { label: "Tour", value: "tour" },
    { label: "Dame", value: "dame" },
    { label: "Roi", value: "roi" },
  ];

  blocs.registerBlockType("cdje38/cadre-info", {
    edit: function (proprietes) {
      var attributs = proprietes.attributes;
      var changer = function (nom) {
        return function (valeur) {
          var modification = {};
          modification[nom] = valeur;
          proprietes.setAttributes(modification);
        };
      };
      return el(
        "aside",
        editeur.useBlockProps({ className: "cadre-info" }),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Pièce" },
            el(composants.SelectControl, {
              label: "Pièce posée sur l'échiquier",
              value: attributs.piece,
              options: piecesCadre,
              onChange: changer("piece"),
              __nextHasNoMarginBottom: true,
            }),
          ),
        ),
        el(
          "div",
          { className: "cadre-info__corps" },
          el(editeur.RichText, {
            tagName: "h2",
            className: "cadre-info__titre",
            value: attributs.titre,
            allowedFormats: [],
            placeholder: "Titre de l'encadré",
            onChange: changer("titre"),
          }),
          el(editeur.RichText, {
            tagName: "p",
            className: "cadre-info__texte",
            value: attributs.texte,
            allowedFormats: ["core/bold", "core/italic", "core/link"],
            placeholder: "Texte de l'encadré",
            onChange: changer("texte"),
          }),
        ),
        el(
          "span",
          { className: "cadre-info__plateau", "aria-hidden": "true" },
          attributs.piece
            ? el("span", {
                className:
                  "cadre-info__piece piece piece--" + attributs.piece,
              })
            : null,
        ),
      );
    },
    save: function () {
      return null;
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

  var modeleHeroComite = [
    [
      "core/heading",
      { level: 1, content: "Le comité des échecs à Grenoble et en Isère" },
    ],
    [
      "core/paragraph",
      {
        content:
          "Depuis 1984, le comité départemental du jeu d’échecs rassemble les clubs de Grenoble et de toute l’Isère. Ses bénévoles organisent les championnats, soutiennent les clubs d’échecs de Grenoble à Vienne et font entrer le jeu dans les écoles.",
      },
    ],
    [
      "core/buttons",
      {},
      [
        [
          "core/button",
          {
            text: "Contacter le comité",
            url: "/comite/contact/",
            className: "is-style-dore",
          },
        ],
        [
          "core/button",
          {
            text: "Les documents officiels",
            url: "/comite/documents/",
            className: "is-style-outline",
          },
        ],
      ],
    ],
  ];

  blocs.registerBlockType("cdje38/hero-comite", {
    edit: function (proprietes) {
      var identifiantFond = proprietes.attributes.fond;
      var media = donneesWp.useSelect(
        function (selection) {
          return identifiantFond ? selection("core").getMedia(identifiantFond) : null;
        },
        [identifiantFond],
      );
      var tailles = (media && media.media_details && media.media_details.sizes) || {};
      var adresse = media
        ? (tailles["1536x1536"] || tailles.large || tailles.full || {}).source_url || media.source_url
        : "";
      var choixPhoto = el(
        editeur.MediaUploadCheck,
        null,
        el(editeur.MediaUpload, {
          allowedTypes: ["image"],
          value: identifiantFond,
          onSelect: function (choix) {
            proprietes.setAttributes({ fond: choix.id });
          },
          render: function (outils) {
            return el(
              composants.Button,
              { variant: "secondary", onClick: outils.open },
              adresse ? "Changer la photo de fond" : "Choisir la photo de fond",
            );
          },
        }),
      );

      return el(
        "section",
        editeur.useBlockProps({ className: "hero-comite" }),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Photo de fond" },
            el(
              "p",
              null,
              "Choisissez une photo large et peu chargée : elle passe sous un voile bleu royal pour que le texte reste lisible.",
            ),
            choixPhoto,
          ),
        ),
        adresse
          ? el(
              "div",
              { className: "hero-comite__fond" },
              el("img", { src: adresse, alt: "" }),
            )
          : null,
        el(
          "div",
          editeur.useInnerBlocksProps(
            { className: "hero-comite__texte" },
            { template: modeleHeroComite },
          ),
        ),
      );
    },
    save: function () {
      return el(editeur.InnerBlocks.Content);
    },
  });

  blocs.registerBlockType("cdje38/bibliotheque", {
    edit: function (proprietes) {
      var dossiers = donneesWp.useSelect(function (selection) {
        return selection("core").getEntityRecords("taxonomy", "cdje_dossier", {
          per_page: -1,
          hide_empty: false,
        });
      }, []);
      var options = [{ label: "Choisir un dossier", value: 0 }].concat(
        (dossiers || [])
          .filter(function (dossier) {
            return !dossier.parent;
          })
          .map(function (dossier) {
            return { label: dossier.name, value: dossier.id };
          }),
      );

      return el(
        "div",
        editeur.useBlockProps(),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Dossier affiché" },
            el(
              "p",
              null,
              "Les fichiers du dossier choisi s'affichent, classés par sous-dossier. Ajoutez un fichier ou un sous-dossier dans Médias > Dossiers : la page se met à jour seule. La légende du fichier sert de description, la description du sous-dossier de texte d'introduction.",
            ),
            el(composants.SelectControl, {
              label: "Dossier de la médiathèque",
              value: proprietes.attributes.dossier,
              options: options,
              onChange: function (valeur) {
                proprietes.setAttributes({ dossier: Number(valeur) });
              },
              __nextHasNoMarginBottom: true,
            }),
          ),
        ),
        el(rendu, {
          block: "cdje38/bibliotheque",
          attributes: proprietes.attributes,
          className: "apercu-editeur",
        }),
      );
    },
    save: function () {
      return null;
    },
  });

  var modeleActualitesBureau = [
    [
      "core/heading",
      { level: 2, content: "Nos rendez-vous d’échecs en Isère" },
    ],
    [
      "core/paragraph",
      {
        content:
          "Le comité d’échecs de l’Isère annonce ici ses championnats et ses stages, puis en publie les résultats, à Grenoble et dans tout le département.",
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

  blocs.registerBlockType("cdje38/actualites-bureau", {
    edit: function () {
      return el(
        "section",
        editeur.useBlockProps({ className: "actus-bureau" }),
        el(
          editeur.InspectorControls,
          null,
          el(
            composants.PanelBody,
            { title: "Actualités affichées" },
            el(
              "p",
              null,
              "Les trois dernières actualités et annonces publiées par un administrateur s'affichent seules, la plus récente en premier.",
            ),
          ),
        ),
        el(
          "div",
          editeur.useInnerBlocksProps(
            { className: "actus-bureau__entete" },
            { template: modeleActualitesBureau },
          ),
        ),
        el(rendu, {
          block: "cdje38/actualites-bureau",
          urlQueryArgs: { cdje38_liste_seule: 1 },
          className: "apercu-editeur",
        }),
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
  window.wp.data,
);
