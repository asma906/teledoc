 (function ($) {
    // Function to check if an element is visible in the viewport
    function visible($element) {
        if ($element.length === 0) return false; // Prevent error if element is not found

        var $window = $(window),
            viewTop = $window.scrollTop(),
            viewBottom = viewTop + $window.height(),
            _top = $element.offset().top,
            _bottom = _top + $element.height();

        return (_bottom <= viewBottom) && (_top >= viewTop) && $element.is(':visible');
    }

    // Scroll event listener
    $(window).scroll(function () {
        $('.count-digit').each(function () {
            var $this = $(this);
            if (visible($this)) {
                if ($this.hasClass('counter-loaded')) return; // Prevent duplicate animation
                $this.addClass('counter-loaded');

                // Animate counter from 0 to the final number
                $({ Counter: 0 }).animate({ Counter: parseInt($this.text(), 10) }, {
                    duration: 3000,
                    easing: 'swing',
                    step: function () {
                        $this.text(Math.ceil(this.Counter));
                    }
                });
            }
        });
    });

})(jQuery);

