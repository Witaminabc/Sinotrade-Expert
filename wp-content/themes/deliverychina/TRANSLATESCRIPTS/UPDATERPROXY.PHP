<?php
require 'D:\OSPanel\domains\sinotrade\vendor\autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;

// Настройки прокси (добавьте свои данные)
$proxyList = [
'http://user:pass@proxy1.example.com:3128',
'http://user:pass@proxy2.example.com:3128',
// Добавьте больше прокси при необходимости
];

// Инициализация переводчика с поддержкой прокси
function createTranslator() {
global $proxyList;

$tr = new GoogleTranslate('en', 'ru');

// Рандомный выбор прокси из списка
if (!empty($proxyList)) {
$randomProxy = $proxyList[array_rand($proxyList)];
$tr->setOptions([
'proxy' => [
'http'  => $randomProxy,
'https' => $randomProxy
]
]);
echo "Используется прокси: $randomProxy<br>";
}

return $tr;
}

$tr = createTranslator();

// Функция разбивки текста (без изменений)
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

// Функция перевода с обработкой прокси
function translate_long_text($text, $translator, $maxChunkLength = 400) {
if (!is_string($text) || empty(trim($text))) {
return $text;
}

$chunks = split_text($text, $maxChunkLength);
$translatedParts = [];
$long_string = strlen($text);
$massarr = [1, 2, 3, 0];

foreach ($chunks as $chunk) {
try {
sleep(array_rand($massarr));

// Создаем новый экземпляр переводчика с новым прокси для каждого запроса
$chunkTranslator = createTranslator();
$translated = $chunkTranslator->translate($chunk);

$translatedParts[] = $translated;
echo 'Успешно переведен фрагмент. Осталось символов: ' . ($long_string - 400) . '<br>';
$long_string = $long_string - 400;
} catch (Exception $e) {
$translatedParts[] = $chunk;
echo 'Ошибка перевода. Используем оригинал. Осталось символов: ' . $long_string . '<br>';
error_log("Translation error: " . $e->getMessage());

// При ошибке пробуем сменить прокси
$translator = createTranslator();
}
}

return implode(' ', $translatedParts);
}

// Остальные функции (translate_text, translate_acf_fields) остаются без изменений
// ...

// Запускаем обработку
translate_acf_fields($tr);