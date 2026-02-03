<?php
require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;


$tr = new GoogleTranslate('ru');
//
$tr->setTarget('en');


echo $tr->translate("Это первый тест и может быть второй");




// Функция для перевода текста (можно заменить на API Google Translate или DeepL)
function translate_text($text,$tr)
{
    if(gettype($text)=='string'){
        echo gettype($text);
        echo '<br> ';
        echo '<br> ';

//        $text=sanitize_text_field($text);
//        $nes='abc'.$text;
        $textTr=$tr->translate($text);

        echo $textTr;
        echo '<br> ';
        echo '<br> ';
        sleep(3);
        return $textTr;
    }else{
        echo 'не получилось';
    }
//    echo gettype($text);
//    echo '</br>';
//    $nes='abc'.$text;
//    return $nes;


// Простой маппинг русских слов на английские (дополните своими вариантами)
//    $dictionary = [
//        'Заголовок' => 'Title',
//        'Текст' => 'Text',
//        'Изображение' => 'Image',
//        'Дата' => 'Date',
//    ];
//
//    return strtr($text, $dictionary);
}

// Основная функция обработки
function translate_acf_fields($tr)
{
    global $wpdb;

// 1. Получаем все посты/записи, где есть ACF-поля



//            $posts = $wpdb->get_results("
//SELECT p.ID, p.post_type
//FROM {$wpdb->posts} p
//WHERE p.post_status = 'publish'
//");


    $posts = get_posts(['post_type' => 'news', 'numberposts' => -1]);


    if (empty($posts)) {
        echo "Нет записей для обработки.\n";
        return;
    }

// 2. Обрабатываем каждую запись
    foreach ($posts as $post) {
// Получаем все ACF-поля для записи
        $fields = get_field_objects($post->ID);

        if (!$fields) continue;

        foreach ($fields as $field_key => $field) {
            $value = $field['value'];

// Если значение - массив (например, repeater, group), обрабатываем рекурсивно
            if (is_array($value)) {
                $translated_value = array_map('translate_text', $value);
            } else {
                try{
                    $translated_value = translate_text($value,$tr);
                    echo '<br>';
                    echo '<br>';

                }catch (Exception $e){
                    echo 'PHP перехватил исключение: ',  $e->getMessage(), "\n";

                }

            }

// Обновляем поле, если значение изменилось
            if ($translated_value !== $value) {
//                update_field($field_key, $translated_value, $post->ID);
                echo "Обновлено поле '{$field['label']}' (ID записи: {$post->ID})\n";
            }
        }
    }

    echo "Готово! Данные ACF переведены.\n";
}

// Запускаем обработку
translate_acf_fields($tr);