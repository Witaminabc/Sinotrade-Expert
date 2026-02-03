
<div class="s-partner">
    <?php
    $banner_style='';
    $banner_fone=get_field('banner_fone');
    $banner_background_fone=get_field('banner_background_fone');
    if($banner_background_fone){
        $banner_style='background:url('.$banner_background_fone.')';
    }else{
        $banner_style='background-color:.$banner_fone.';
    }
    ?>
    <div class="s-partner-wrap container">
        <div class="s-partner__blocks">
            <div class="s-partner__block">
                <div class="s-partner__block-img">
                    <img src="<?php  echo get_field('banner_img'); ?>" alt="">
                </div>
                <div class="s-partner__block-text">
                    <?php  echo get_field('banner_text'); ?>
                </div>
            </div>
            <div class="s-partner__block">
                <div class="s-partner__block-imgr">
                    <img src="/wp-content/themes/deliverychina/img/redis/Design 1.svg" alt="">
                </div>
            </div>
        </div>
    </div>
</div>