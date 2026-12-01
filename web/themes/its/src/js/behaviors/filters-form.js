(function ($, Drupal) {
  Drupal.behaviors.filterBehavior = {
    attach: function (context, settings) {
      $(once('filterBehavior', '#expand-filters', context)).each(function () {
        $(this).on('click', function () {
          $(this).toggleClass('active');
          $(this).attr('aria-pressed', $(this).attr('aria-pressed') === 'true' ? 'false' : 'true');
          $('.filters').toggleClass('visible');
        })
      })
    }
  };
})(jQuery, Drupal);
