/**
 * @file
 * Toggles visibility of Views exposed filters.
 */

(function ($, Drupal, once) {
  /**
   * Expands and collapses the filters panel via #expand-filters.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Toggles button active / aria-pressed and .filters.visible within the
   *   nearest form.
   */
  Drupal.behaviors.filterBehavior = {
    attach: function (context, settings) {
      $(once('filterBehavior', '#expand-filters', context)).each(function () {
        $(this).on('click', function () {
          var $button = $(this);
          var pressed = $button.attr('aria-pressed') === 'true';
          $button.toggleClass('active');
          $button.attr('aria-pressed', pressed ? 'false' : 'true');
          $button.closest('form').find('.filters').toggleClass('visible');
        });
      });
    },
  };
})(jQuery, Drupal, once);
