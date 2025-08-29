<?php get_header(); ?>
<div class="container">
    <div class="row">
        <div class="col-12 col-md-6">
            <h1 class="promo-h1">
                Introduce Your Product Quickly & Effectively
            </h1>
            <p class="promo-p">
                Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean
                massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus
                mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis
                enim.
            </p>
            <div class="buttons">
                <a href="#" class="btn btn-primary">Purchase UI Kit</a>
                <a href="#" class="btn btn-primary bg-none">Learn More</a>
            </div>
        </div>
    </div>
</div>
</div>

<div class="container">
    <div class="second-bg">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2>Light, Fast & Powerful</h2>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean
                    massa.
                    Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus
                    mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis
                    enim.</p>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <img src="<?php echo mix('images/Icon_TGH.svg') ?>">
                        <h3>Title Goes Here</h2>
                            <p class="text-card">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean
                                commodo ligula eget dolor.
                            </p>
                    </div>
                    <div class="col-12 col-md-6">
                        <img src="<?php echo mix('images\Icon_TGH.svg') ?>">
                        <h3>Title Goes Here</h2>
                            <p class="text-card">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean
                                commodo ligula eget dolor.
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <img src="<?php echo mix('images/bg2.svg') ?>" class="img2">
            </div>
        </div>
    </div>
    <div class="bg3">
        <div class="row">
            <div class="col-12 col-md-6">
                <img src="<?php echo mix('images/bg3.svg') ?>" class="img3">
            </div>
            <div class="col-12 col-md-6">
                <h2>Light, Fast & Powerful</h2>
                <p>
                    Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean
                    massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus
                    mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis
                    enim.
                </p>
            </div>
        </div>
    </div>
</div>
<div class="testimonials">
    <div class="container">
        <?php echo do_shortcode('[testimonials]') ?>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-12 col-md-6">
            <img src="<?php echo mix('images/bg4.svg') ?>" class="img4">
        </div>
        <div class="col-12 col-md-6">
            <h2>Light, Fast & Powerful</h2>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus
                mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis
                enim.</p>
            <a href="#" class="btn btn-primary Purchase-Now">Purchase Now</a>
        </div>
    </div>
</div>

<div class="price-card">
    <h2>A Price To Suit Everyone</h2>
    <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum
        sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus </p>
    <h2 class="price">$40</h2>
    <div>UI Design Kit</div>
    <div class="simple-text">See, One price. Simple.</div>
    <div class="d-flex justify-content-center">
        <a href="#" class="btn btn-primary Purchase-Now">Purchase Now</a>
    </div>
</div>


<?php get_footer(); ?>