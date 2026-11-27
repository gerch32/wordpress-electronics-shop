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

<body>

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
                        <button class="topbar-city btn btn-link p-0 d-inline-flex align-items-center gap-1 text-decoration-none fw-medium border-0 shadow-none"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <span class="text-muted d-inline-flex"><?php echo catalog_icon('volt-icon-pin'); ?></span>
                            <span class="js-current-city"><?php echo esc_html($current_city); ?></span>
                            <span class="text-muted d-inline-flex"><?php echo catalog_icon('volt-icon-chevron-down'); ?></span>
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
                        <span>Доставка сегодня · бесплатно от 3 000 ₽</span>
                    </span>
                </div>

                <!-- Правая часть: ссылки и телефон -->
                <div class="topbar-end d-flex align-items-center gap-3">
                    <a href="#" class="topbar-link text-decoration-none d-none d-sm-inline">Магазины</a>
                    <a href="#" class="topbar-link text-decoration-none d-none d-sm-inline">Помощь</a>

                    <span class="vr opacity-25 d-none d-sm-inline"></span>

                    <a href="tel:88005553535" class="topbar-phone d-inline-flex align-items-center gap-2 text-decoration-none fw-semibold">
                        <span class="text-muted d-inline-flex"><?php echo catalog_icon('volt-icon-phone'); ?></span>
                        <span>8 800 555-35-35</span>
                    </a>
                </div>

            </div>

            <!-- нижняя -->
            <div class="header-main d-flex align-items-center gap-3">


                <div class="header-logo flex-shrink-0">
                    <?php the_custom_logo(); ?>
                </div>


                <button type="button" class="btn btn-catalog d-inline-flex align-items-center gap-2 flex-shrink-0">
                    <?php echo catalog_icon('volt-icon-grid'); ?>
                    <span>Каталог</span>
                    <?php echo catalog_icon('volt-icon-chevron-down'); ?>
                </button>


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
                    <a class="position-relative text-dark text-decoration-none p-1 d-inline-flex" href="#">
                        <?php echo catalog_icon('volt-icon-heart'); ?>
                    </a>
                    <a class="position-relative text-dark text-decoration-none p-1 d-inline-flex" href="#">
                        <?php echo catalog_icon('volt-icon-compare'); ?>
                    </a>
                    <a class="position-relative text-dark text-decoration-none p-1 d-inline-flex" href="#">
                        <?php echo catalog_icon('volt-icon-cart'); ?>
                    </a>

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