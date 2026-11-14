/**
 * NikhilWorks Admin Executive Suite - Custom UI & Navigation Logic
 */
(function($) {
    "use strict";

    $(document).ready(function() {
        // Initialize MetisMenu for hierarchical sidebar navigation
        if ($.fn.metisMenu && $("#sidebar_menu").length) {
            $("#sidebar_menu").metisMenu();
        }

        // Back to top smooth scrolling
        $(window).on('scroll', function() {
            var scroll = $(window).scrollTop();
            if (scroll < 300) {
                $('#back-top').fadeOut(300);
            } else {
                $('#back-top').fadeIn(300);
            }
        });

        $('#back-top a').on("click", function(e) {
            e.preventDefault();
            $('body, html').animate({ scrollTop: 0 }, 600);
            return false;
        });

        // Global Check-All Checkboxes
        $("#checkAll").on('click', function() {
            $('input:checkbox.item-checkbox').not(this).prop('checked', this.checked);
        });

        // Custom File Inputs
        $('.input-file').each(function() {
            var $input = $(this),
                $label = $input.next('.js-labelFile'),
                labelVal = $label.html();
            $input.on('change', function(element) {
                var fileName = '';
                if (element.target.value) fileName = element.target.value.split('\\').pop();
                fileName ? $label.addClass('has-file').find('.js-fileName').html(fileName) : $label.removeClass('has-file').html(labelVal);
            });
        });
    });

})(jQuery);
