// Navigation toggle
jQuery(document).ready(function ($) {
      
      // Mobile menu toggle
      $('#primary-menu-toggle').on('click', function (e) {
            e.preventDefault();
            $('#mobile-menu').toggleClass('hidden');
      });
      
      // Mega menu hover effects (desktop)
      if ($(window).width() >= 1024) {
            $('.has-mega-menu').parent().hover(
                  function() {
                        $(this).find('.mega-menu-dropdown').stop(true, true).fadeIn(300);
                  },
                  function() {
                        $(this).find('.mega-menu-dropdown').stop(true, true).fadeOut(300);
                  }
            );
      }
      
      // Mobile submenu toggle
      $('.menu-item-has-children > a').on('click', function(e) {
            if ($(window).width() < 1024) {
                  e.preventDefault();
                  $(this).next('.mega-menu-dropdown, .sub-menu').slideToggle(300);
                  $(this).parent().toggleClass('active');
            }
      });
      
      // Close mobile menu when clicking outside
      $(document).on('click', function(e) {
            if (!$(e.target).closest('header').length) {
                  $('#mobile-menu').addClass('hidden');
            }
      });
      
      // Handle window resize
      $(window).on('resize', function() {
            if ($(window).width() >= 1024) {
                  $('#mobile-menu').addClass('hidden');
                  $('.mega-menu-dropdown, .sub-menu').removeAttr('style');
            }
      });
});
