/**
 * @file
 * Toggles visibility of Views exposed filters.
 */

(function ($, Drupal, once) {
  var STORAGE_KEY = 'its.filtersExpanded';

  /**
   * Whether any filter control in the form currently has a value.
   *
   * @param {jQuery} $form
   *   The exposed filters form.
   *
   * @return {boolean}
   *   TRUE when at least one non-empty filter value is present.
   */
  function formHasFilterValues($form) {
    var hasValue = false;
    $form
      .find('input, select, textarea')
      .not('[type="hidden"], [type="submit"], [type="button"]')
      .each(function () {
        var value = $(this).val();
        if (Array.isArray(value) ? value.length && value.join('') !== '' : value) {
          hasValue = true;
          return false;
        }
      });
    return hasValue;
  }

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
   *   nearest form. Restores expanded state after Views AJAX rebuilds.
   */
  Drupal.behaviors.filterBehavior = {
    attach: function (context, settings) {
      $(once('filterBehavior', '.expand-filters', context)).each(function () {
        var $button = $(this);
        var $form = $button.closest('form');
        var stored = null;
        try {
          stored = sessionStorage.getItem(STORAGE_KEY);
        }
        catch (e) {
          // sessionStorage may be unavailable.
        }

        var shouldExpand = stored === '1' || formHasFilterValues($form);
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
