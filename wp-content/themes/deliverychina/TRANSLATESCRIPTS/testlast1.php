<?php

require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;


$tr = new GoogleTranslate('ru');
//
$tr->setTarget('en');
//
//
//        echo $tr->translate('Привет как твои дела?');

function RemoveSpecialChar($str) {
    $res = str_replace(array('\'', '"', ',' , ';', '<', '>' ), ' ', $str);
    return $res;
}

// Заданная строка

// Вызов функции
//        $str1 = RemoveSpecialChar($str);





$posts = get_posts(['post_type' => 'news', 'numberposts' => -1]);
foreach ($posts as $post) {
    $old_value = get_field('about_page_title', $post->ID);

    $old_value=sanitize_text_field($old_value);
    try {
        echo $tr->translate($old_value);
        echo '</br>';
        echo '</br>';
        echo '</br>';
    } catch (Exception $e) {
        echo 'PHP перехватил исключение: ',  $e->getMessage(), "\n";
    }

//            if($old_value){
//                sleep(2);
//
//                echo $tr->translate($old_value);
//                sleep(2);
//                echo '</br>';
//                echo '</br>';
//
//                echo '</br>';
//            }else{
//                echo 'no text';
//            }


//            echo $old_value;
//    $new_value = translate_manually($old_value); // Ваша функция перевода
//    update_field('english_field', $new_value, $post->ID);
}