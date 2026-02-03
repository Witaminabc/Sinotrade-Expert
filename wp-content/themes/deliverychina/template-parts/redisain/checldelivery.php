<?php
$id = '1UbO0MAYYvE8El4U8XNo5CXzqWFPfAwJl7APGMbflAGI';
$gid = '0';

$csv = file_get_contents('https://docs.google.com/spreadsheets/d/' . $id . '/export?format=csv&gid=' . $gid);
$csv = explode("\r\n", $csv);
$array = array_map('str_getcsv', $csv);

?>
<div class="formcheckdelivery" id="checktrec" style="background:url('<?php echo get_field('phone_img_search_order_url','options') ?>') ">
<div class="formcheckdelivery-wrap container" >
<!--    <img src="" alt="">-->
    <div class="formcheckdelivery-title"><?php echo get_field('main_title_order_wathcing', 'options')   ?></div>
    <input id="selecttrec" type="text" placeholder="<?php echo get_field('input_inside_order_delivery_write', 'options')   ?>">
    <button>искать </button>
    <table class="order-simple" id="order-simple-check">
        <?php foreach ($array as $array_k => $array_v) { ?>

            <tr class="order-simple__string order-simple__string-none" >
                <?php foreach ($array_v as $array_k2 => $array_v2) { ?>
                    <?php if($array_k2==0){ ?>
                        <td class="order-simple__string-single-treknumber" trec="<?php echo $array_v2 ?>">
                            <?php echo $array_v2 ?>
                        </td>
                    <?php }else{ ?>

                        <td class="order-simple__string-single">
                            <?php echo $array_v2 ?>
                        </td>

                    <?php  }
                } ?>

            </tr>
        <?php }
        ?>
    </table>



    <style>






        .formcheckdelivery{
            font-family: Gilroy;
        }


        .formcheckdelivery button{
            padding: 10px 20px;
            max-width: 350px;
            margin: 0 auto;
            background: linear-gradient(270deg, #CE0708 0%, #F62F30 100%);
            color: white;
            border: 1px solid white;
            cursor: pointer;
            font-family: Gilroy;
            margin-bottom: 10px;
        }
        .formcheckdelivery button:hover {
            background: white;
            color: red;
            border:1px solid red;
        }
        .formcheckdelivery-wrap{
            padding: 20px;
            margin: 0 auto;
        }
        .order-simple__string-none{
            display: none;
        }
        #selecttrec{
            min-width: 350px;
            margin: 10px auto;
            padding: 10px 20px;
        }
        .formcheckdelivery-wrap{
            display: flex;
            justify-content: center;
            flex-direction: column;
        }
        .formcheckdelivery-title{
            text-align: center;
            font-size: 36px;
            font-family: Gilroy;
            font-weight: 400;
            font-size: 54px;
            /*line-height: 100%;*/
            letter-spacing: 0;
            margin-bottom: 20px;
            /*color: #fff;*/
            /*margin: 0 auto 150px auto;*/
        }
        .order-simple__string{
            text-align: center;
            padding: 20px 0;
        }
        .order-simple td {
            border: 1px solid grey;
            background-color: white;
        }
        @media screen and (max-width: 1200px) {
            #selecttrec {
                min-width: auto;
                /*width: 100%;*/
            }
            .order-simple {
                text-align: center;
                display: inline-block;
            }
            .order-simple{
                overflow-y: scroll;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $('#selecttrec').on('change',function(){
            let orderfull=$(this).val();
            $('.order-simple__string').addClass('order-simple__string-none');
            console.log($(`.order-simple .order-simple__string-single-treknumber[trec=${orderfull}]`).text())
            if($(`.order-simple .order-simple__string-single-treknumber[trec=${orderfull}]`).text()){
                $(`.order-simple .order-simple__string`).first().removeClass('order-simple__string-none');
                $(`.order-simple .order-simple__string-single-treknumber[trec=${orderfull}]`).parent().removeClass('order-simple__string-none');
                // $('.hide_quiz')
                $('#regForm').removeClass('hide_quiz');
            }else{
                $(`.order-simple`).append(`<div class="order-simple__string">к сожалению ваша посылка не найдена, проверьте корректность трек номера или введите запрос немного позднее</div>`)
            }

        });
    </script>
</div>
</div>