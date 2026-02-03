<?php
require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;

// Инициализация переводчика
$tr = new GoogleTranslate('en', 'ru'); // Целевой язык: английский, исходный: русский
set_time_limit(3000); // 5 минут
function split_text($text, $maxLength = 400)
{
    $result = [];
    $words = preg_split('/\s+/', $text);
    $currentChunk = '';

    foreach ($words as $word) {
        if (strlen($currentChunk) + strlen($word) + 1 > $maxLength) {
            $result[] = $currentChunk;
            $currentChunk = $word;
        } else {
            $currentChunk .= ($currentChunk === '' ? '' : ' ') . $word;
        }
    }

    if ($currentChunk !== '') {
        $result[] = $currentChunk;
    }

    return $result;
}

/**
 * Обрабатывает каждый фрагмент через переводчик и склеивает результат
 */


function translate_long_text($text, $translator, $maxChunkLength = 450)
{
    if (!is_string($text) || empty(trim($text))) {
        return $text;
    }
    $countRequest = 0;
//    $countRequest=0;
// Разбиваем текст на части
    $chunks = split_text($text, $maxChunkLength);
    $translatedParts = [];
    $long_string = strlen($text);
    $massarr = [1, 2, 3, 0, 5, 6];
    foreach ($chunks as $chunk) {
//        $countRequest=$countRequest++;
        $countRequest++;

        if ($countRequest == 30) {
            echo 'количество выховов равно :' . $countRequest;
//            sleep(30);
            $countRequest = 0;
            echo 'количество выховов равно  2:' . $countRequest;
            echo '</br>';
        }
        try {
            $pauza = array_rand($massarr);
//            sleep($pauza);
            echo 'делаю паузу на ' . $pauza;
            echo '</br>';

            $translated = $translator->translate($chunk);
            $translatedParts[] = $translated;
            echo 'ВОТ ТУТ ТО ВСЕ ПРОШЛО ГЛАДКО длина строки:' . ($long_string - 450);
            echo "</br>";
            $long_string = $long_string - 450;
        } catch (Exception $e) {
// В случае ошибки оставляем оригинальный фрагмент
            $translatedParts[] = $chunk;
            echo 'ВОТ ТУТ ТО И ПОЯВИЛАСЬ ОШИБКА длина строки:' . $long_string;
            error_log("Translation error: " . $e->getMessage());
        }
    }

// Склеиваем переведенные части
    return implode(' ', $translatedParts);
}

// Функция для перевода текста с обработкой ошибок
function hunkString($string)
{


//    $string = "This-is-a-long-string-that-has-some-random-text-with-hyphens!";
    $string_length = strlen($string);
    echo $string_length;
    switch ($string_length) {

        case ($string_length > 0 && $string_length < 400):
//            $parts = ceil($string_length / 2); // Break string into 2 parts
//            $str_chunks = chunk_split($string, $parts);
            echo 'возвращаю нормальную строку';
//            return $string;
            break;

        default:
            $parts = ceil($string_length / 400);
            echo 'возвращаю Длину кривой строки:' . $parts;
//            $str_chunks = chunk_split($string, $parts);
            $string = str_split($string, 400);
            break;

    }
    return $string;

//    $string_array = array_filter(explode(PHP_EOL, $str_chunks));


}

function translate_text($text, $translator)
{
    if (!is_string($text)) {
        return $text;
// Возвращаем исходное значение, если это не строка
    }

    try {
// Убираем HTML-теги перед переводом (Google Translate может их ломать)
//        $cleanText = sanitize_text_field($text);
        $cleanText = $text;

// Если текст пустой после очистки, возвращаем исходный
//        if (empty(trim(sanitize_text_field($cleanText)))) {
        if (empty($cleanText)) {

            return $text;
        }
        if (filter_var($text, FILTER_VALIDATE_URL)) {
            echo "</br>";
            echo "Да это урл";
            echo "</br>";
            return $text;
        }

// Переводим с задержкой (чтобы избежать бана от Google)
//        sleep(2);
//        $cleanText=hunkString($cleanText);
        echo 'длина строки Равно' . strlen($cleanText);
        echo "</br>";
        if (strlen($cleanText) > 20000) {
            echo "Сплю минуту и ПЕРЕВОЖУ ОЧЕНЬ ДЛИННУЮ СТРОКУ";
            echo "</br>";
            $translatedText = translate_long_text($cleanText, $translator);
            return $translatedText ?? $text;
        } elseif (strlen($cleanText) > 400) {
            echo "начинаю преобразовывать КОРОТКУЮ строку";
            echo "</br>";
            $translatedText = translate_long_text($cleanText, $translator);

            $translated = $translator->translate($cleanText);

            return $translated ?? $text;
        } else {
//            sleep(1);
            echo "начинаю преобразовывать ОЧЕНЬ КОРОТКУЮ строку";
            echo "</br>";
            $translated = $translator->translate($cleanText);
            return $translated ?? $text;
        }

//        if(is_array($translatedText)){
//            echo 'ды  это массив';
//            foreach ($cleanText as $cleanText_v){
////                sleep(2);
//                try {
//                    $translated.=  translate_text($cleanText_v, $translator);
//                }catch (Exception $e){
//                    echo "Что криво в рекурсии длинного текста ";
//                    error_log("Что криво в рекурсии длинного текста " . $e->getMessage());
//                    return $text; // Возвращаем исходный текст при ошибке
//                }
//
//            }
//            return $translated ?? $text;
//        }else{
//            $translated = $translator->translate($cleanText);
//            return $translated ?? $text;
//        }
    } catch (Exception $e) {
        error_log("Ошибка перевода: " . $e->getMessage());
        return $text; // Возвращаем исходный текст при ошибке
    }
}

// Основная функция обработки ACF-полей
function translate_acf_fields($translator)
{
    $posts = get_posts([
        'post_type' => 'page',
        'numberposts' => -1,
        'post_status' => 'publish'
    ]);

    if (empty($posts)) {
        echo "Нет записей для обработки.";
        return;
    }

    foreach ($posts as $post) {
        $fields = get_field_objects($post->ID);
        echo '</br>';
        echo 'делаю вот для этой страницы';
        echo '</br>';
        $post_id = $post->ID;
        $veryOldTitle = get_the_title($post->ID);
        echo $veryOldTitle;
        $new_title = $translator->translate($veryOldTitle);
        if (!empty($new_title)) {
            wp_update_post(array('ID' => $post_id, 'post_title' => $new_title));
            echo '</br>';
            echo 'Новый тайтл:' . $new_title;
            echo '</br>';
        }

        echo '</br>';
        echo 'делаю вот для этой страницы !!!!';
        echo '</br>';


//        return 'end';
        if (empty($fields)) continue;

        foreach ($fields as $field_key => $field) {
            $value = $field['value'];

// Пропускаем пустые значения
            if (empty($value)) continue;

// Обработка массивов (например, repeater, group)
            if (is_array($value)) {
                echo "Да это массив , слишком длинная строка";
                $translated_value = array_map(function ($item) use ($translator) {
                    return translate_text($item, $translator);
                }, $value);
            } else {
                $translated_value = translate_text($value, $translator);
            }

// Обновляем поле, если перевод успешен и отличается от оригинала
            if ($translated_value !== $value) {
                update_field($field_key, $translated_value, $post->ID);
                echo "Обновлено поле '{$field['label']}' (ID записи: {$post->ID})</br></br>";
            }
        }
    }

    echo "Готово! Данные ACF переведены.";
}

// Запускаем обработку
translate_acf_fields($tr);