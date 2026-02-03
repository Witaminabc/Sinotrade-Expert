<?php
require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;

// Инициализация переводчика
$tr = new GoogleTranslate('en', 'ru'); // Целевой язык: английский, исходный: русский

// Увеличиваем лимит времени выполнения (на всякий случай)
set_time_limit(300); // 5 минут

// Лог-файл для ошибок
$logFile = __DIR__ . '/translation_errors.log';

/**
 * Разбивает текст на части по словам, чтобы не разрывать предложения
 */
function split_text($text, $maxLength = 400) {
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
 * Переводит длинный текст с автоматическим разбиением и перезапуском при ошибках
 */
function translate_long_text($text, $translator, $maxChunkLength = 450) {
    if (!is_string($text) || empty(trim($text))) {
        return $text;
    }

    $chunks = split_text($text, $maxChunkLength);
    $translatedParts = [];
    $attempts = 0;
    $maxAttempts = 3; // Максимальное число попыток перевода одного фрагмента

    foreach ($chunks as $chunk) {
        $translated = null;
        $error = null;

        // Пытаемся перевести фрагмент (макс. $maxAttempts попыток)
        for ($attempts = 1; $attempts <= $maxAttempts; $attempts++) {
            try {
                // Задержка между запросами (чтобы Google не банил)
                sleep(rand(1, 3)); // Случайная пауза 1-3 сек

                $translated = $translator->translate($chunk);
                break; // Успешно перевели, выходим из цикла попыток
            } catch (Exception $e) {
                $error = $e->getMessage();
                error_log("Ошибка перевода (попытка $attempts): $error", 3, $logFile);

                // Если это последняя попытка, оставляем оригинал
                if ($attempts === $maxAttempts) {
                    $translated = $chunk;
                    break;
                }

                // Ждём перед повторной попыткой
                sleep(5);
            }
        }

        $translatedParts[] = $translated;
    }

    return implode(' ', $translatedParts);
}

/**
 * Основная функция перевода с обработкой ошибок
 */
function translate_text($text, $translator) {
    if (!is_string($text) || empty(trim($text))) {
        return $text;
    }

    // Если это URL, не переводим
    if (filter_var($text, FILTER_VALIDATE_URL)) {
        return $text;
    }

    // Очищаем текст от HTML-тегов
    $cleanText = strip_tags($text);

    // Если текст слишком длинный, разбиваем на части
    if (strlen($cleanText) > 400) {
        return translate_long_text($cleanText, $translator);
    }

    // Короткий текст переводим сразу
    try {
        sleep(1); // Задержка для Google API
        return $translator->translate($cleanText);
    } catch (Exception $e) {
        error_log("Ошибка перевода короткого текста: " . $e->getMessage(), 3, $logFile);
        return $text;
    }
}

/**
 * Переводит ACF-поля с возможностью перезапуска
 */
function translate_acf_fields($translator) {
    $posts = get_posts([
        'post_type' => 'articles',
        'numberposts' => -1,
        'post_status' => 'publish'
    ]);

    if (empty($posts)) {
        echo "Нет записей для обработки.";
        return;
    }

    // Логируем начало процесса
    error_log("=== Начало перевода ACF-полей ===", 3, $logFile);

    foreach ($posts as $post) {
        $fields = get_field_objects($post->ID);

        if (empty($fields)) continue;

        foreach ($fields as $field_key => $field) {
            $value = $field['value'];

            if (empty($value)) continue;

            // Если значение — массив (например, repeater), обрабатываем каждый элемент
            if (is_array($value)) {
                $translated_value = [];
                foreach ($value as $item) {
                    $translated_value[] = translate_text($item, $translator);
                }
            } else {
                $translated_value = translate_text($value, $translator);
            }

            // Обновляем поле, если перевод успешен
            if ($translated_value !== $value) {
                update_field($field_key, $translated_value, $post->ID);
                error_log("Обновлено поле '{$field['label']}' (ID записи: {$post->ID})", 3, $logFile);
            }
        }
    }

    error_log("=== Перевод завершён ===", 3, $logFile);
    echo "Готово! Данные ACF переведены. Лог ошибок: $logFile";
}

// Запускаем перевод с перезапуском при фатальных ошибках
try {
    translate_acf_fields($tr);
} catch (Exception $e) {
    error_log("ФАТАЛЬНАЯ ОШИБКА: " . $e->getMessage(), 3, $logFile);
    echo "Произошла ошибка. Проверьте лог: $logFile";
}