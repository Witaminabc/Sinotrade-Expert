<div class="s-advantage ">
    <div class="s-advantage-wrap container">
        <div class="s-advantage-title">Our advantages</div>
        <div class="s-advantage__blocks">
            <?php $advantagebl=get_field('advantagebl') ?>
            <?php foreach ($advantagebl as $advantagebl_k => $advantagebl_v){
                ?>
                <div class="s-advantage__block">
                    <div class="s-advantage__block-count">
                        <?php echo '0'. $advantagebl_k+1;?>
                    </div>
                    <div class="s-advantage__block-content">
                        <div class="s-advantage__block-img">
                            <img src="<?php echo $advantagebl_v['img'];?>" alt="">
                        </div>
                        <div class="s-advantage__block-title">
                            <?php echo $advantagebl_v['top'];?>
                        </div>
                        <div class="s-advantage__block-text">
                            <?php echo $advantagebl_v['text'];?>
                        </div>
                    </div>

                </div>
            <?php } ?>


        </div>
    </div>
</div>