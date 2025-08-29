<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body>
    <div class="primary-bg">
    <header>
        <div class="container">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'top',
                'menu_class' => 'navbar-nav',
                'container' => false,
                'fallback_cb' => false,
                'depth' => 2,
                'link_before' => '<span>',
                'link_after' => '</span>'
            ));
            ?>
            <div class="logo">
                Landing
            </div>
            <a href="#" class="btn btn-primary buy-now">
            Buy Now
            </a>
        </div>
    </header>


</html>