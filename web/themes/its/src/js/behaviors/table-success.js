/**
 * @file
 * Adds status CSS classes to Views success field cells.
 */

(function ($, Drupal, once) {
  /**
   * Maps field_success cell text to success-* CSS classes.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Adds the matching success-* class for each known status label.
   */
  Drupal.behaviors.tableSuccessBehavior = {
    attach: function (context, settings) {
      var classMap = {
        Pending: 'success-pending',
        Unsuccessful: 'success-unsuccessful',
        'Partially Successful': 'success-partial',
        'Fully Successful': 'success-successful',
      };

      $(once('tableSuccess', '.views-field-field-success', context)).each(function () {
        var label = $(this).text().trim();
        if (Object.prototype.hasOwnProperty.call(classMap, label)) {
          $(this).addClass(classMap[label]);
        }
      });
    },
  };
})(jQuery, Drupal, once);
