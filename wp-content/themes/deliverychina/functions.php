<?php





/***
 * Disables Gutenberg (the new block editor in WordPress).
 *
 * @version 2.0
 */

did_action('plugins_loaded')
    ? Kama_Disable_Gutenberg::init()
    : add_action('plugins_loaded', [Kama_Disable_Gutenberg::class, 'init']);

final class Kama_Disable_Gutenberg
{

    public static function init()
    {
        add_filter('use_block_editor_for_post_type', '__return_false', 100);

        // disable <style id='global-styles-inline-css'>body{--wp--preset--color--black: #000000; ...
        // see wp_enqueue_global_styles()
        remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
        remove_action('wp_footer', 'wp_enqueue_global_styles', 1);

        remove_theme_support('core-block-patterns'); // WP 5.5

        // disable basic css styles for blocks
        // IMPORTANT! when widgets on blocks or something else will be released, this line will need to be commented out.
        remove_action('wp_enqueue_scripts', 'wp_common_block_scripts_and_styles');

        // don't do noneeded operations
        remove_filter('the_content', 'do_blocks', 9);
        remove_filter('widget_block_content', 'do_blocks', 9);

        add_action('admin_init', [__CLASS__, 'on_admin_init']);

        self::remove_gutenberg_hooks();
    }

    public static function on_admin_init()
    {
        // Move the Privacy Policy help notice back under the title field.
        remove_action('admin_notices', [WP_Privacy_Policy_Content::class, 'notice']);
        add_action('edit_form_after_title', [WP_Privacy_Policy_Content::class, 'notice']);
    }

    /**
     * Copy from Classic Editor plugin v1.6.3.
     * @see https://plugins.svn.wordpress.org/classic-editor/trunk/classic-editor.php
     */
    private static function remove_gutenberg_hooks($remove = 'all')
    {
        remove_action('admin_menu', 'gutenberg_menu');
        remove_action('admin_init', 'gutenberg_redirect_demo');

        if ($remove !== 'all') {
            return;
        }

        // Gutenberg 5.3+
        remove_action('wp_enqueue_scripts', 'gutenberg_register_scripts_and_styles');
        remove_action('admin_enqueue_scripts', 'gutenberg_register_scripts_and_styles');
        remove_action('admin_notices', 'gutenberg_wordpress_version_notice');
        remove_action('rest_api_init', 'gutenberg_register_rest_widget_updater_routes');
        remove_action('admin_print_styles', 'gutenberg_block_editor_admin_print_styles');
        remove_action('admin_print_scripts', 'gutenberg_block_editor_admin_print_scripts');
        remove_action('admin_print_footer_scripts', 'gutenberg_block_editor_admin_print_footer_scripts');
        remove_action('admin_footer', 'gutenberg_block_editor_admin_footer');
        remove_action('admin_enqueue_scripts', 'gutenberg_widgets_init');
        remove_action('admin_notices', 'gutenberg_build_files_notice');

        remove_filter('load_script_translation_file', 'gutenberg_override_translation_file');
        remove_filter('block_editor_settings', 'gutenberg_extend_block_editor_styles');
        remove_filter('default_content', 'gutenberg_default_demo_content');
        remove_filter('default_title', 'gutenberg_default_demo_title');
        remove_filter('block_editor_settings', 'gutenberg_legacy_widget_settings');
        remove_filter('rest_request_after_callbacks', 'gutenberg_filter_oembed_result');

        // Previously used, compat for older Gutenberg versions.
        remove_filter('wp_refresh_nonces', 'gutenberg_add_rest_nonce_to_heartbeat_response_headers');
        remove_filter('get_edit_post_link', 'gutenberg_revisions_link_to_editor');
        remove_filter('wp_prepare_revision_for_js', 'gutenberg_revisions_restore');

        remove_action('rest_api_init', 'gutenberg_register_rest_routes');
        remove_action('rest_api_init', 'gutenberg_add_taxonomy_visibility_field');
        remove_filter('registered_post_type', 'gutenberg_register_post_prepare_functions');

        remove_action('do_meta_boxes', 'gutenberg_meta_box_save');
        remove_action('submitpost_box', 'gutenberg_intercept_meta_box_render');
        remove_action('submitpage_box', 'gutenberg_intercept_meta_box_render');
        remove_action('edit_page_form', 'gutenberg_intercept_meta_box_render');
        remove_action('edit_form_advanced', 'gutenberg_intercept_meta_box_render');
        remove_filter('redirect_post_location', 'gutenberg_meta_box_save_redirect');
        remove_filter('filter_gutenberg_meta_boxes', 'gutenberg_filter_meta_boxes');

        remove_filter('body_class', 'gutenberg_add_responsive_body_class');
        remove_filter('admin_url', 'gutenberg_modify_add_new_button_url'); // old
        remove_action('admin_enqueue_scripts', 'gutenberg_check_if_classic_needs_warning_about_blocks');
        remove_filter('register_post_type_args', 'gutenberg_filter_post_type_labels');

        // phpcs:disable Squiz.PHP.CommentedOutCode.Found
        // Keep
        // remove_filter( 'wp_kses_allowed_html', 'gutenberg_kses_allowedtags', 10, 2 ); // not needed in 5.0
        // remove_filter( 'bulk_actions-edit-wp_block', 'gutenberg_block_bulk_actions' );
        // remove_filter( 'wp_insert_post_data', 'gutenberg_remove_wpcom_markdown_support' );
        // remove_filter( 'the_content', 'do_blocks', 9 );
        // remove_action( 'init', 'gutenberg_register_post_types' );

        // Continue to manage wpautop for posts that were edited in Gutenberg.
        // remove_filter( 'wp_editor_settings', 'gutenberg_disable_editor_settings_wpautop' );
        // remove_filter( 'the_content', 'gutenberg_wpautop', 8 );
        // phpcs:enable Squiz.PHP.CommentedOutCode.Found

    }

}


add_action( 'init', 'register_post_types' );

function register_post_types(){

    register_post_type( 'news', [
        'label'  => null,
        'labels' => [
            'name'               => 'Новости', // основное название для типа записи
            'singular_name'      => 'Новость', // название для одной записи этого типа
            'add_new'            => 'Добавить Новость', // для добавления новой записи
            'add_new_item'       => 'Добавление Новости', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование Новости', // для редактирования типа записи
            'new_item'           => 'Новая Новость', // текст новой записи
            'view_item'          => 'Смотреть Новость', // для просмотра записи этого типа.
            'search_items'       => 'Искать Новость', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Новости', // название меню
        ],
        'description'            => '',
        'public'                 => true,
        // 'publicly_queryable'  => null, // зависит от public
        // 'exclude_from_search' => null, // зависит от public
        // 'show_ui'             => null, // зависит от public
        // 'show_in_nav_menus'   => null, // зависит от public
        'show_in_menu'           => null, // показывать ли в меню админки
        // 'show_in_admin_bar'   => null, // зависит от show_in_menu
        'show_in_rest'        => null, // добавить в REST API. C WP 4.7
        'rest_base'           => null, // $post_type. C WP 4.7
        'menu_position'       => null,
        'menu_icon'           => null,
        //'capability_type'   => 'post',
        //'capabilities'      => 'post', // массив дополнительных прав для этого типа записи
        //'map_meta_cap'      => null, // Ставим true чтобы включить дефолтный обработчик специальных прав
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => false,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
    register_post_type( 'solutions', [
        'label'  => null,
        'labels' => [
            'name'               => 'Отраслевое решение', // основное название для типа записи
            'singular_name'      => 'Отраслевое решение', // название для одной записи этого типа
            'add_new'            => 'Добавить Отраслевое решение', // для добавления новой записи
            'add_new_item'       => 'Добавление Отраслевого решения', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование Отраслевого решения', // для редактирования типа записи
            'new_item'           => 'Новая Отраслевое решение', // текст новой записи
            'view_item'          => 'Смотреть Отраслевое решение', // для просмотра записи этого типа.
            'search_items'       => 'Искать Отраслевое решение', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Отраслевые решения', // название меню
        ],
        'description'            => '',
        'public'                 => true,
        // 'publicly_queryable'  => null, // зависит от public
        // 'exclude_from_search' => null, // зависит от public
        // 'show_ui'             => null, // зависит от public
        // 'show_in_nav_menus'   => null, // зависит от public
        'show_in_menu'           => null, // показывать ли в меню админки
        // 'show_in_admin_bar'   => null, // зависит от show_in_menu
        'show_in_rest'        => null, // добавить в REST API. C WP 4.7
        'rest_base'           => null, // $post_type. C WP 4.7
        'menu_position'       => null,
        'menu_icon'           => null,
        //'capability_type'   => 'post',
        //'capabilities'      => 'post', // массив дополнительных прав для этого типа записи
        //'map_meta_cap'      => null, // Ставим true чтобы включить дефолтный обработчик специальных прав
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => false,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
    register_post_type( 'keyses', [
        'label'  => null,
        'labels' => [
            'name'               => 'Кейс', // основное название для типа записи
            'singular_name'      => 'Кейс', // название для одной записи этого типа
            'add_new'            => 'Добавить Кейс', // для добавления новой записи
            'add_new_item'       => 'Добавление Кейса', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование Кейса', // для редактирования типа записи
            'new_item'           => 'Новый Кейс', // текст новой записи
            'view_item'          => 'Смотреть Кейс', // для просмотра записи этого типа.
            'search_items'       => 'Искать Кейс', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Кейсы', // название меню
        ],
        'description'            => '',
        'public'                 => true,
        // 'publicly_queryable'  => null, // зависит от public
        // 'exclude_from_search' => null, // зависит от public
        // 'show_ui'             => null, // зависит от public
        // 'show_in_nav_menus'   => null, // зависит от public
        'show_in_menu'           => null, // показывать ли в меню админки
        // 'show_in_admin_bar'   => null, // зависит от show_in_menu
        'show_in_rest'        => null, // добавить в REST API. C WP 4.7
        'rest_base'           => null, // $post_type. C WP 4.7
        'menu_position'       => null,
        'menu_icon'           => null,
        //'capability_type'   => 'post',
        //'capabilities'      => 'post', // массив дополнительных прав для этого типа записи
        //'map_meta_cap'      => null, // Ставим true чтобы включить дефолтный обработчик специальных прав
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => false,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
    register_post_type( 'articles', [
        'label'  => null,
        'labels' => [
            'name'               => 'Статьи', // основное название для типа записи
            'singular_name'      => 'Статья', // название для одной записи этого типа
            'add_new'            => 'Добавить Статью', // для добавления новой записи
            'add_new_item'       => 'Добавление Статьи', // заголовка у вновь создаваемой записи в админ-панели.
            'edit_item'          => 'Редактирование Статьи', // для редактирования типа записи
            'new_item'           => 'Новая Статья', // текст новой записи
            'view_item'          => 'Смотреть Статью', // для просмотра записи этого типа.
            'search_items'       => 'Искать Статью', // для поиска по этим типам записи
            'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
            'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
            'parent_item_colon'  => '', // для родителей (у древовидных типов)
            'menu_name'          => 'Статьи', // название меню
        ],
        'description'            => '',
        'public'                 => true,
        // 'publicly_queryable'  => null, // зависит от public
        // 'exclude_from_search' => null, // зависит от public
        // 'show_ui'             => null, // зависит от public
        // 'show_in_nav_menus'   => null, // зависит от public
        'show_in_menu'           => null, // показывать ли в меню админки
        // 'show_in_admin_bar'   => null, // зависит от show_in_menu
        'show_in_rest'        => null, // добавить в REST API. C WP 4.7
        'rest_base'           => null, // $post_type. C WP 4.7
        'menu_position'       => null,
        'menu_icon'           => null,
        //'capability_type'   => 'post',
        //'capabilities'      => 'post', // массив дополнительных прав для этого типа записи
        //'map_meta_cap'      => null, // Ставим true чтобы включить дефолтный обработчик специальных прав
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor' ], // 'title','editor','author','thumbnail','excerpt','trackbacks','custom-fields','comments','revisions','page-attributes','post-formats'
        'taxonomies'          => [],
        'has_archive'         => false,
        'rewrite'             => true,
        'query_var'           => true,
    ] );
}
add_filter('template_include', 'my_template_news');
function my_template_news( $template ) {
    # шаблон для архива произвольного типа "news"
    global $posts;
    if( is_post_type_archive('news') ){
        return get_stylesheet_directory() . '/template-parts/news/news-arhive-tpl.php';
    }
    # шаблон для страниц произвольного типа "news"
    global $post;
    if(isset($post->post_type) && $post->post_type == 'news' ){
        return get_stylesheet_directory() . '/template-parts/news/news-tpl.php';

//        return get_template_directory_uri()() . '/template-parts/news/news-tpl.php';
    }
    return $template;
}
add_filter('template_include', 'my_template_solutions');
function my_template_solutions( $template ) {
    # шаблон для архива произвольного типа "news"
    global $posts;
    if( is_post_type_archive('solutions') ){
        return get_stylesheet_directory() . '/template-parts/solutions/solutions-arhive-tpl.php';
    }
    # шаблон для страниц произвольного типа "news"
    global $post;
    if(isset($post->post_type) && $post->post_type == 'solutions' ){
        return get_stylesheet_directory() . '/template-parts/solutions/solutions-tpl.php';

//        return get_template_directory_uri()() . '/template-parts/news/news-tpl.php';
    }
    return $template;
}

add_filter('template_include', 'my_template_keyses');
function my_template_keyses( $template ) {
    # шаблон для архива произвольного типа "news"
    global $posts;
    if( is_post_type_archive('keyses') ){
        return get_stylesheet_directory() . '/template-parts/keyses/keyses-arhive-tpl.php';
    }
    # шаблон для страниц произвольного типа "news"
    global $post;
    if(isset($post->post_type) && $post->post_type == 'keyses' ){
        return get_stylesheet_directory() . '/template-parts/keyses/keyses-tpl.php';

//        return get_template_directory_uri()() . '/template-parts/news/news-tpl.php';
    }
    return $template;
}
add_filter('template_include', 'my_template_articles');
function my_template_articles( $template ) {
    # шаблон для архива произвольного типа "news"
    global $posts;
    if( is_post_type_archive('articles') ){
        return get_stylesheet_directory() . '/template-parts/articles/articles-archive-tpl.php';
    }
    # шаблон для страниц произвольного типа "news"
    global $post;
    if(isset($post->post_type) && $post->post_type == 'articles' ){
        return get_stylesheet_directory() . '/template-parts/articles/articles-tpl.php';

//        return get_template_directory_uri()() . '/template-parts/news/news-tpl.php';
    }
    return $template;
}


add_action( 'after_setup_theme', function(){
    register_nav_menus( [
        'header_menu' => 'Меню в шапке',
        'footer_menu' => 'Меню в подвале'
    ] );
} );





function dnln_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    $mimes['ico'] = 'image/ico+xml';
    return $mimes;
}
add_filter('upload_mimes', 'dnln_mime_types');

//add_action('wp_enqueue_scripts', 'load_specific_page_script');
//function load_specific_page_script() {
//    if (is_front_page()) { // где 123 - ID страницы
//        add_action('wp_enqueue_scripts', 'enqueue_my_ajax_script');
//    }
//}
add_action('wp_enqueue_scripts', 'enqueue_my_ajax_script');

function enqueue_my_ajax_script() {
    wp_enqueue_script('my-ajax-script', get_template_directory_uri(). '/js/quiz.js', array('jquery'), null, true);
    wp_localize_script('my-ajax-script', 'my_ajax_obj', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_my_ajax_script_survey');

function enqueue_my_ajax_script_survey() {
    wp_enqueue_script('my-ajax-script_survey', get_template_directory_uri(). '/js/survey.js', array('jquery'), null, true);
    wp_localize_script('my-ajax-script_survey', 'my_ajax_obj', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}


add_action('wp_ajax_my_ajax_action', 'my_ajax_callback');
add_action('wp_ajax_nopriv_my_ajax_action', 'my_ajax_callback');

function my_ajax_callback() {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {


        if (isset($_POST)) {
//            $some_data=json_decode($_POST['some_data']);
            $some_data=$_POST['some_data'];
            parse_str($some_data, $data);
            $delivery=$_POST['delivery'];

//            echo "Пользователь согласился с условиями.".$data;
            $some_data='';
            $some_data.="<p>Номер проверяемой доставки".' : '.$delivery."</p>";
            $quiz_main_delivery_quistion=get_field('quiz_main_delivery_quistion','options');
            $quiz_main_delivery_quistion_final=array();
                            foreach ($quiz_main_delivery_quistion as $quiz_main_delivery_quistion_k => $quiz_main_delivery_quistion_v) {
                                array_push($quiz_main_delivery_quistion_final,$quiz_main_delivery_quistion_v['text']);
                            }
            foreach ($data as $key_v => $val){

              if($key_v=='whatenjoy'){
                  $some_data.="<p>".get_field('quiz_main_delivery_enjoi','options').' : '.$val."</p>";
              }else if ($key_v=='howwecanhelp'){
                  $some_data.="<p>".get_field('quiz_main_delivery_help','options').' : '.$val."</p>";
              }else{
                  $numbers = preg_replace('/[^0-9]/', '', $key_v);

                  $some_data.="<p>".$quiz_main_delivery_quistion_final[$numbers].' : '.$val."</p>";


              }

            }

            $headers = array(
                'From: сайта https://sinotradeexpert.ru',
                'content-type: text/html'
            );

            wp_mail( get_field('quiz_main_delivery_email_for_send','options'), 'Отзыв пользователя', $some_data,$headers );
                $response = array(
                        'success' => true,
                        'data' => 'Данные получены успешно'
                         );

                 wp_send_json_success($response);
        }
    } else {
        echo "Данные не были отправлены методом POST.";
    }

}

wp_enqueue_script(
    "deliverychina-ajax-search",
    get_theme_file_uri("js/ajax-search.js"), array(), "", true
);
// ajax поиск по сайту
add_action("wp_ajax_nopriv_ajax_search", "ajax_search");
add_action("wp_ajax_ajax_search", "ajax_search");
function ajax_search()
{
    $args = array(
        "post_type" => "any", // Тип записи: post, page, кастомный тип записи
        "post_status" => "publish",
        "order" => "DESC",
        "orderby" => "date",
        "s" => $_POST["term"],
        "posts_per_page" => -1
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        while ($query->have_posts()) : $query->the_post();
            get_template_part("template-parts/loop-search-item");
        endwhile;
    } else {
        echo "Ничего не найдено";
    }
    exit;
}


add_action('wp_ajax_my_survey_action', 'my_ajax_survey');
add_action('wp_ajax_nopriv_my_survey_action', 'my_ajax_survey');
function my_ajax_survey()
{

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $headers = array(
            'From: сайта https://sinotradeexpert.ru',
            'content-type: text/html'
        );
        $survey_main_last=get_field('survey_main_last','options');
        $survey_main_last_final=array();

        $brandmainsurvey=array();
        $brandmainsurveyfinal=array();
        foreach ($survey_main_last as $survey_main_last_k => $survey_main_last_v) {
            array_push($survey_main_last_final,$survey_main_last_v['title']);

//            array_push($brandmainsurvey,$survey_main_last_v['brandmainsurvey']);


//                foreach ($survey_main_last_v['brandmainsurvey'] as $survey_main_last_vbr){
//                    $survey_main_last_vbr['name'];
//                }
//            array_push($brandmainsurvey,$survey_main_last_v['brandmainsurvey']);
        }

        $survey_data=$_POST['survey'];

        $survey_data=explode("&", $survey_data);

        $survey_data_name_index = preg_replace('/[^0-9]/', '', $survey_data[0]);
//index top
        $survey_main_last_final=$survey_main_last_final[$survey_data_name_index];


        array_shift($survey_data);
//        index brends for top
        foreach ($survey_data as $survey_data_v){
            preg_replace('/[^0-9]/', '', $survey_data_v);
        }


        if (isset($_POST)) {
            wp_mail( get_field('survey_main_last_email','options'), 'Опрос пользователя о брендах', $survey_main_last_final.str_replace('0=on&','</br>',$_POST['survey']),$headers );
            $response = array(
                'success' => true,
                'data' => 'Данные получены успешно'
            );

            wp_send_json_success($response);
        }else{
            echo "Данные не были отправлены";

        }
    }
}


add_action('wp_ajax_my_phone_action', 'my_ajax_phone');
add_action('wp_ajax_nopriv_my_phone_action', 'my_ajax_phone');

function my_ajax_phone()
{

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $headers = array(
            'From: сайта https://sinotradeexpert.ru',
            'content-type: text/html'
        );
        if (isset($_POST)) {
            wp_mail( get_field('survey_main_last_email','options'), 'Опрос пользователя после брендов, его номер', $_POST['survey'] ,$headers );
            $response = array(
                'success' => true,
                'data' => 'Данные получены успешно'
            );

            wp_send_json_success($response);
        }else{
            echo "Данные не были отправлены";

        }
    }
}


add_filter('request', 'remove_parameters_from_query');
function remove_parameters_from_query($query) {
    if (!is_admin()) {
        unset($query['utm_source']);
        unset($query['utm_medium']);
        // Добавьте другие параметры
    }
    return $query;
}


//require 'googletranslatephp\src\GoogleTranslate.php';
//
//use Stichoza\GoogleTranslate\GoogleTranslate;
//$tr = new GoogleTranslate();
// Translates into English

//D:\OSPanel\domains\sinotrade\google-translate-php-master\src\GoogleTranslate.php