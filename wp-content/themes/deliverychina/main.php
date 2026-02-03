<?php
/**

 * Template Name: main page

 */
 get_header();

 ?>
    <main>





<?php
//        get_template_part('READYSCRIPTLAST');


         while ( have_posts() ) : the_post(); ?>
<!--             --><?php //echo get_the_ID(); ?>
             <?php if(get_field('slaider_main') ) { ?>
        <div class="main__slider_wrapper">
            <div class="main__slider--top">

                 <?php $slaider_main=get_field('slaider_main') ?>
                 <?php foreach ($slaider_main as $slaider_main_k => $slaider_main_v){
                     ?>

                <?php if($slaider_main_v['video']){ ?>
                         <div class="main__slider_slide header__video">
                             <video controls autoplay muted loop>
                                 <source src="<?php echo $slaider_main_v['video']; ?>" type="video/webm">
                                 <source src="<?php echo $slaider_main_v['video']; ?>" type="video/mp4">
                             </video>
                             <div class="art_div_ art_div_video container">

                                 <?php if($slaider_main_v['hide']==1){ ?>
                                     <h1><?php  echo $slaider_main_v['top']; ?></h1>
                                     <p><?php  echo $slaider_main_v['subtitle']; ?></p>
                                     <a href="<?php  echo $slaider_main_v['href_buttom']; ?>"><div><?php  echo $slaider_main_v['name_buttom']; ?></div>
                                         <img src="<?php echo get_template_directory_uri();?>/img/Arrow 1.svg" alt=""></a>                                 <?php  }  ?>
                             </div>

                             <?php if($slaider_main_v['bold']){
                                 ?>
                                 <style>
                                     .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+1 ?>) .art_div_ p{
                                         font-family: Gilroy!important;
                                         text-shadow: 1px 0 1px #000,
                                         0 1px 1px #000,
                                         -1px 0 1px #000,
                                         0 -1px 1px #000;
                                         /*font-weight: 500;*/
                                     }
                                     .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+1 ?>) .art_div_ a{
                                         font-family: Gilroy!important;
                                         text-shadow: 1px 0 1px #000,
                                         0 1px 1px #000,
                                         -1px 0 1px #000,
                                         0 -1px 1px #000;
                                     }

                                     .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+1 ?>) .art_div_ h1{
                                         text-shadow: 1px 0 1px #000,
                                         0 1px 1px #000,
                                         -1px 0 1px #000,
                                         0 -1px 1px #000;
                                     }
                                 </style>
                             <?php }else{
                                 echo '';
                             } ?>
                         </div>
                                <?php }else{ ?>

                <div class="main__slider_slide">

                    <div class="art_div_ container">
                        <?php if($slaider_main_v['hide']==1){ ?>
                        <h1><?php  echo $slaider_main_v['top']; ?></h1>
                        <p><?php  echo $slaider_main_v['subtitle']; ?></p>
                        <a href="<?php  echo $slaider_main_v['href_buttom']; ?>"><div><?php  echo $slaider_main_v['name_buttom']; ?></div>
                            <img src="<?php echo get_template_directory_uri();?>/img/Arrow 1.svg" alt=""></a>
                        <?php  }  ?>
                    </div>
                    <?php if($slaider_main_v['bold']){
                        ?>
                        <style>
                            .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+ 2 ?>) .art_div_ p{
                                font-family: Gilroy!important;
                                text-shadow: 1px 0 1px #000,
                                0 1px 1px #000,
                                -1px 0 1px #000,
                                0 -1px 1px #000;
                                /*font-weight: 500;*/
                            }
                            .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+ 2 ?>) .art_div_ a{
                                font-family: Gilroy!important;
                                text-shadow: 1px 0 1px #000,
                                0 1px 1px #000,
                                -1px 0 1px #000,
                                0 -1px 1px #000;
                            }

                            .main__slider--top .main__slider_slide:nth-child(<?php echo $slaider_main_k+ 2 ?>) .art_div_ h1{
                                text-shadow: 1px 0 1px #000,
                                0 1px 1px #000,
                                -1px 0 1px #000,
                                0 -1px 1px #000;
                            }
                        </style>
                    <?php }else{
                        echo '';
                    } ?>

                    <img src="<?php  echo $slaider_main_v['img']; ?>" alt="">
                </div>
                 <?php  }  ?>
                                <?php }?>

            </div>
        </div>
             <?php } ?>


             <?php get_template_part('template-parts/redisain/advantage') ?>


             <div class="container center-m">
                 <?php get_template_part('template-parts/redisain/buttons') ?>
             </div>

        <?php get_template_part('template-parts/redisain/services') ?>



             <?php get_template_part('template-parts/redisain/partner') ?>


             <?php get_template_part('template-parts/redisain/ready') ?>

             <?php get_template_part('template-parts/redisain/checldelivery') ?>

             <?php get_template_part('template-parts/redisain/quiz') ?>


            <?php get_template_part('template-parts/redisain/objective') ?>

             <?php get_template_part('template-parts/redisain/s-ready-copy') ?>
<!--             --><?php //get_template_part('template-parts/redisain/quiz') ?>

             <div class="fraim-video-wrap">
                 <div class="fraim-video container">
                     <div class="fraim-video-title"> <?php  echo get_field('main_video_freim_from_vk_title'); ?> </div>
                     <div class="fraim-video-pc">
                         <?php  echo get_field('main_video_freim_from_vk'); ?>
                     </div>
                     <div class="fraim-video-mobile">
                         <?php  echo get_field('main_video_freim_from_vk_mobile'); ?>

                     </div>


                 </div>
             </div>

             <?php get_template_part('template-parts/redisain/usefull') ?>
             <?php get_template_part('template-parts/redisain/survey') ?>


             <?php get_template_part('template-parts/redisain/buttons2') ?>
         <?php endwhile; ?>
    </main>
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/addstyles-main.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/banner.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/advantage.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/services.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/partner.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/ready.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/objective.css">

<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/ready-change.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/fraim-video.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/usefull.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/redisain/survey.css">


<?php get_footer(); ?>
