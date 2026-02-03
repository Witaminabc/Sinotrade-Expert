<div class="s-usefull">
    <div class="s-usefull-wrap container">
        <div class="s-usefull-title">
            
            <?php echo get_field('usefull_main_page_title'); ?>
        </div>
        <div class="s-usefull__blocks">
            <?php  $usefull_main_pageblockwithimg=get_field('usefull_main_pageblockwithimg');
            if($usefull_main_pageblockwithimg){
            foreach ($usefull_main_pageblockwithimg as $usefull_main_pageblockwithimg_key=>$usefull_main_pageblockwithimg_v){
            ?>
            <a href="<?php echo $usefull_main_pageblockwithimg_v['href'] ?>" class="s-usefull__block">
                <div class="s-usefull__block-img">
                    <img src="<?php echo $usefull_main_pageblockwithimg_v['img'] ?>" alt="">
                </div>
                <div class="s-usefull__block-title">
                    <?php echo $usefull_main_pageblockwithimg_v['text'] ?>
                </div>
            </a>
            <?php }
            }?>
        </div>
    </div>
</div>