import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Custom High-End Interactions
$(document).ready(function() {
    // Scroll Reveal Logic
    const revealElements = $('.reveal');
    
    function checkReveal() {
        const windowHeight = $(window).height();
        const scrollTop = $(window).scrollTop();
        
        revealElements.each(function() {
            const pos = $(this).offset().top;
            if (pos < scrollTop + windowHeight - 100) {
                $(this).addClass('active');
            }
        });
    }
    
    $(window).on('scroll load', checkReveal);
    
    // Smooth transition for nav
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $('#navbar').addClass('py-2 bg-nitro-dark/95 shadow-2xl').removeClass('py-4 bg-nitro-dark/80');
        } else {
            $('#navbar').addClass('py-4 bg-nitro-dark/80').removeClass('py-2 bg-nitro-dark/95 shadow-2xl');
        }
    });

    // Cursor Follow Effect for Hero
    $('.hero-interactive').on('mousemove', function(e) {
        const mouseX = e.pageX - $(this).offset().left;
        const mouseY = e.pageY - $(this).offset().top;
        
        const centerX = $(this).width() / 2;
        const centerY = $(this).height() / 2;
        
        const moveX = (mouseX - centerX) / 25;
        const moveY = (mouseY - centerY) / 25;
        
        $('.hero-float-img').css({
            'transform': `translate(${moveX}px, ${moveY}px) scale(1.05)`,
            'transition': 'transform 0.1s ease-out'
        });
    });
});
