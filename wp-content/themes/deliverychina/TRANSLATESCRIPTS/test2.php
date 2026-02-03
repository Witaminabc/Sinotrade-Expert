<?php
// Подключаем WordPress-окружение (если запускаете отдельным файлом)

require_once(dirname(__FILE__) . '/wp-load.php');

// Функция для перевода текста (можно заменить на API Google Translate или DeepL)
function translate_text($text)
{
// Простой маппинг русских слов на английские (дополните своими вариантами)
    $dictionary = [
        'Заголовок' => 'Title',
        'Текст' => 'Text',
        'Изображение' => 'Image',
        'Дата' => 'Date',
// ... добавьте другие нужные пары
    ];

    return strtr($text, $dictionary); // Замена по словарю
}

// Основная функция обработки
function translate_acf_fields()
{
    global $wpdb;

// 1. Получаем все посты/записи, где есть ACF-поля
    $posts = $wpdb->get_results("
SELECT p.ID, p.post_type
FROM {$wpdb->posts} p
WHERE p.post_status = 'publish'
");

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
                $translated_value = translate_text($value);
            }

// Обновляем поле, если значение изменилось
            if ($translated_value !== $value) {
                update_field($field_key, $translated_value, $post->ID);
                echo "Обновлено поле '{$field['label']}' (ID записи: {$post->ID})\n";
            }
        }
    }

    echo "Готово! Данные ACF переведены.\n";
}

// Запускаем обработку
translate_acf_fields();