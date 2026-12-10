/**
 * @file
 * Switches date min/max inputs to datetime-local.
 */

(function ($, Drupal, once) {
  /**
   * Normalizes a server-rendered date/time string for datetime-local inputs.
   *
   * @param {string} value
   *   Raw input value (e.g. "2024-05-01 10:00:00" or "2024-05-01").
   *
   * @return {string}
   *   A YYYY-MM-DDTHH:mm value, or '' when the value cannot be normalized.
   */
  function normalizeDatetimeLocalValue(value) {
    if (!value) {
      return '';
    }

    var trimmed = String(value).trim();
    var match = trimmed.match(
      /^(\d{4}-\d{2}-\d{2})(?:[ T](\d{2}):(\d{2})(?::\d{2})?)?$/,
    );
    if (!match) {
      return '';
    }

    var date = match[1];
    var hours = match[2] || '00';
    var minutes = match[3] || '00';
    return date + 'T' + hours + ':' + minutes;
  }

  /**
   * Overrides datetime input type on change-request date filters.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Sets type="datetime-local" on field_date_and_time_value min/max inputs,
   *   normalizing existing values so the browser does not clear them.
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
        // Browsers clear invalid values from .value when type=date; fall back
        // to the HTML attribute which still holds the server-rendered string.
        var raw = this.value || this.getAttribute('value') || '';
        var normalized = normalizeDatetimeLocalValue(raw);
        $(this).attr('type', 'datetime-local');
        this.value = normalized;
      });
    },
  };
})(jQuery, Drupal, once);
