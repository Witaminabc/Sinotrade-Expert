<?php
//require __DIR__ . '/vendor/autoload.php';
//
//use Stichoza\GoogleTranslate\GoogleTranslate;
//
//
//$tr = new GoogleTranslate('ru');
//
//$tr->setTarget('en');
//
//echo $tr->translate('Привет как твои дела?');
//
//$posts = get_posts(['numberposts' => -1]);
//
//foreach ($posts as $post) {
//    $title = get_field('title', $post->ID);
//    $translated_title = $tr->translate($title);
//    echo $translated_title;
//}



$posts = get_posts(['post_type' => 'news', 'numberposts' => -1]);
foreach ($posts as $post) {
    $old_value = get_field('about_page_text', $post->ID);
    echo $old_value;
//    $new_value = translate_manually($old_value); // Ваша функция перевода
//    update_field('english_field', $new_value, $post->ID);
}




