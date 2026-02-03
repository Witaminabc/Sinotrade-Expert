<footer>
    <div class="container footer_cont1">
        <div class="foot_cont foot_cont1">
            <div class="logo_foot">
                <a href="/">
                    <img src="<?php echo get_field('opt_logo','options') ?>" alt="">
                </a>
            </div>
            <p><?php echo get_field('opt_footer_title','options') ?></p>
            <ul>
                <li class="red">Our mail</li>
                <li><?php echo get_field('opt_mail','options') ?></li>
            </ul>

        </div>
        <div class="foot_cont">
<!--            <ul>-->
<!--                <li class="red">Карта Сайта</li>-->
<!--                <li>-->
<!--                    <a href="">Главная</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">О компании</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Дилерам</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Доставка</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Услуги</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Цены</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Контакты</a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="">Новости</a>-->
<!--                </li>-->
<!--            </ul>-->
            <?php
            wp_nav_menu( [
                'theme_location'  => 'footer_menu',
                'menu'            => 'footer_menu',
                'container'       => '',
                'container_class' => '',
                'container_id'    => '',
                'menu_class'      => '',
                'menu_id'         => '',
                'echo'            => true,
                'fallback_cb'     => 'wp_page_menu',
                'before'          => '',
                'after'           => '',
                'link_before'     => '',
                'link_after'      => '',
                'items_wrap'      => '<ul id="%1$s" class="%2$s"><li class="red">Site Map</li>%3$s</ul>',
                'depth'           => 0,
                'walker'          => '',
            ] );
            ?>
            <div id="" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-search"><a href="https://sinotradeexpert.ru/search/">Site search</a></div>
<!--            --><?php //get_search_form(); ?>
<!--            <button class="openseachform">-->
<!--                <svg xmlns="http://www.w3.org/2000/svg" width="19.856" height="20.848" viewBox="0 0 19.856 20.848">-->
<!--                    <path d="M91.119,310.567l-4.713-4.713a8.8,8.8,0,0,0,2.51-6.147,8.708,8.708,0,1,0-8.708,8.708,8.983,8.983,0,0,0,5.02-1.588l4.815,4.815a.877.877,0,0,0,1.127,0A.792.792,0,0,0,91.119,310.567ZM73.037,299.708a7.171,7.171,0,1,1,7.171,7.171A7.192,7.192,0,0,1,73.037,299.708Z" transform="translate(-71.5 -291)" fill="#414544" />-->
<!--                </svg>-->
<!--            </button>-->
        </div>
        <div class="foot_cont foot_cont3">
            <?php echo get_field('opt_phone','options') ?>

        </div>
        <div class="foot_cont">
            <?php echo get_field('opt_social','options') ?>

        </div>
    </div>
    <div class="container footer_cont2">
        <p><?php echo get_field('opt_adress1','options') ?>
        </p><p><?php echo get_field('opt_adress2','options') ?></p>
        <p><?php echo get_field('opt_adress3','options') ?></p>
    </div>
</footer>
</div>

<div class="preloader">
    <div class="group">
        <div class="bigSqr">
            <div class="square first"></div>
            <div class="square second"></div>
            <div class="square third"></div>
            <div class="square fourth"></div>
        </div>
        <p class="text">Loading</p>
    </div>
</div>


<script src="<?php echo get_template_directory_uri();?>/js/jquery-3.1.1.min.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/jquery.selectric.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/jquery.fancybox.min.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/lightgallery.min.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/jquery.mask.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/slick.js"></script>
<script src="<?php echo get_template_directory_uri();?>/js/main.js"></script>
<?php wp_footer(); ?>

</body>
</html>