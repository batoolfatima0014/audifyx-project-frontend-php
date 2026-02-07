

let searchData = [
    // Albums
    { name: "Misfit", img: "img/bg-img/a1.jpg", link: "pages/a1.php" },
    { name: "Dil Kay Parday", img: "img/bg-img/a2.jpg", link: "pages/a2.php" },
    { name: "Superstar", img: "img/bg-img/a3.jpg", link: "pages/a3.php" },
    { name: "Afro Freak", img: "img/bg-img/a4.jpg", link: "pages/a4.php" },
    { name: "Lost Found", img: "img/bg-img/a5.jpg", link: "pages/a5.php" },
    { name: "Daaman", img: "img/bg-img/a6.jpg", link: "pages/a6.php" },
    { name: "Rebirth", img: "img/bg-img/a7.jpg", link: "pages/a7.php" },

    // Categories
    { name: "Sufi", img: "img/bg-img/b5.jpg", link: "pages/b5.php" },
    { name: "Hip-Hop", img: "img/bg-img/b6.jpg", link: "pages/b6.php" },
    { name: "Acoustic", img: "img/bg-img/b1.jpg", link: "pages/b1.php" },
    { name: "Lo-Fi", img: "img/bg-img/b2.jpg", link: "pages/b2.php" },
    { name: "Pop", img: "img/bg-img/b3.jpg", link: "pages/b3.php" },
    { name: "Edm", img: "img/bg-img/b4.jpg", link: "pages/b4.php" },

    // Artists
    { name: "Talwinder", img: "img/bg-img/pa1.jpg", link: "#" },
    { name: "Hassan Raheem", img: "img/bg-img/pa2.jpg", link: "#" },
    { name: "Bilal Saeed", img: "img/bg-img/pa3.jpg", link: "#" },
    { name: "Kaifi Khalil", img: "img/bg-img/pa4.jpg", link: "#" },
    { name: "Faheem Abdullah", img: "img/bg-img/pa5.jpg", link: "#" },
    { name: "Talha Anjum", img: "img/bg-img/pa6.jpg", link: "#" }
];

function searchNow() {
    let input = document.getElementById("liveSearch").value.toLowerCase();
    let resultsBox = document.getElementById("searchResults");

    if (input.length === 0) {
        resultsBox.style.display = "none";
        resultsBox.innerHTML = "";
        return;
    }

    let filtered = searchData.filter(item =>
        item.name.toLowerCase().includes(input)
    );

    resultsBox.innerHTML = "";
    resultsBox.style.display = filtered.length ? "block" : "none";

    filtered.forEach(item => {
        resultsBox.innerHTML += `
            <div class="search-item" onclick="window.location='${item.link}'">
                <img src="${item.img}">
                <p>${item.name}</p>
            </div>
        `;
    });
}





(function ($) {
    'use strict';

    var browserWindow = $(window);

    // :: 1.0 Preloader Active Code
    browserWindow.on('load', function () {
        $('.preloader').fadeOut('slow', function () {
            $(this).remove();
        });
    });

    // :: 2.0 Nav Active Code
    if ($.fn.classyNav) {
        $('#oneMusicNav').classyNav();
    }

    // :: 3.0 Sliders Active Code
    if ($.fn.owlCarousel) {
        var welcomeSlide = $('.hero-slides');
        var testimonials = $('.testimonials-slide');
        var albumSlides = $('.albums-slideshow');

        welcomeSlide.owlCarousel({
            items: 1,
            margin: 0,
            loop: true,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 7000,
            smartSpeed: 1000,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut'
        });

        welcomeSlide.on('translate.owl.carousel', function () {
            var slideLayer = $("[data-animation]");
            slideLayer.each(function () {
                var anim_name = $(this).data('animation');
                $(this).removeClass('animated ' + anim_name).css('opacity', '0');
            });
        });

        welcomeSlide.on('translated.owl.carousel', function () {
            var slideLayer = welcomeSlide.find('.owl-item.active').find("[data-animation]");
            slideLayer.each(function () {
                var anim_name = $(this).data('animation');
                $(this).addClass('animated ' + anim_name).css('opacity', '1');
            });
        });

        $("[data-delay]").each(function () {
            var anim_del = $(this).data('delay');
            $(this).css('animation-delay', anim_del);
        });

        $("[data-duration]").each(function () {
            var anim_dur = $(this).data('duration');
            $(this).css('animation-duration', anim_dur);
        });

        testimonials.owlCarousel({
            items: 1,
            margin: 0,
            loop: true,
            dots: false,
            autoplay: true
        });

        albumSlides.owlCarousel({
            items: 5,
            margin: 30,
            loop: true,
            nav: true,
            navText: ['<i class="fa fa-angle-double-left"></i>', '<i class="fa fa-angle-double-right"></i>'],
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            smartSpeed: 750,
            responsive: {
                0: {
                    items: 1
                },
                480: {
                    items: 2
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                },
                1200: {
                    items: 5
                }
            }
        });
    }

    // :: 4.0 Masonary Gallery Active Code
    if ($.fn.imagesLoaded) {
        $('.oneMusic-albums').imagesLoaded(function () {
            // filter items on button click
            $('.catagory-menu').on('click', 'a', function () {
                var filterValue = $(this).attr('data-filter');
                $grid.isotope({
                    filter: filterValue
                });
            });
            // init Isotope
            var $grid = $('.oneMusic-albums').isotope({
                itemSelector: '.single-album-item',
                percentPosition: true,
                masonry: {
                    columnWidth: '.single-album-item'
                }
            });
        });
    }

    // :: 5.0 Video Active Code
    if ($.fn.magnificPopup) {
        $('.video--play--btn').magnificPopup({
            disableOn: 0,
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: true,
            fixedContentPos: false
        });
    }

    // :: 6.0 ScrollUp Active Code
    if ($.fn.scrollUp) {
        browserWindow.scrollUp({
            scrollSpeed: 1500,
            scrollText: '<i class="fa fa-angle-up"></i>'
        });
    }

    // :: 7.0 CounterUp Active Code
    if ($.fn.counterUp) {
        $('.counter').counterUp({
            delay: 10,
            time: 2000
        });
    }

    // :: 8.0 Sticky Active Code
    if ($.fn.sticky) {
        $(".oneMusic-main-menu").sticky({
            topSpacing: 0
        });
    }

    // :: 9.0 Progress Bar Active Code
    if ($.fn.circleProgress) {
        $('#circle').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle2').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle3').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
        $('#circle4').circleProgress({
            size: 160,
            emptyFill: "rgba(0, 0, 0, .0)",
            fill: '#000000',
            thickness: '3',
            reverse: true
        });
    }

    // :: 10.0 audioPlayer Active Code
    if ($.fn.audioPlayer) {
        $('audio').audioPlayer();
    }

    // :: 11.0 Tooltip Active Code
    if ($.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip()
    }

    // :: 12.0 prevent default a click
    $('a[href="#"]').on('click', function ($) {
        $.preventDefault();
    });

    // :: 13.0 wow Active Code
    if (browserWindow.width() > 767) {
        new WOW().init();
    }
    
    // :: 14.0 Gallery Menu Active Code
    $('.catagory-menu a').on('click', function () {
        $('.catagory-menu a').removeClass('active');
        $(this).addClass('active');
    })

})(jQuery);