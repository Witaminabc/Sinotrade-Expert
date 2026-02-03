<?php
/**

 * Template Name: About

 */
get_header(); ?>
<?php
while ( have_posts() ) : the_post();

    ?>
<main>
<!--    --><?php //get_search_form(); ?>
<!--    <button class="openseachform">-->
<!--        <svg xmlns="http://www.w3.org/2000/svg" width="19.856" height="20.848" viewBox="0 0 19.856 20.848">-->
<!--            <path d="M91.119,310.567l-4.713-4.713a8.8,8.8,0,0,0,2.51-6.147,8.708,8.708,0,1,0-8.708,8.708,8.983,8.983,0,0,0,5.02-1.588l4.815,4.815a.877.877,0,0,0,1.127,0A.792.792,0,0,0,91.119,310.567ZM73.037,299.708a7.171,7.171,0,1,1,7.171,7.171A7.192,7.192,0,0,1,73.037,299.708Z" transform="translate(-71.5 -291)" fill="#414544" />-->
<!--        </svg>-->
<!--    </button>-->

    <div class="m__about_us">
        <div class="container">
            <div class="m_about_us__wrap" >
                <span class="top_main__title"><?php echo get_field('about_page_title') ?></span>
                <img src="<?php echo get_field('about_page_img') ?>" alt="img">
                <div class="m_about_us__info m_about_us__info_super_change" >
                    <?php  the_content() ?>
                    <?php echo get_field('about_page_text') ?>
                </div>
            </div>
            <div class="m_about_us__wrap">


                <div class="team-section">
                    <div class="section-title"> <?php echo get_field('ourcomandsu_title');?> </div>

                    <div class="team-container">
                        <?php $ourcomandsu= get_field('ourcomandsu');?>
                        <?php foreach ($ourcomandsu as $ourcomandsu_k => $ourcomandsu_v){?>
                            <div class="team-member-single flip-container ">
                                <div class="team-member">
                                    <img src="<?php echo $ourcomandsu_v['img'] ?>" class="member-photo">
                                    <div class="member-info">
                                        <h3 class="member-name"><?php echo $ourcomandsu_v['name'] ?></h3>
                                        <p class="member-position"><?php echo $ourcomandsu_v['titl'] ?></p>
                                        <p class="member-description"><?php echo $ourcomandsu_v['text'] ?></p>
                                        <div class="social-links">
                                            <a href="<?php echo $ourcomandsu_v['whatsapp'] ?>" class="social-link">WA</a>

                                            <a href="<?php echo $ourcomandsu_v['email'] ?>" class="social-link">✉</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="team-member-rotate">
                                    <p><?php echo $ourcomandsu_v['rotate'] ?></p>
                                </div>
                            </div>

                        <?php } ?>

                    </div>
                </div>
            </div>
            <div class="m_about_us__wrap">
                <?php get_template_part('template-parts/redisain/s-ready-copy-rewiews') ?>

            </div>



            <div class="main_form__wrapper main_form__wrapper-about" id="form-about">

                <div class="container">
<!--                    <form action="#">-->
<!--                        <span class="title">Обратная связь</span>-->
<!--                        <ul>-->
<!--                            <li class="contact_face">-->
<!--                                <i class="user_i">-->
<!--                                    <svg aria-hidden="true" data-prefix="fas" data-icon="user" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-user fa-w-16 fa-2x"><path fill="currentColor" d="M256 0c88.366 0 160 71.634 160 160s-71.634 160-160 160S96 248.366 96 160 167.634 0 256 0zm183.283 333.821l-71.313-17.828c-74.923 53.89-165.738 41.864-223.94 0l-71.313 17.828C29.981 344.505 0 382.903 0 426.955V464c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48v-37.045c0-44.052-29.981-82.45-72.717-93.134z" class=""></path></svg>-->
<!--                                </i>-->
<!--                                <input type="text" placeholder="Контактное лицо*" required>-->
<!--                            </li>-->
<!--                            <li>-->
<!--                                <i class="tel_i">-->
<!--                                    <svg aria-hidden="true" data-prefix="fas" data-icon="phone" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-phone fa-w-16 fa-2x"><path fill="currentColor" d="M493.397 24.615l-104-23.997c-11.314-2.611-22.879 3.252-27.456 13.931l-48 111.997a24 24 0 0 0 6.862 28.029l60.617 49.596c-35.973 76.675-98.938 140.508-177.249 177.248l-49.596-60.616a24 24 0 0 0-28.029-6.862l-111.997 48C3.873 366.516-1.994 378.08.618 389.397l23.997 104C27.109 504.204 36.748 512 48 512c256.087 0 464-207.532 464-464 0-11.176-7.714-20.873-18.603-23.385z" class=""></path></svg>-->
<!--                                </i>-->
<!--                                <input type="tel" id="phone_us" placeholder="Телефон" required>-->
<!--                            </li>-->
<!--                            <li>-->
<!--                                <i class="envelope_i">-->
<!--                                    <svg aria-hidden="true" data-prefix="fas" data-icon="envelope" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="svg-inline--fa fa-envelope fa-w-16 fa-2x"><path fill="currentColor" d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z" class=""></path></svg>-->
<!--                                </i>-->
<!--                                <input type="email" placeholder="Электронная почта*" required>-->
<!--                            </li>-->
<!--                        </ul>-->
<!--                        <div class="inpt_container">-->
<!--                            <i class="info_i"><svg aria-hidden="true" data-prefix="fas" data-icon="info" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 512" class="svg-inline--fa fa-info fa-w-6 fa-2x"><path fill="currentColor" d="M20 424.229h20V279.771H20c-11.046 0-20-8.954-20-20V212c0-11.046 8.954-20 20-20h112c11.046 0 20 8.954 20 20v212.229h20c11.046 0 20 8.954 20 20V492c0 11.046-8.954 20-20 20H20c-11.046 0-20-8.954-20-20v-47.771c0-11.046 8.954-20 20-20zM96 0C56.235 0 24 32.235 24 72s32.235 72 72 72 72-32.235 72-72S135.764 0 96 0z" class=""></path></svg></i>-->
<!--                            <input type="text" placeholder="Дополнительная Информация ">-->
<!--                        </div>-->
<!--                        <button type="submit">отправить</button>-->
<!--                    </form>-->
                            <?php
                            echo do_shortcode('[contact-form-7 id="334e864" title="Обратная связь"]');
                            ?>




                      
                </div>
            </div>



        </div>
    </div>
</main>

    <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/rewiews.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/team.css">


<?php endwhile; ?>

<?php

get_footer(); ?>