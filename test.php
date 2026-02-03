<?php
//require 'googletranslatephp\src\GoogleTranslate.php';

require __DIR__ . '/vendor/autoload.php';

use Stichoza\GoogleTranslate\GoogleTranslate;
//use Stichoza\GoogleTranslate\TranslateClient;


$tr = new GoogleTranslate('ru'); // Translates into English

$tr->setTarget('en'); // Translate to Georgian


echo $tr->translate('Привет как твои дела?');

$posts = get_posts(['numberposts' => -1]);

foreach ($posts as $post) {
    $title = get_field('title', $post->ID);
    $translated_title = $tr->translate($title);
    echo $translated_title;
//    update_field('title', $translated_title, $post->ID);
}