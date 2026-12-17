/**
 * TABIK PUN - UI Interaction & Navigation Script
 */
(function ($) {
  'use strict';

  $(function () {
    // Theme (Light / Dark Mode)
    function applyTheme(theme) {
      document.documentElement.setAttribute('data-theme', theme);
      localStorage.setItem('tp_theme', theme);
      var $icon = $('#tpThemeToggle i');
      if (theme === 'dark') {
        $icon.removeClass('bi-moon-stars').addClass('bi-sun');
      } else {
        $icon.removeClass('bi-sun').addClass('bi-moon-stars');
      }
    }

    var savedTheme = localStorage.getItem('tp_theme') || 'light';
    applyTheme(savedTheme);

    $('#tpThemeToggle').on('click', function () {
      var current = document.documentElement.getAttribute('data-theme') || 'light';
      applyTheme(current === 'dark' ? 'light' : 'dark');
    });

    // Sidebar toggle (Desktop collapse / Mobile off-canvas)
    $('#tpSidebarToggle').on('click', function () {
      if (window.innerWidth < 992) {
        $('body').toggleClass('tp-mobile-open');
      } else {
        $('body').toggleClass('tp-sidebar-collapsed');
        localStorage.setItem(
          'tp_sidebar_collapsed',
          $('body').hasClass('tp-sidebar-collapsed') ? '1' : '0'
        );
      }
    });

    // Restore desktop sidebar state
    if (window.innerWidth >= 992 && localStorage.getItem('tp_sidebar_collapsed') === '1') {
      $('body').addClass('tp-sidebar-collapsed');
    }

    // Close mobile sidebar on backdrop click
    $('#tpBackdrop').on('click', function () {
      $('body').removeClass('tp-mobile-open');
    });

    // Password visibility toggle
    $(document).on('click', '.tp-toggle-password', function () {
      var targetId = $(this).data('target');
      var $input = $(targetId);
      var $icon = $(this).find('i');

      if ($input.attr('type') === 'password') {
        $input.attr('type', 'text');
        $icon.removeClass('bi-eye').addClass('bi-eye-slash');
      } else {
        $input.attr('type', 'password');
        $icon.removeClass('bi-eye-slash').addClass('bi-eye');
      }
    });
  });
})(jQuery);
