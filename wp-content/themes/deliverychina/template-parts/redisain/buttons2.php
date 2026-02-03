<?php if(get_field('socialityshow')){ ?>

    <div class="bottom-buttoms-wrap" id="bottom-buttoms-id">
        <div class="redirect-connects-text">
            <?php echo get_field('socialservice_text_bottom','options') ?>
        </div>
        <div class="bottom-buttoms">
            <?php $socialservicebtnall= get_field('socialservicebtnall','options') ?>
            <?php foreach ($socialservicebtnall as $socialservicebtnall_k => $socialservicebtnall_v){ ?>
                <a href="<?php echo $socialservicebtnall_v['href']; ?>" class="bottom-buttom"><?php echo $socialservicebtnall_v['name']; ?></a>
            <?php } ?>
        </div>
    </div>
<?php } ?>