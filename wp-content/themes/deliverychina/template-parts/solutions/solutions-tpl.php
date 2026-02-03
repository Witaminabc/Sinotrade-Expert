<?php

get_header(); ?>
<?php
while ( have_posts() ) : the_post(); ?>
    <main>
        <div class="m__about_us">
            <div class="container--mini">
                <div class="m_about_us__wrap">
                    <?php get_template_part('template-parts/redisain/buttons') ?>
                    <span class="top_main__title"><?php echo get_field('about_page_title') ?></span>
                    <img src="<?php echo get_field('about_page_img') ?>" alt="img">
                    <div class="m_about_us__info">
                        <?php echo get_field('about_page_text') ?></div>
                    <?php get_template_part('template-parts/redisain/buttons') ?>
                </div>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php

get_footer(); ?>