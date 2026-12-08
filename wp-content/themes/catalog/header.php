<?php
// header.php
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class('d-flex flex-column min-vh-100'); ?>>

    <header class="bg-white sticky-top">
        <div class="container">
            <!-- верхняя -->
            <div class="header-topbar d-flex justify-content-between align-items-center border-bottom gap-4">

                <!-- Левая часть: город и доставка -->
                <div class="topbar-start d-flex align-items-center gap-3">
                    <?php
                    // Список городов из wordpress
                    $cities_raw = get_theme_mod('catalog_cities_list', "Москва\nСанкт-Петербург\nКалининград\nКазань\nЕкатеринбург");
                    $cities = array_filter(array_map('trim', explode("\n", $cities_raw)));

                    // Определяем текущий город: из cookie пользователя или первый из списка
                    $default_city = !empty($cities) ? $cities[0] : 'Москва';
                    $current_city = isset($_COOKIE['selected_city']) ? sanitize_text_field(wp_unslash($_COOKIE['selected_city'])) : $default_city;

                    // Если сохранённый в cookie город удалили в админке — сбрасываем на первый из списка
                    if (!in_array($current_city, $cities, true)) {
                        $current_city = $default_city;
                    }
                    ?>

                    <div class="dropdown">
                        <button class="text-muted topbar-city btn btn-link p-0 d-inline-flex align-items-center gap-1 text-decoration-none fw-medium border-0 shadow-none"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <span class="d-inline-flex"><?php echo catalog_icon('volt-icon-pin'); ?></span>
                            <span class="js-current-city"><?php echo esc_html($current_city); ?></span>
                            <span class="d-inline-flex"><?php echo catalog_icon('volt-icon-chevron-down'); ?></span>
                        </button>

                        <ul class="dropdown-menu shadow-sm border-0 rounded-3 mt-2">
                            <?php foreach ($cities as $city) : ?>
                                <li>
                                    <button class="dropdown-item <?php echo ($city === $current_city) ? 'active' : ''; ?>"
                                        type="button"
                                        data-city="<?php echo esc_attr($city); ?>">
                                        <?php echo esc_html($city); ?>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <span class="d-none d-md-inline-flex align-items-center gap-2 text-muted">
                        <span class="status-dot"></span>
                        <?php
                        $delivery_header = get_theme_mod('catalog_header_delivery_text', 'Доставка сегодня · бесплатно от 3 000 ₽');
                        if ($delivery_header) : ?>
                            <span><?php echo esc_html($delivery_header) ?></span>
                        <?php endif ?>
                    </span>
                </div>

                <!-- Правая часть ссылки и телефон -->
                <div class="topbar-end d-flex align-items-center gap-3">
                    <?php if (has_nav_menu('topbar_menu')) : ?>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'topbar_menu',
                            'container'      => false,
                            'menu_class'     => 'topbar-menu list-unstyled d-none d-sm-flex align-items-center gap-3 m-0',
                            'depth'          => 1,
                        ));
                        ?>
                        <span class="vr opacity-25 d-none d-sm-inline"></span>
                    <?php endif; ?>

                    <?php
                    $header_phone = get_theme_mod('catalog_header_phone_text', '8 800 555-35-35');
                    if ($header_phone) : ?>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $header_phone)); ?>" class="topbar-phone d-inline-flex align-items-center gap-2 text-decoration-none fw-semibold">
                            <span class="d-inline-flex"><?php echo catalog_icon('volt-icon-phone'); ?></span>
                            <span><?php echo esc_html($header_phone) ?></span>
                        </a>
                    <?php endif ?>
                </div>

            </div>

            <!-- нижняя -->
            <div class="header-main d-flex align-items-center gap-3 position-relative">


                <div class="header-logo flex-shrink-0">
                    <?php the_custom_logo(); ?>
                </div>


                <!-- обертка bootstrap -->
                <div class="dropdown position-static flex-shrink-0">

                    <!-- кнопка с data-bs-toggle="dropdown" -->
                    <button type="button"
                        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <?php echo catalog_icon('volt-icon-grid'); ?>
                        <span>Каталог</span>
                        <span class="catalog-chevron d-inline-flex"><?php echo catalog_icon('volt-icon-chevron-down'); ?></span>
                    </button>

                    <!-- Выпадающее окно с категориями woocommerce -->
                    <div class="dropdown-menu catalog-megamenu w-100 border-0 p-4 mt-2">
                        <div class="row g-3">
                            <?php
                            // Получаем категории товаров из WooCommerce
                            $categories = get_terms(array(
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => false,
                                'parent'     => 0,
                                'number'     => 6,
                                'exclude'    => array(get_option('default_product_cat')),
                            ));

                            // присваиваем каждой категории иконку и конкретный цвет 
                            $cat_styles = array(
                                'smartphones' => array('icon' => 'volt-cat-phone',  'theme' => 'is-mint'),
                                'laptops'     => array('icon' => 'volt-cat-laptop', 'theme' => 'is-blue'),
                                'tv-audio'    => array('icon' => 'volt-cat-tv',     'theme' => 'is-coral'),
                                'appliances'  => array('icon' => 'volt-cat-home',   'theme' => 'is-mint'),
                                'components'  => array('icon' => 'volt-cat-chip',   'theme' => 'is-blue'),
                                'smart-home'  => array('icon' => 'volt-icon-spark', 'theme' => 'is-coral'),
                            );

                            if (!empty($categories) && !is_wp_error($categories)) :
                                foreach ($categories as $cat) :
                                    // ищем иконку и цвет по ярлыку текущей категории (если не нашли — ставим запасную)
                                    $style = isset($cat_styles[$cat->slug])
                                        ? $cat_styles[$cat->slug]
                                        : array('icon' => 'volt-icon-grid', 'theme' => 'is-mint');
                            ?>
                                    <div class="col-12 col-md-6">
                                        <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="catalog-cat-item d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none">
                                            <span class="catalog-cat-icon <?php echo esc_attr($style['theme']); ?> flex-shrink-0">
                                                <?php echo catalog_icon($style['icon']); ?>
                                            </span>
                                            <div>
                                                <div class="catalog-cat-title fw-semibold"><?php echo esc_html($cat->name); ?></div>
                                                <div class="catalog-cat-count text-muted"><?php echo (int) $cat->count; ?> товаров</div>
                                            </div>
                                        </a>
                                    </div>
                                <?php
                                endforeach;
                            else :
                                ?>
                                <div class="col-12 text-muted small">
                                    Категорий пока нет, давайте поищем в другом месте?
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>


                </div>

                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="header-search d-none d-md-flex align-items-center flex-grow-1">
                    <div class="search-box d-flex align-items-center flex-grow-1">
                        <span class="text-muted d-inline-flex flex-shrink-0">
                            <?php echo catalog_icon('volt-icon-search'); ?>
                        </span>
                        <input class="form-control border-0 bg-transparent shadow-none" type="search" name="s" placeholder="Поиск по товарам и категориям">
                    </div>
                    <button type="submit" class="btn btn-primary btn-search flex-shrink-0">Найти</button>
                </form>


                <div class="header-action d-flex align-items-center gap-3 flex-shrink-0 ms-auto ms-md-0">
                    <button class="btn text-muted btn-header-action position-relative p-1 d-inline-flex"><?php echo catalog_icon('volt-icon-heart'); ?></button>
                    <button class="btn text-muted btn-header-action position-relative p-1 d-inline-flex"><?php echo catalog_icon('volt-icon-compare'); ?></button>
                    <button class="btn text-muted btn-header-action position-relative p-1 d-inline-flex"><?php echo catalog_icon('volt-icon-cart'); ?></button>

                    <span class="vr opacity-25 my-2"></span>

                    <a href="#" class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark fw-medium">
                        <span class="user-avatar-circle">
                            <?php echo catalog_icon('volt-icon-user'); ?>
                        </span>
                        <span class="d-none d-lg-inline">Войти</span>
                    </a>
                </div>

            </div>
        </div>
    </header>