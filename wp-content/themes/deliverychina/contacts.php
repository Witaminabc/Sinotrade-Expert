<?php
/**

 * Template Name: Contacts

 */
get_header(); ?>
<?php
while ( have_posts() ) : the_post();

?>
<main>
    <div class="contacts_wrapper">
        <div class="container1000">
            <span class="title">Наши филиалы</span>
            <ul class="contacts_tabs__link">
                <?php $contact_page_info=get_field('contact_page_info') ?>
                <?php foreach ($contact_page_info as $contact_page_info_k => $contact_page_info_v){
                ?>
                <li>
                    <a href="" <?php if($contact_page_info_k==0){  ?>class="contacts_tabs__link--active"<?php } ?> data-item="<?php echo $contact_page_info_k; ?>"><?php echo $contact_page_info_v['name']; ?></a>
                </li>

                <?php } ?>
            </ul>

            <?php $contact_page_info=get_field('contact_page_info') ?>
            <?php foreach ($contact_page_info as $contact_page_info_k => $contact_page_info_v){
                ?>

                <div  class="contacts_tabs__container<?php if($contact_page_info_k==0){  ?> contacts_tabs__container--active<?php } ?>"  id="<?php echo $contact_page_info_k; ?>">
                    <?php echo $contact_page_info_v['text']; ?>
                </div>
            <?php } ?>


        </div>
        <div class="main_form__wrapper">
            <div class="container">
                <?php
                 echo do_shortcode('[contact-form-7 id="334e864" title="Обратная связь"]');
                ?>




                    </div>
        </div>


        <div class="main_location">
            <div class="container">
                <span class="title">Где мы находимся</span>
                <div class="map_wrapepr">
                    <img src="<?php echo get_template_directory_uri();?>/img/map.png" alt="" class="map">
                    <!--                    <div class="city_marker st_city">-->
                    <!--                        <div>-->
                    <!--								<span class="span_">Санкт-Петербург-->
                    <!--									<i></i>-->
                    <!--								</span>-->
                    <!--                            <div class="city_marker--inside">-->
                    <!--                                <span class="current_span">Санкт-Петербург:</span>-->
                    <!--                                <ul class="first_ul">-->
                    <!--                                    <li>630040, г. Новосибирск,</li>-->
                    <!--                                    <li>ул. Кубовая, д. 86</li>-->
                    <!--                                </ul>-->
                    <!--                                <ul class="second_slider">-->
                    <!--                                    <li>-->
                    <!--                                        <span class="red">Email:</span>-->
                    <!--                                        <a href="">nsk@neoneon.ru</a>-->
                    <!--                                    </li>-->
                    <!--                                    <li>-->
                    <!--                                        <span class="red">Телефон:</span>-->
                    <!--                                        <i>8-383-207-57-56</i>-->
                    <!--                                    </li>-->
                    <!--                                </ul>-->
                    <!--                            </div>-->
                    <!--                        </div>-->
                    <!--                    </div>-->
                    <div class="city_marker mosc_city">
                        <div>
								<span class="span_">Москва
									<i></i>
								</span>
                            <div class="city_marker--inside">
                                <span class="current_span">Москва:</span>
                                <ul class="first_ul">
                                    <li> вн. тер. г. Муниципальный округ Солнцево,</li>
                                    <li>ул. Родниковая д. 16. Пом/комн/оф 5/1/2/52</li>

                                </ul>
                                <ul class="second_slider">
                                    <li>
                                        <span class="red">Email:</span>
                                        <a href="">nihao@chinainsiders.ru</a>
                                    </li>
                                    <li>
                                        <span class="red">Телефон:</span>
                                        <i>+7 (916) 336-31-17</i>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="city_marker sibr_city">
                        <div>
								<span class="span_">г. Владивосток
									<i></i>
								</span>
                            <div class="city_marker--inside">
                                <span class="current_span">Владивосток:</span>
                                <ul class="first_ul">
                                    <li>ул, Нерчинская</li>
                                    <li>д. 21, офис 2</li>
                                </ul>
                                <ul class="second_slider">
                                    <li>
                                        <span class="red">Email:</span>
                                        <a href="">nihao@chinainsiders.ru</a>
                                    </li>
                                    <li>
                                        <span class="red">Телефон:</span>
                                        <i>+7 (916) 336-31-17</i>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<?php endwhile; ?>

<?php get_footer(); ?>
