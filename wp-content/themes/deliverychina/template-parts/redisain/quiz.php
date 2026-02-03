<style>
    .hide_quiz{
        display: none!important;
    }
    .regForm-wrap{
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
        margin: 0px auto;
        background-color: black;
        /*background-color: black;*/
    }

    .regForm-wrap .success-messages{
        padding: 40px 20px;
        background-color: black;
        text-align: center;
        color: white;
        font-size: 26px;
    }
    #regForm {
        background-color: black;
        margin: 10px auto;
        font-family: Raleway;
        padding: 40px;
        width: 70%;
        min-width: 300px;
        width: 100%;
    }

    #regForm .text-titling {
        text-align: center;
        font-size: 36px;
        font-family: Gilroy;
        font-weight: 400;
        font-size: 54px;
        letter-spacing: 0;
        margin-bottom: 20px;
        color: white;
        }

        #regForm  input {
            padding: 10px;
            width: 100%;
            font-size: 17px;
            font-family: Raleway;
            border: 1px solid #aaaaaa;
        }

        #regForm  input.invalid {
            background-color: #ffdddd;
        }

        #regForm  .tab {
            display: none;
            width: 100%;
            font-size: 24px;
            color: white;
        }
        #regForm  .tab {
            padding: 50px;
        }

        #regForm  button {
            background: linear-gradient(270deg, #CE0708 0%, #F62F30 100%);
            color: #ffffff;
            /*border: none;*/
            padding: 10px 20px;
            font-size: 17px;
            font-family: Raleway;
            cursor: pointer;
            border: 1px solid red;

        }

        #regForm  button:hover {
            opacity: 0.8;
            background: white;
            color: red;
            border: 1px solid red;
        }

        #regForm  #prevBtn {
            background-color: #bbbbbb;
        }

        #regForm  .step {
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #bbbbbb;
            border: none;
            border-radius: 50%;
            display: inline-block;
            opacity: 0.5;
        }

        #regForm  .step.active {
            opacity: 1;
        }

        #regForm  .step.finish {
            background: linear-gradient(270deg, #CE0708 0%, #F62F30 100%);
        }
        .rating {
            width: 200px;
            height: 40px;
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            justify-content: flex-end;
        }

        @media (min-width: 200px)  and (max-width: 768px){
            #regForm {
                padding: 0;
            }
            #regForm .tab {
                padding: 20px;
            }
        }
        .tab .wrap-ceil-delivery{
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-top: 20px;
        }






   



</style>
<!--<div class="testing">test</div>-->
<div class="regForm-wrap">

<form id="regForm" action="/action_page.php" class="container hide_quiz">
    <div class="text-titling"><?php echo get_field('quiz_main_delivery_title','options') ?></div>


    <?php $quiz_main_delivery_quistion=get_field('quiz_main_delivery_quistion','options');
    foreach ($quiz_main_delivery_quistion as $quiz_main_delivery_quistion_k => $quiz_main_delivery_quistion_v){ ?>
        <div class="tab" style="background-image:  url('<?php echo $quiz_main_delivery_quistion_v['img'] ?>');background-size: 100% 100%">
            
            <?php echo $quiz_main_delivery_quistion_v['text'] ?>

            <div class="wrap-ceil-delivery">
            <span>1</span>
            <div class="rating<?php echo $quiz_main_delivery_quistion_k ?>">

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-1" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="10">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-1" title="Оценка «1»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-2" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="9">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-2" title="Оценка «2»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-3" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="8">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-3" title="Оценка «3»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-4" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="7">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-4" title="Оценка «4»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-5" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="6">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-5" title="Оценка «5»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-6" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="5">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-6" title="Оценка «6»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-7" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="4">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-7" title="Оценка «7»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-8" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="3">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-8" title="Оценка «8»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-9" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="2">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-9" title="Оценка «9»"></label>

                <input type="radio" id="star<?php echo $quiz_main_delivery_quistion_k ?>-10" name="rating<?php echo $quiz_main_delivery_quistion_k ?>" value="1">
                <label for="star<?php echo $quiz_main_delivery_quistion_k ?>-10" title="Оценка «10»"></label>
            </div>
            <span>10</span>
            </div>

            </div>
<!--        </div>-->
        <style>
            .rating<?php echo $quiz_main_delivery_quistion_k ?> {
                width: auto;
                height: auto;
                display: flex;
                flex-direction: row-reverse;
                align-items: center;
                justify-content: flex-end;
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>:not(:checked)>input {
                display: none;
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>:not(:checked)>label {
                width: 40px;
                cursor: pointer;
                font-size: 40px;
                color: lightgrey;
                text-align: center;
                line-height: 1;
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>:not(:checked)>label:before {
                content: '★';
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>>input:checked~label {
                color: gold;
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>:not(:checked)>label:hover,
            .rating<?php echo $quiz_main_delivery_quistion_k ?>:not(:checked)>label:hover~label {
                color: gold;
            }

            .rating<?php echo $quiz_main_delivery_quistion_k ?>>input:checked+label:hover,
            .rating<?php echo $quiz_main_delivery_quistion_k ?>>input:checked+label:hover~label,
            .rating<?php echo $quiz_main_delivery_quistion_k ?>>input:checked~label:hover,
            .rating<?php echo $quiz_main_delivery_quistion_k ?>>input:checked~label:hover~label,
            .rating<?php echo $quiz_main_delivery_quistion_k ?>>label:hover~input:checked~label {
                color: gold;
            }
        </style>
  <?php  }
    ?>



    <div class="tab">
        <?php echo get_field('quiz_main_delivery_enjoi','options') ?>
        <input type="textarea" id="first" name="whatenjoy">

    </div>
    <div class="tab">
        <?php echo get_field('quiz_main_delivery_help','options') ?>

        <input type="textarea" id="second" name="howwecanhelp">
    </div>
    <div style="overflow:auto;">
        <div style="float:right;">
            <button type="button" id="prevBtn" onclick="nextPrev(-1)">Назад</button>
            <button type="button" id="nextBtn" onclick="nextPrev(1)">Далее</button>
        </div>
    </div>
    <div style="text-align:center;margin-top:40px;">
        <?php     foreach ($quiz_main_delivery_quistion as $quiz_main_delivery_quistion_k => $quiz_main_delivery_quistion_v){ ?>
            <span class="step"></span>

        <?php  } ?>
        <span class="step"></span>
        <span class="step"></span>

    </div>
</form>
    <div class="success-messages hide_quiz"><?php echo get_field('quiz_main_delivery_help_thenks','options')?></div>

</div>
<script>

</script>




