/**
 * @file
 * Adds dropdown functionality to main menu items.
 */

(function ($, Drupal, once) {
  /**
   * Closes every open dropdown item and its direct sub-menu.
   */
  function closeAllDropdowns() {
    $('.menu li.dropdown-active').each(function () {
      $(this).removeClass('dropdown-active');
      $(this).children('.sub-menu').removeClass('visible');
    });
  }

  /**
   * Toggles sub-menus on desktop and mobile menu items.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Toggles dropdown-active / visible on .menu li that have a sub-menu and
   *   closes them on document click outside the open menu.
   * @prop {Drupal~behaviorDetach} detach
   *   Removes the document click handler only when the full document unloads.
   */
  Drupal.behaviors.dropdownBehavior = {
    attach: function (context, settings) {
      $(once('dropdownToggle', '.menu li', context)).each(function () {
        var $item = $(this);
        if (!$item.children('.sub-menu').length) {
          return;
        }

        $item.on('click.dropdownToggle', function (e) {
          // Ignore bubbled clicks from a nested menu item.
          if ($(e.target).closest('.menu li').get(0) !== this) {
            return;
          }

          var $target = $(this);
          var $subMenu = $target.children('.sub-menu');
          var isOpen = $target.hasClass('dropdown-active');

          // Close siblings / other branches; keep ancestors open.
          $('.menu li.dropdown-active').each(function () {
            var $open = $(this);
            if (
              !$open.is($target) &&
              !$open.has($target).length &&
              !$target.has($open).length
            ) {
              $open.removeClass('dropdown-active');
              $open.children('.sub-menu').removeClass('visible');
            }
          });

          // Prevent navigation when opening a parent link with children.
          if (!isOpen && $(e.target).closest('a').length) {
            e.preventDefault();
          }

          $target.toggleClass('dropdown-active', !isOpen);
          $subMenu.toggleClass('visible', !isOpen);
        });
      });

      // Bind the document close handler once for the page lifetime. Do not key
      // once() off html+context — AJAX fragments never contain <html>, so the
      // handler would never rebind after a mistaken detach.
      if (once('dropdownDocumentClose', 'body').length) {
        $(document).on('click.dropdownBehavior', function (e) {
          if ($(e.target).closest('.menu li.dropdown-active').length) {
            return;
          }
          closeAllDropdowns();
        });
      }
    },
    detach: function (context, settings, trigger) {
      // Only tear down when the full document is unloaded, not AJAX fragments.
      if (trigger === 'unload' && context === document) {
        $(document).off('click.dropdownBehavior');
        once.remove('dropdownDocumentClose', 'body');
        closeAllDropdowns();
      }
    },
  };
})(jQuery, Drupal, once);
