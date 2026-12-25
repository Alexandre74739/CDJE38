(function (media) {
  "use strict";

  if (
    !media ||
    !media.view ||
    !media.view.AttachmentsBrowser ||
    !window.cdje38Dossiers ||
    !window.cdje38Dossiers.length
  ) {
    return;
  }

  var FiltreDossiers = media.view.AttachmentFilters.extend({
    id: "cdje38-filtre-dossiers",
    className: "attachment-filters cdje38-filtre-dossiers",
    createFilters: function () {
      var filtres = {
        tous: {
          text: "Tous les dossiers",
          props: { cdje_dossier: "" },
          priority: 1,
        },
      };
      window.cdje38Dossiers.forEach(function (dossier, rang) {
        filtres[dossier.slug] = {
          text: dossier.nom,
          props: { cdje_dossier: dossier.slug },
          priority: rang + 2,
        };
      });
      this.filters = filtres;
    },
  });

  var NavigateurOrigine = media.view.AttachmentsBrowser;

  media.view.AttachmentsBrowser = NavigateurOrigine.extend({
    createToolbar: function () {
      NavigateurOrigine.prototype.createToolbar.apply(this, arguments);
      this.toolbar.set(
        "cdje38LibelleDossiers",
        new media.view.Label({
          value: "Filtrer par dossier",
          attributes: { for: "cdje38-filtre-dossiers" },
          priority: -75,
        }).render(),
      );
      this.toolbar.set(
        "cdje38FiltreDossiers",
        new FiltreDossiers({
          controller: this.controller,
          model: this.collection.props,
          priority: -75,
        }).render(),
      );
    },
  });
})(window.wp && window.wp.media);
