    // AOS Animation

    jQuery(document).ready(function ($) {
        if ($('body .aos').length > 0) {
            AOS.init({
                duration: 1200,
                once: true,
            });
        }
    });
    jQuery(document).ready(function ($) {
        // Check if the page is not being edited in Elementor
        if (!$('body').hasClass('elementor-editor-active')) {
            // Initialize AOS only if it's not Elementor editor
            if ($('body .aos').length > 0) {
                AOS.init({
                    duration: 1200,
                    once: true,
                });
            }
        }
    }); 


    

    jQuery(document).ready(function ($) {
    $('body').append('<div class="sidebar-overlay"></div>');
	$(document).on('click', '#mobile_btn', function () {
		$('main-wrapper').toggleClass('slide-nav');
		$('.sidebar-overlay').toggleClass('opened');
		$('html').toggleClass('menu-opened');
		return false;
	});

}); 


jQuery(document).ready(function ($) {
    function initSidemenu() {
        if ($(window).width() <= 991) {
            // Add the click event for mobile view
            $('.main-nav a').off('click').on('click', function (e) {
                if ($(this).parent().hasClass('menu-item-has-children')) {
                    e.preventDefault();
                }
                if (!$(this).hasClass('submenu')) {
                    $('ul', $(this).parents('ul:first')).slideUp(350);
                    $('a', $(this).parents('ul:first')).removeClass('submenu');
                    $(this).next('ul').slideDown(350);
                    $(this).addClass('submenu');
                } else if ($(this).hasClass('submenu')) {
                    $(this).removeClass('submenu');
                    $(this).next('ul').slideUp(350);
                }
            });
        } else {
            // Remove the click events for larger screens
            $('.main-nav a').off('click');
            $('.main-nav ul').removeAttr('style');
            $('.main-nav a').removeClass('submenu');
        }
    }

    // Initial call
    initSidemenu();

    // Reinitialize on window resize
    $(window).on('resize', function () {
        initSidemenu();
    });
});


jQuery(document).ready(function ($) {
$(document).on('click', '#menu_close', function () {
    $('html').removeClass('menu-opened');
    $('.sidebar-overlay').removeClass('opened');
    $('main-wrapper').removeClass('slide-nav');
});
});
    jQuery(document).ready(function ($) {
        if ($('.inner-header').length > 0) {
             $(window).scroll(function () {
                var scroll = $(window).scrollTop();
                if (scroll > 35) {
                    $(".inner-header").addClass('fixed');
                }
    
                else {
                    $(".inner-header").removeClass('fixed');
                }
            })
      
        }
    
    });

    
    
    	// Cursor
        jQuery(document).ready(function ($) {
            function mim_tm_cursor() {
                var myCursor = jQuery('.mouse-cursor');
                if (myCursor.length) {
                    if ($("body")) {
                        const e = document.querySelector(".cursor-inner"),
                            t = document.querySelector(".cursor-outer");
                        let n, i = 0,
                            o = !1;
                        window.onmousemove = function (s) {
                            o || (t.style.transform = "translate(" + s.clientX + "px, " + s.clientY + "px)"), e.style.transform = "translate(" + s.clientX + "px, " + s.clientY + "px)", n = s.clientY, i = s.clientX
                        }, $("body").on("mouseenter", "a, .cursor-pointer", function () {
                            e.classList.add("cursor-hover"), t.classList.add("cursor-hover")
                        }), $("body").on("mouseleave", "a, .cursor-pointer", function () {
                            $(this).is("a") && $(this).closest(".cursor-pointer").length || (e.classList.remove("cursor-hover"), t.classList.remove("cursor-hover"))
                        }), e.style.visibility = "visible", t.style.visibility = "visible"
                    }
                }
            };
            mim_tm_cursor()
        });