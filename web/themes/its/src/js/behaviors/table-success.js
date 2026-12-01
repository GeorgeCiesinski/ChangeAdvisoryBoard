(function ($, Drupal) {
  Drupal.behaviors.tableSuccessBehavior = {
    attach: function (context, settings) {
      $('.views-field-field-success:contains("Pending")', context).addClass('success-pending');
      $('.views-field-field-success:contains("Unsuccessful")', context).addClass('success-unsuccessful');
      $('.views-field-field-success:contains("Partially Successful")', context).addClass('success-partial');
      $('.views-field-field-success:contains("Fully Successful")', context).addClass('success-successful');
    }
  };
})(jQuery, Drupal);
