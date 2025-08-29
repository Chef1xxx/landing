import '../js/jquery';
import 'bootstrap';
import '../../../node_modules/owl.carousel/dist/owl.carousel';
import '../../../node_modules/magnific-popup/dist/jquery.magnific-popup';




jQuery(document).ready(function ($) {
    $('.testimonials-carousel').owlCarousel({
        pagination: true,
        navigation: true,
        autoPlay: true,
        stopOnHover: true,
        responsive: {
            769: {
                items: 3,
            },
            0: {
                items: 1,
            }
        }
    });
})