<?php
require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;

// Увеличиваем лимит времени выполнения
set_time_limit(3000); // 50 минут

// Инициализация переводчика
$tr = new GoogleTranslate('en', 'ru'); // Целевой язык: английский, исходный: русский

// Лог-файл для ошибок
$logFile = __DIR__ . '/translation_errors.log';

/**
 * Разбивает текст на части по словам
 */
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
 * Асинхронный перевод массива текстов (4 потока)
 */
function async_translate(array $texts, GoogleTranslate $translator): array
{
    $results = [];

// Если передан только один элемент, преобразуем в массив
    if (!is_array($texts)) {
        $texts = [$texts];
    }

    try {
        foreach ($texts as $key => $text) {
            $results[$key] = $translator->translate($text);
        }
    } catch (Exception $e) {
        echo 'ЧТО ТО ПРОИЗОШЛО' . $e->getMessage();
//        error_log("Translation error: " . $e->getMessage(), 3, $logFile);
// Возвращаем оригинальные тексты при ошибке
        return $texts;
    }

    return $results;
}

/**
 * Переводит длинный текст с асинхронной обработкой чанков
 */
function translate_long_text($text, $translator, $maxChunkLength = 450)
{
    if (!is_string($text) || empty(trim($text))) {
        return $text;
    }

    $chunks = split_text($text, $maxChunkLength);
    $translatedParts = [];

// Разбиваем чанки на группы по 4 для асинхронной обработки
    $chunkGroups = array_chunk($chunks, 4);

    foreach ($chunkGroups as $group) {
        $translatedGroup = async_translate($group, $translator);
        $translatedParts = array_merge($translatedParts, $translatedGroup);
        sleep(1); // Задержка между группами
    }

    return implode(' ', $translatedParts);
}

/**
 * Основная функция перевода
 */
function translate_text($text, $translator)
{
    if (!is_string($text) || empty(trim($text))) {
        return $text;
    }

// Пропускаем URL
    if (filter_var($text, FILTER_VALIDATE_URL)) {
        return $text;
    }

//    $cleanText = strip_tags($text);
    $cleanText = $text;


// Выбираем стратегию перевода в зависимости от длины
    if (strlen($cleanText) > 20000) {
        echo "Обработка ОЧЕНЬ ДЛИННОЙ строки\n";
        return translate_long_text($cleanText, $translator);
    } elseif (strlen($cleanText) > 400) {
        echo "Обработка длинной строки\n";
        return translate_long_text($cleanText, $translator);
    } else {
        echo "Обработка короткой строки\n";
        try {
            return $translator->translate($cleanText);
        } catch (Exception $e) {
            echo 'ЧТО ТО ПРОИЗОШЛО' . $e->getMessage();
//            error_log("Short text error: " . $e->getMessage(), 3, $logFile);
            return $text;
        }
    }
}

/**
 * Асинхронная обработка ACF-полей
 */
function translate_acf_fields($translator)
{
    $posts = get_posts([
        'post_type' => 'solutions',
        'numberposts' => -1,
        'orderby' => 'title',
        'exclude' => 2,
//        'include' => '2,1430,1401,775',
//        'order' => 'ASC',
        'order' => 'DESC',

        'post_status' => 'publish'
    ]);

    if (empty($posts)) {
        echo "Нет записей для обработки.";
        return;
    }

// Обрабатываем по 4 поста одновременно
    $postGroups = array_chunk($posts, 4);

    foreach ($postGroups as $group) {
        $promises = [];

        foreach ($group as $post) {
            echo '</br>';
            echo "\nОбработка страницы: " . $post->ID . "\n";
            echo '</br>';
            echo "обработка страницы :" . get_the_title($post->ID);
            echo '</br>';

// Перевод заголовка
            try {
                $new_title = get_the_title($post->ID);
                if (strlen($new_title) > 10) {
                    $new_title = $translator->translate(get_the_title($post->ID));
                    if (!empty($new_title)) {
                        wp_update_post([
                            'ID' => $post->ID,
                            'post_title' => $new_title
                        ]);
                    }
                }
            } catch (Exception $e) {
                echo 'ЧТО ТО ПРОИЗОШЛО' . $e->getMessage();
//                error_log("Title translation error for post {$post->ID}: " . $e->getMessage(), 3, $logFile);
            }

// Обработка полей ACF
            $fields = get_field_objects($post->ID);
            if (empty($fields)) continue;

            foreach ($fields as $field_key => $field) {
                $value = $field['value'];
                if (empty($value)) continue;
                if (filter_var($field['value'], FILTER_VALIDATE_URL)) {
                    echo '</br>';
                    echo 'это просто ссылка' . $field['value'];
                    echo '</br>';
                } else {
                    if (is_array($value)) {
// Для массивов переводим каждый элемент
                        $translated_value = [];
                        foreach ($value as $item) {
                            if (is_string($item)) {
                                $translated_value[] = translate_text($item, $translator);
                            } else {
                                $translated_value[] = $item;
                            }
                        }
                        update_field($field_key, $translated_value, $post->ID);
                    } else {
// Для одиночных значений
                        if (is_string($value)) {
                            $translated_value = translate_text($value, $translator);
                            update_field($field_key, $translated_value, $post->ID);
                        }
                    }
                }
            }
        }

        sleep(2); // Задержка между группами
    }

    echo "Готово! Данные переведены.";
}

// Запуск
translate_acf_fields($tr);
?>