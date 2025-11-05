/**
 * EtchWP Plugin JavaScript
 * Pizza Restaurant Homepage Interactions
 */

(function($) {
    'use strict';

    // Initialize when document is ready
    $(document).ready(function() {

        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));

            if(target.length) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
            }
        });

        // Fade in animations on scroll
        function revealOnScroll() {
            var reveals = $('.etchwp-menu-item, .etchwp-feature, .etchwp-contact-item');

            reveals.each(function() {
                var windowHeight = $(window).height();
                var elementTop = $(this).offset().top;
                var elementVisible = 150;

                if ($(window).scrollTop() > elementTop - windowHeight + elementVisible) {
                    $(this).addClass('etchwp-reveal');
                }
            });
        }

        // Add reveal animation styles dynamically
        $('<style>')
            .text(
                '.etchwp-menu-item, .etchwp-feature, .etchwp-contact-item { ' +
                'opacity: 0; ' +
                'transform: translateY(30px); ' +
                'transition: all 0.6s ease; ' +
                '} ' +
                '.etchwp-reveal { ' +
                'opacity: 1 !important; ' +
                'transform: translateY(0) !important; ' +
                '}'
            )
            .appendTo('head');

        // Trigger reveal on scroll
        $(window).on('scroll', revealOnScroll);
        revealOnScroll(); // Initial check

        // Hero button hover effect enhancement
        $('.etchwp-hero-button').hover(
            function() {
                $(this).css('transform', 'translateY(-2px) scale(1.05)');
            },
            function() {
                $(this).css('transform', 'translateY(0) scale(1)');
            }
        );

        // Menu item click animation
        $('.etchwp-menu-item').on('click', function() {
            $(this).addClass('etchwp-pulse');
            setTimeout(function(item) {
                item.removeClass('etchwp-pulse');
            }, 600, $(this));
        });

        // Add pulse animation style
        $('<style>')
            .text(
                '@keyframes etchwp-pulse { ' +
                '0% { transform: scale(1); } ' +
                '50% { transform: scale(1.05); } ' +
                '100% { transform: scale(1); } ' +
                '} ' +
                '.etchwp-pulse { ' +
                'animation: etchwp-pulse 0.6s ease; ' +
                '}'
            )
            .appendTo('head');

        // Contact form smooth reveal
        $('.etchwp-contact-section').on('mouseenter', function() {
            $(this).find('.etchwp-contact-item').each(function(index) {
                var item = $(this);
                setTimeout(function() {
                    item.css('transform', 'scale(1.02)');
                    setTimeout(function() {
                        item.css('transform', 'scale(1)');
                    }, 200);
                }, index * 100);
            });
        });

        // Console log for debugging
        console.log('EtchWP Pizza Restaurant Homepage Loaded Successfully!');
    });

})(jQuery);
