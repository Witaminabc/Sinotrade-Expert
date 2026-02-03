<?php
/**

 * Template Name: Articles archive

 */
get_header(); ?>
    <main>

        <div class="m__services">
            <div class="container">
                <div class="m_services__wrap">
                    <!--                    <ul class="m__mini_nav">-->
                    <!--                        <li>-->
                    <!--                            <a href="">Главная </a>-->
                    <!--                        </li>-->
                    <!--                        <li>Услуги</li>-->
                    <!--                    </ul>-->

                    <div class="m_services__content">
                        <span class="top_main__title top_main__title--modific">Our Articles</span>
                        <div class="top_main__subtitle">
                            <?php
                            $idpage=get_the_ID();

                            echo get_the_content($idpage);
                            ?>
                        </div>
                        <?php get_template_part('template-parts/redisain/buttons') ?>
                        <ul class="m_services__list">
                            <?php
                            $my_posts = get_posts( array(
                                'numberposts' => 50,
                                'category'    => 0,
                                'orderby'     => 'date',
                                'order'       => 'DESC',
                                'include'     => array(),
                                'exclude'     => array(),
                                'meta_key'    => '',
                                'meta_value'  =>'',
                                'post_type'   => 'articles',
                                'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
                            ) );

                            global $post;

                            foreach( $my_posts as $post ){
                                ?>

                                <li>
                                    <img src="<?php  echo get_field('about_page_img'); ?>" alt="img">
                                    <div class="m_serv_list__info">
                                        <div class="m_serv_list__info--top">
                                            <!--                                            <span>--><?php // echo get_field('about_page_title'); ?><!--</span>-->
                                            <!--                                            <p>--><?php // echo get_field('about_page_text'); ?><!--</p>-->
                                            <p><?php  echo get_field('news_anons_just'); ?></p>
                                        </div>
                                        <a href="<?php  echo get_permalink($post->ID) ?>">Learn more</a>
                                    </div>
                                </li>

                                <?php
                                setup_postdata( $post );

                                // формат вывода the_title() ...
                            }

                            wp_reset_postdata(); // сброс

                            ?>


                        </ul>
                        <?php get_template_part('template-parts/redisain/buttons2') ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $id_for_get=get_the_ID();
        $news_keyses_show_nine_blocks=get_field('news_keyses_show_nine_blocks',$id_for_get);
        if($news_keyses_show_nine_blocks){ ?>

            <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/style-news-redisain.css">

        <?php   }
        ?>
        <?php
        $news_keyses_show_nine_blocks_two=get_field('news_keyses_show_nine_blocks_two',$id_for_get);
        if($news_keyses_show_nine_blocks_two){ ?>

            <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/style-news-redisain2.css">

        <?php   }
        ?>
    </main>

<?php

get_footer(); ?>