<!--<div class="s-ready">-->
<!--    <div class="s-ready-wrap">-->
<!--        <div class="s-ready__block">-->
<!--            <div class="s-ready__block-img">-->
<!--                <img src="../img/sl123.png" alt="">-->
<!--            </div>-->
<!--            <div class="s-ready__block-title">-->
<!--                Промышленное оборудование-->
<!--            </div>-->
<!--            <div class="s-ready__block-hrefs">-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--                <div class="s-ready__block-href">-->
<!--                    <img src="../img/beforearrow.svg" alt=""><a href="">Токарные и фрезерные станки по металлу</a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div class="s-ready">
    <div class="s-ready-wrap ">
        <div class="s-ready-wrap-title container"><?php echo get_field('popularcccat_title'); ?></div>
<div class="main__slider--ready container">

    <?php $populatcat=get_field('populatcat') ?>
    <?php foreach ($populatcat as $populatcat_k => $populatcat_v){
        ?>

        <div class="s-ready__block">
            <div class="s-ready__block-img">
                <img src="<?php echo $populatcat_v['imaging'];?>" alt="">
            </div>
            <div class="s-ready__block-title">
                <?php echo $populatcat_v['title'];?>
            </div>
            <div class="s-ready__block-hrefs">
                <?php $populatcat_single= $populatcat_v['single'] ?>
                <?php foreach ($populatcat_single as $populatcat_single_k => $populatcat_single_v){
                ?>
                <div class="s-ready__block-href">
                    <img src="/wp-content/themes/deliverychina/img/redis/beforearrow.svg" alt=""><a href="<?php echo $populatcat_single_v['href'] ?>">  <?php echo $populatcat_single_v['subtitle'] ?></a>
                </div>
                <?php  }  ?>
            </div>
        </div>

    <?php }?>

</div>
    </div>
</div>