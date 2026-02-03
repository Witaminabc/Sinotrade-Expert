<div class="s-services" >

    <div class="s-services-wrap container">
        <div class="s-services-title">
            Basic services
        </div>
        <div class="s-services__blocks">
            <?php
            $my_posts = get_posts( array(
                'numberposts' => 5,
                'category'    => 0,
                'orderby'     => 'date',
                'order'       => 'DESC',
                'include'     => array(),
                'exclude'     => array(),
                'meta_key'    => '',
                'meta_value'  =>'',
                'post_type'   => 'solutions',
                'suppress_filters' => true, // подавление работы фильтров изменения SQL запроса
            ) );

            global $post;

            foreach( $my_posts as $post_key => $post ){
                if($post_key==2){ ?>
                                <div class="s-services__block">
                                    <div class="s-services__block-form">
                                        <div class="s-services__block-form-img">
                                            <img src="/wp-content/themes/deliverychina/img/redis/customer-support (3) 1.svg" alt="">
                                        </div>
                                        <div class="s-services__block-form-wrap">
                                            <div class="s-services__block-form-title">
                                                Any other questions?
                                            </div>
                                            <div class="s-services__block-form-button">
                                                <a href="/about/#form-about">Contact the manager</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
              <?php  }
            ?>
            <div class="s-services__block">
                <div class="s-services__block-img">
                    <img src="<?php  echo get_field('about_page_img'); ?>" alt="">
                </div>
                <div class="s-services__block-wrap">
                    <div class="s-services__block-title">
                        <?php  echo get_field('about_page_title'); ?>
                    </div>
                    <div class="s-services__block-buttons">
                        <?php  $servicesbuttom=get_field('servicesbuttom');
                        if($servicesbuttom){
                        foreach ($servicesbuttom as $servicesbuttom_key=>$servicesbuttom_v){
                        ?>

                        <div class="s-services__block-button">
                            <div><a href="<?php echo $servicesbuttom_v['services_href_button']?>"><?php echo $servicesbuttom_v['services_text_button']?></a></div>
                            <img src="/wp-content/themes/deliverychina/img/redis/Arrow 3.svg" alt="">

                        </div>
                        <?php }
                        }?>

                    </div>
                </div>
            </div>

                <?php
                setup_postdata( $post );

            }

            wp_reset_postdata(); // сброс

            ?>


        </div>
    </div>
</div>