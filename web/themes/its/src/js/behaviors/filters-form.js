/**
 * @file
 * Toggles visibility of Views exposed filters.
 */

(function ($, Drupal, once) {
  var STORAGE_KEY = 'its.filtersExpanded';

  /**
   * Applies expanded/collapsed visual state to a filters button and panel.
   *
   * @param {jQuery} $button
   *   The expand/collapse toggle.
   * @param {boolean} expanded
   *   Whether the panel should be shown.
   */
  function setExpanded($button, expanded) {
    var $filters = $button.closest('form').find('.filters');
    $button.toggleClass('active', expanded);
    $button.attr('aria-pressed', expanded ? 'true' : 'false');
    $filters.toggleClass('visible', expanded);
  }

  /**
   * Expands and collapses the filters panel via .expand-filters.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Toggles button active / aria-pressed and .filters.visible within the
   *   nearest form. On full page load the panel starts collapsed; after Views
   *   AJAX it restores the user's prior expanded state from sessionStorage.
   */
  Drupal.behaviors.filterBehavior = {
    attach: function (context, settings) {
      $(once('filterBehavior', '.expand-filters', context)).each(function () {
        var $button = $(this);
        var isAjaxAttach = context !== document;
        var shouldExpand = false;

        if (isAjaxAttach) {
          try {
            shouldExpand = sessionStorage.getItem(STORAGE_KEY) === '1';
          }
          catch (e) {
            // sessionStorage may be unavailable.
          }
        }

        setExpanded($button, shouldExpand);

        $button.on('click', function () {
          var expanded = $button.attr('aria-pressed') !== 'true';
          setExpanded($button, expanded);
          try {
            sessionStorage.setItem(STORAGE_KEY, expanded ? '1' : '0');
          }
          catch (e) {
            // Ignore quota / private-mode failures.
          }
        });
      });
    },
  };
})(jQuery, Drupal, once);
