<footer>
    <div class="container">
        <div class="top-footer">
            <p>©2023 Yourcompany</p>
            <a href="#" class="btn btn-primary Purchase-Now btn-footer">Purchase Now</a>
        </div>
        <hr>
        <div class="bottom-footer">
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
            <div class="links">
                <a href="#"><img src="<?php echo mix('images/fb.svg')?>"></a>
                <a href="#"><img src="<?php echo mix('images/in.svg')?>"></a>
                <a href="#"><img src="<?php echo mix('images/tw.svg')?>"></a>
                <a href="#"><img src="<?php echo mix('images/yt.svg')?>"></a>
                <a href="#"><img src="<?php echo mix('images/inst.svg')?>"></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>