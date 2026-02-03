<?php
/**

 * Template Name: main page redisain

 */
get_header(); ?>
<main>
    <?php
    while ( have_posts() ) : the_post(); ?>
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
<!--                                            <img src="--><?php //echo get_template_directory_uri();?><!--/img/Arrow 1.svg" alt="">-->
                                        </a>                                 <?php  }  ?>
                                </div>
                                <?php if($slaider_main_v['bold']){ ?>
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
                                <?php } ?>
                            </div>



                        <?php }else{ ?>

                            <div class="main__slider_slide">

                                <div class="art_div_ container">
                                    <?php if($slaider_main_v['hide']==1){ ?>
                                        <h1><?php  echo $slaider_main_v['top']; ?></h1>
                                        <p><?php  echo $slaider_main_v['subtitle']; ?></p>
                                        <a href="<?php  echo $slaider_main_v['href_buttom']; ?>"><div><?php  echo $slaider_main_v['name_buttom']; ?></div>
<!--                                            <img src="--><?php //echo get_template_directory_uri();?><!--/img/Arrow 1.svg" alt="">-->
                                        </a>
                                    <?php  }  ?>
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
                                        echo 'nogood';
                                    } ?>
                                </div>


                                <img src="<?php  echo $slaider_main_v['img']; ?>" alt="">
                            </div>




                        <?php  }  ?>
                    <?php }?>

                </div>
            </div>
        <?php } ?>
                     <div class="main_our__advantages">
                         <div class="container">
                             <span class="title"><?php echo get_field('advantage_title') ?></span>
                             <ul>
                                 <?php $advantagebl=get_field('advantagebl') ?>
                                 <?php foreach ($advantagebl as $advantagebl_k => $advantagebl_v){
                             ?>
                                     <li>
                                         <img src="<?php echo $advantagebl_v['img'];?>" alt="">
                                         <span><?php echo $advantagebl_v['top'];?></span>
                                         <p><?php echo $advantagebl_v['text'];?></p>
                                     </li>
                                 <?php } ?>

                             </ul>

                         </div>
                     </div>

<!--        --><?php //get_template_part('template-parts/redisain/advantage') ?>


                     <div class="m__services">
                         <div class="container">
                             <div class="m_services__wrap">

                                 <div class="m_services__content">
                                     <span class="top_main__title top_main__title--modific">ОСНОВНЫЕ УСЛУГИ</span>
                                     <ul class="m_services__list">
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

                                 foreach( $my_posts as $post ){
                                     ?>


                                             <li>
                                                 <img src="<?php  echo get_field('about_page_img'); ?>" alt="img">
                                                 <div class="m_serv_list__info">
                                                     <div class="m_serv_list__info--top">
                                                         <span><?php  echo get_field('about_page_title'); ?></span>
                                                         <?php  if( get_field('about_page_text')){ ?>
                                                             <?php  echo get_field('about_page_text'); ?>
                                                         <?php  } ?>
                                                     </div>

                                                 </div>
                                             </li>

                                             <?php
                                     setup_postdata( $post );

                                 }

                                 wp_reset_postdata(); // сброс

                                 ?>


                                     </ul>
                                 </div>
                             </div>
                         </div>
                     </div>
<!--        --><?php //get_template_part('template-parts/redisain/services') ?>
                <div class=" banner">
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
                    <div class="banner-wrap container" style="<?php echo $banner_style ?>"  >
                        <div class="banner__img">
                            <img src="<?php  echo get_field('banner_img'); ?>" alt="">
                        </div>
                        <div class="banner-title">
                            <?php  echo get_field('banner_text'); ?>
                        </div>
                    </div>
                </div>

<!--        --><?php //get_template_part('template-parts/redisain/partner') ?>

                     <div class="main__tabs_wrapper">
                         <div class="container">

                             <span class="top_main__title top_main__title--modific"><?php echo get_field('popularcccat_title'); ?></span>
                             <ul class="tab_links">
                                 <?php $populatcat=get_field('populatcat') ?>
                                 <?php foreach ($populatcat as $populatcat_k => $populatcat_v){
                             ?>
                                     <li>
                                         <a href="" data-item="<?php echo $populatcat_k;?>" class="<?php if($populatcat_k==0){ ;?>m_f_ico__active_tabs<?php };?>"><?php echo $populatcat_v['title'];?> </a>
                                     </li>

                                 <?php  }  ?>
                             </ul>
                             <?php foreach ($populatcat as $populatcat_k => $populatcat_v){
                         ?>
                                 <div class="tab_content <?php if( $populatcat_k==0 ){ ?>active_tab__container<?php }?>" id="<?php echo $populatcat_k ?>">
                                     <ul>
                                         <?php $populatcat_single= $populatcat_v['single'] ?>
                                         <?php foreach ($populatcat_single as $populatcat_single_k => $populatcat_single_v){
                                     ?>
                                             <li>
                                                 <span class="rightly__block_1"></span>
                                                 <span class="rightly__block_2"></span>
                                                 <span class="rightly__block_3"></span>
                                                 <span class="rightly__block_4"></span>
                                                 <a href="<?php echo $populatcat_single_v['href'] ?>">
                                                     <img src="<?php echo $populatcat_single_v['img'] ?>" alt="">
                                                     <span>
                                         <?php echo $populatcat_single_v['subtitle'] ?>
                                        </span>
                                                 </a>
                                             </li>
                                         <?php  }  ?>

                                     </ul>
                                 </div>
                             <?php  }  ?>
                         </div>
                     </div>
<!--        --><?php //get_template_part('template-parts/redisain/ready') ?>


                <div class=" rightly">

                    <div class="rightly-wrap ">
                        <div class="rightly-title">
                            <span class="top_main__title top_main__title--modific"><?php  echo get_field('rightly_title'); ?></span>
                        </div>
                        <div class="rightly__blocks-wrap " style="background: url('<?php echo get_field('rightly_fone_image')?>')">
                      <div class="rightly__blocks container ">
        <?php $rightly_blocks=get_field('rightly_blocks') ?>
                         <?php foreach ($rightly_blocks as $rightly_blocks_k => $rightly_blocks_v){
                     ?>
                            <div class="rightly__block container btn-draw-border draw-border">
                                <div class="rightly__block-show"></div>
                                <?php echo $rightly_blocks_v['text']; ?>

                            </div>
                         <?php  }  ?>
                        </div>
                        </div>
                    </div>
                </div>


<!--        --><?php //get_template_part('template-parts/redisain/objective') ?>



    <?php endwhile; ?>
</main>
<link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/css/addstyles-main.css">
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/banner.css">-->
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/advantage.css">-->
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/services.css">-->
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/partner.css">-->
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/ready.css">-->
<!--<link rel="stylesheet" href="--><?php //echo get_template_directory_uri();?><!--/css/redisain/objective.css">-->


<?php get_footer(); ?>
