<?php
// functions.php
if (!defined('ABSPATH')) {
    exit; // защита от прямого открытия файла
}

function catalog_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', array(
        'height' => 40,
        'width' => 160,
        'flex-height' => true,
        'flex-width' => true,
    ));

    register_nav_menus(array(
        'topbar_menu' => ('Магазины, помощь'),
        'catalog_menu' => ('Выпадающее меню каталог'),
        'catalog_footer' => ('Каталог в подвале'),
        'customers_footer' => ('Покупателям в подвале'),
        'company_footer' => ('Компания в подвале')
    ));

    // поддержка woocommerce и галлереии товаров
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'catalog_theme_setup');

// добавление бутсртап стилей и собственных
function catalog_assets_bootstrap()
{
    // бутстарап стили
    wp_enqueue_style(
        'bootstrap-css',
        get_template_directory_uri() . '/assets/bootstrap/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );
    // собственные стили
    wp_enqueue_style(
        'catalog-main-style',
        get_stylesheet_uri(),
        array('bootstrap-css'),
        filemtime(get_stylesheet_directory() . '/style.css')
    );
    // бутстарп js
    wp_enqueue_script(
        'bootstrap-js',
        get_template_directory_uri() . '/assets/bootstrap/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );
    wp_enqueue_script(
        'catalog-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array('bootstrap-js'),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'catalog_assets_bootstrap');

// Функция для быстрого вывода SVG-иконки из папки assets/icons/
function catalog_icon($name, $class = '')
{
    $path = get_template_directory() . '/assets/icons/' . $name . '.svg';

    if (file_exists($path)) {
        $svg = file_get_contents($path);

        // Автоматически переводим все цвета обводки и заливки (кроме none) в currentColor
        $svg = preg_replace('/(stroke|fill)="(?!none)[^"]*"/i', '$1="currentColor"', $svg);

        if ($class) {
            $svg = str_replace('<svg', '<svg class="' . esc_attr($class) . '"', $svg);
        }
        return $svg;
    }

    return '';
}
// вывод svg слайдов
function catalog_slid($name, $class = '')
{
    $path = get_template_directory() . '/assets/sliders/' . $name . '.svg';

    if (file_exists($path)) {
        $svg = file_get_contents($path);

        if ($class) {
            $svg = str_replace('<svg', '<svg class="' . esc_attr($class) . '"', $svg);
        }
        return $svg;
    }

    return '';
}
/* ==========================================================================
    ХУКИ ДЛЯ ДОБАВЛЕНИЯ ЭЛЕМЕНТОВ В АДМИНКУ И РЕДАКТИРОВАНИЯ ЭЛЕМЕНТОВ ШАПКА, ПОДВАЛ
   ========================================================================== */

// добавление выбора города
function catalog_customize_cities($wp_customize)
{
    // секция добавить город
    $wp_customize->add_section('catalog_header_settings', array(
        'title'    => 'Города в шапке',
        'priority' => 30,
    ));

    // Настройка со списком городов по умолчанию
    $wp_customize->add_setting('catalog_cities_list', array(
        'default'           => "Москва\nСанкт-Петербург\nКалининград\nКазань\nЕкатеринбург",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    // Текстовое поле (каждый город с новой строки)
    $wp_customize->add_control('catalog_cities_list', array(
        'label'       => 'Список городов (каждый с новой строки)',
        'description' => 'Первый город в списке будет выбран по умолчанию.',
        'section'     => 'catalog_header_settings',
        'type'        => 'textarea',
    ));
}
add_action('customize_register', 'catalog_customize_cities');

// ШАПКА
function catalog_customize_header($wp_customize)
{
    $wp_customize->add_section('catalog_header_settings', array(
        'title'    => 'Текст в шапке',
        'priority' => 30
    ));


    // номер телефона
    $wp_customize->add_setting('catalog_header_phone_text', array(
        'default'           => '8 800 555-35-35',
        'sanitzie_callback' => 'sanitize_text_field',
    ));
    // добавляем поле в админку
    $wp_customize->add_control('catalog_header_phone_text', array(
        'label'   => 'Номер телефона в шапке и подвале',
        'section' => 'catalog_header_settings',
        'type'    => 'phone',
    ));


    // доставка
    $wp_customize->add_setting('catalog_header_delivery_text', array(
        'default' => 'Доставка сегодня · бесплатно от 3 000 ₽',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('catalog_header_delivery_text', array(
        'label' => 'Текст про доставку',
        'section' => 'catalog_header_settings',
        'type' => 'text'
    ));
}
add_action('customize_register', 'catalog_customize_header');

// ПОДВАЛ
function catalog_customize_footer($wp_customize)
{
    // ЛОГОТИП
    // регистрация настройки второго логотипа
    $wp_customize->add_setting('secondary_logo', array(
        'sanitaze_callback' => 'esc_url_raw',
    ));
    // добавляем поле в админке для второго логотипа
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'secondary_logo', array(
        'label' => 'Логотип в подвале',
        'section' => 'title_tagline',
        'settings' => 'secondary_logo',
        'priority' => 9,
    )));



    // ПОДВАЛ ТЕКСТ, ССЫЛКИ
    $wp_customize->add_section('catalog_footer_settings', array(
        'title'    => 'Текст, ссылки в подвале',
        'priority' => 30
    ));


    // текст под логотипом
    $wp_customize->add_setting('catalog_under_logo_text', array(
        'default'           => "Техника и электроника, которая делает\nповседневное проще. 16 лет на рынке, 84\nмагазина по России. ",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('catalog_under_logo_text', array(
        'label'   => 'Текст под логотипом в подвале',
        'section' => 'catalog_footer_settings',
        'type'    => 'text'
    ));


    // ссылки, текст у соц сетей
    // tg
    $wp_customize->add_setting('catalog_footer_tg', array(
        'default' => 'https://t.me',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('catalog_footer_tg', array(
        'label' => 'Ссылка на tg',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));
    // vk
    $wp_customize->add_setting('catalog_footer_vk', array(
        'default' => 'https://vk.com',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('catalog_footer_vk', array(
        'label' => 'Ссылка на vk',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));
    // yt
    $wp_customize->add_setting('catalog_footer_yt', array(
        'default' => 'https://youtube.com',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('catalog_footer_yt', array(
        'label' => 'Ссылка на yt',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));


    // график работы, звонок
    $wp_customize->add_setting('catalog_daily_callfree_text', array(
        'default'           => "Ежедневно с 8:00 до 23:00\nЗвонок бесплатный",
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('catalog_daily_callfree_text', array(
        'label'   => 'Текст под телефоном в подвале',
        'section' => 'catalog_footer_settings',
        'type'    => 'text'
    ));


    // email
    $wp_customize->add_setting('catalog_email_footer_text', array(
        'default' => 'help@volt.store',
        'sanitaze_callback' => 'sanitaze_text_field'
    ));
    $wp_customize->add_control('catalog_email_footer_text', array(
        'label' => 'Почта в подвале',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));


    // адрес
    $wp_customize->add_setting('catalog_adress_footer_text', array(
        'default' => 'Калининград, ул. Александра Невского 14',
        'sanitaze_callback' => 'sanitaze_text_field'
    ));
    $wp_customize->add_control('catalog_adress_footer_text', array(
        'label' => 'Адрес в подвале',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));


    // копирайт
    $wp_customize->add_setting('catalog_footer_copyright', array(
        'default' => '© 2026 «ВОЛЬТ».',
        'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('catalog_footer_copyright', array(
        'label' => 'Текст копирайта',
        'section' => 'catalog_footer_settings',
        'type' => 'text'
    ));
}
add_action('customize_register', 'catalog_customize_footer');
