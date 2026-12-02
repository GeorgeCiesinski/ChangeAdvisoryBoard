/**
 * @file
 * Switches date min/max inputs to datetime-local.
 */

(function ($, Drupal, once) {
  /**
   * Overrides datetime input type on change-request date filters.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Sets type="datetime-local" on field_date_and_time_value min/max inputs.
   */
  Drupal.behaviors.datetimeLocalOverride = {
    attach: function (context, settings) {
      $(
        once(
          'datetimeLocalOverride',
          'input[name="field_date_and_time_value[min]"], input[name="field_date_and_time_value[max]"]',
          context,
        ),
      ).each(function () {
        $(this).attr('type', 'datetime-local');
      });
    },
  };
})(jQuery, Drupal, once);
