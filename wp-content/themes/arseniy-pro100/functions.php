<?php
if (!defined('ABSPATH')) { exit; }

function arseniy_pro100_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array('primary' => __('Главное меню', 'arseniy-pro100')));
}
add_action('after_setup_theme', 'arseniy_pro100_setup');

function arseniy_pro100_assets() {
    wp_enqueue_style('arseniy-pro100-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('arseniy-pro100-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'arseniy_pro100_assets');

function arseniy_pro100_customize_register($wp_customize) {
    $wp_customize->add_section('arseniy_hero_section', array('title' => 'Главный экран — фото Арсения', 'priority' => 30));
    $wp_customize->add_setting('arseniy_hero_image', array('sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'arseniy_hero_image_control', array(
        'label' => 'Фотография Арсения для первого экрана',
        'section' => 'arseniy_hero_section',
        'settings' => 'arseniy_hero_image'
    )));
}
add_action('customize_register', 'arseniy_pro100_customize_register');

function arseniy_pro100_contact_form() {
    if (empty($_POST['arseniy_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['arseniy_nonce'])), 'arseniy_contact')) {
        wp_safe_redirect(add_query_arg('contact', 'error', wp_get_referer() ?: home_url('/')));
        exit;
    }
    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
    $consent = isset($_POST['consent']) && $_POST['consent'] === '1';
    if (!$name || !$phone || !$consent) {
        wp_safe_redirect(add_query_arg('contact', 'missing', wp_get_referer() ?: home_url('/')));
        exit;
    }
    $to = 'nedvizka99@gmail.com';
    $subject = 'Новая заявка с сайта Арсения PRO100';
    $body = "Имя: {$name}\nТелефон: {$phone}\nКомментарий: {$message}";
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    $sent = wp_mail($to, $subject, $body, $headers);
    wp_safe_redirect(add_query_arg('contact', $sent ? 'sent' : 'error', wp_get_referer() ?: home_url('/')));
    exit;
}
add_action('admin_post_nopriv_arseniy_contact', 'arseniy_pro100_contact_form');
add_action('admin_post_arseniy_contact', 'arseniy_pro100_contact_form');

function arseniy_pro100_register_content() {
    register_post_type('real_estate', array(
        'labels' => array('name' => 'Объекты', 'singular_name' => 'Объект недвижимости', 'add_new_item' => 'Добавить объект'),
        'public' => true, 'has_archive' => true, 'menu_icon' => 'dashicons-building',
        'supports' => array('title','editor','thumbnail','excerpt'),
        'rewrite' => array('slug' => 'objects'),
        'show_in_rest' => true
    ));
    register_post_type('service', array(
        'labels' => array('name' => 'Услуги', 'singular_name' => 'Услуга', 'add_new_item' => 'Добавить услугу'),
        'public' => true, 'has_archive' => true, 'menu_icon' => 'dashicons-clipboard',
        'supports' => array('title','editor','thumbnail','excerpt'),
        'rewrite' => array('slug' => 'services'),
        'show_in_rest' => true
    ));
    register_post_type('testimonial', array(
        'labels' => array('name' => 'Отзывы', 'singular_name' => 'Отзыв'),
        'public' => true, 'has_archive' => false, 'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title','editor','thumbnail'),
        'show_in_rest' => true
    ));
}
add_action('init', 'arseniy_pro100_register_content');
