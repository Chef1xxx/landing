<?php
register_nav_menus(array(
    'top' => 'HeaderMenu'
));


register_post_type(
    'testimonials',
    array(
        'labels' => array(
            'name' => 'Отзывы',
            'singular_name' => 'Отзыв',
            'add_new' => 'Добавить новый отзыв',
            'all_items' => 'Все отзывы',
            'edit_item' => 'Редактировать отзыв',
            'new_item' => 'Новый отзыв',
            'view_item' => 'Просмотр отзыва',
            'search_items' => 'Поиск отзывов',
            'not_found' => 'Отзывы не найдены',
            'not_found_in_trash' => 'В корзине отзывов не найдено'
        ),
        'public' => true,
        'has_archive' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title', 'editor'),
        'rewrite' => array('slug' => 'отзывы')
    )
);

function display_testimonials_shortcode($atts)
{
    ob_start();

    $args = array(
        'post_type' => 'testimonials',
        'posts_per_page' => -1
    );

    $testimonials = new WP_Query($args);
    ?>
    <div class="owl-carousel testimonials-carousel">
        <?php
        if ($testimonials->have_posts()):
            while ($testimonials->have_posts()):
                $testimonials->the_post();
                ?>
                <div class="testimonial-item">
                    <h2 class="testimonial-title"><?php the_title(); ?></h3>
                    <div class="testimonial-content">
                        <?php the_content(); ?>
                    </div>
                    <div class="testimonial-author">
                        <?php echo get_post_meta(get_the_ID(), 'testimonial_name', true); ?>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <p>Отзывов пока нет</p>
        <?php endif;
        wp_reset_postdata();
        ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('testimonials', 'display_testimonials_shortcode');


