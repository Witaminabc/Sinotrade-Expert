<?php
/**

 * Template Name: Any Content

 */
get_header();
while ( have_posts() ) : the_post();

?>
    <main>
        <div class="m__about_us">
            <div class="container">
                <div class="m_about_us__wrap">

                    <span class="top_main__title"><?php echo get_field('about_page_title') ?></span>
                    <?php get_template_part('template-parts/redisain/buttons') ?>
<!--                    <img src="--><?php //echo get_field('about_page_img') ?><!--" alt="img">-->
                    <div class="m_about_us__info m_about_us__info-content">

                        <?php the_content() ?>
                        <?php echo get_field('about_page_text') ?>
                    </div>
                    <?php get_template_part('template-parts/redisain/buttons2') ?>
                </div>
            </div>
        </div>
    </main>
<?php endwhile; ?>

<?php

get_footer(); ?>