<div class="s-objective">
    <div class="s-objective-title container">
        <?php  echo get_field('rightly_title'); ?>
    </div>
    <div class="s-objective-cont">
        <div class="s-objective-wrap">

            <img class="s-objective-back" src="/wp-content/themes/deliverychina/img/redis/bactopr.svg" alt="">
            <div class="s-objective__blocks container">
                <?php $rightly_blocks=get_field('rightly_blocks') ?>
                <?php foreach ($rightly_blocks as $rightly_blocks_k => $rightly_blocks_v){
                ?>
                <div class="s-objective__block">
                    <div class="s-objective__block-img">
                        <img src="<?php echo $rightly_blocks_v['imagg'] ?>" alt="">
                    </div>
                    <div class="s-objective__block-count">
                        <?php echo '0'. $rightly_blocks_k + 1 ?>
                    </div>
                    <div class="s-objective__block-text">
                        <?php echo $rightly_blocks_v['text']; ?>                    </div>
                </div>
                <?php  }  ?>


            </div>
        </div>
    </div>
</div>