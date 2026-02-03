<div class="s-survey">
    <div class="s-survey-wrap container">
        <div class="s-survey-title">
            <?php echo get_field('survey_main_last_title','options') ?>
        </div>
        <div class="s-survey-question"> <?php echo get_field('survey_main_last_subtitle','options') ?></div>

        <form class="s-survey__blocks" id="s-survey__blocks-form">
            <?php $survey_main_last=get_field('survey_main_last','options') ?>
            <?php foreach ($survey_main_last as $survey_main_last_k => $survey_main_last_v){ ?>

            <div class="s-survey__block">
                <div class="s-survey__block-input">
                    <input type="checkbox" name="lab<?php echo $survey_main_last_k; ?>"><?php echo $survey_main_last_v['title']; ?>
<!--                    <input type="checkbox" name="--><?php //echo $survey_main_last_v['title']; ?><!--">--><?php //echo $survey_main_last_v['title']; ?>

                </div>


                <div class="s-survey__brands">
                    <?php $brandmainsurvey=$survey_main_last_v['brandmainsurvey']; ?>
                    <?php if ($brandmainsurvey){ ?>
                    <?php foreach ($brandmainsurvey as $brandmainsurvey_k => $brandmainsurvey_v){ ?>
                    <div class="s-survey__brand s-survey__brand_hide">
                        <input type="checkbox" name="<?php echo $string = str_replace(' ', '', $brandmainsurvey_v['name']);
                         ?>">
<!--                        <input type="checkbox" name="--><?php //echo $brandmainsurvey_v['name']; ?><!--">-->

                        <!--                        <input type="checkbox" name="brand--><?php //echo $brandmainsurvey_k; ?><!--">-->
                        <img src="<?php echo $brandmainsurvey_v['img']; ?>" alt="">
                    </div>

                    <?php } ?>
                        <div class="s-survey__brand s-survey__brand-self s-survey__brand_hide">
                            <input type="text" name="brandself" placeholder="СВОЙ ВАРИАНТ">
                        </div>
                    <?php } ?>

                    <div class="s-survey-send s-survey-send_hide">Проголосовать</div>
                </div>

            </div>
            <?php } ?>


        </form>
        <div class="s-servey-phone-form-thx s-servey-phone-form-thx_hide">Спасибо за прохождение опроса! </div>
        <form class="s-servey-phone-form s-servey-phone-form_hide" id="s-servey-phone-formid">
            <div class="s-servey-phone-form-wrap">
                <div class="s-servey-phone-form__title">
                    Если у Вас остались вопросы, напишите мобильный номер ниже и мы проконсультируем Вас.
                </div>
                <div class="s-servey-phone-form__input">

                    <input type="tel" name="phone" placeholder="Введите свой мобильный номер">
                </div>
                <div class="s-servey-phone-form__send">
                    <div>Отправить</div>
                </div>
            </div>
        </form>

    </div>
</div>
