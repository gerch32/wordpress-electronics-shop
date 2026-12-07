<footer class="mt-5">
    <div class="container py-5">
        <div class="footer-up row gy-4 pb-5 border-bottom">
            <div class="col-12 col-lg-3">
                <div class="header-logo flex-shrink-0 mb-3">
                    <?php
                    $secondary_logo = get_theme_mod('secondary_logo');
                    if ($secondary_logo) : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="secondary-logo-link d-inline-flex align-items-center">
                            <img class="custom-logo" src="<?php echo esc_url($secondary_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                        </a>
                    <?php endif; ?>
                </div>

                <p class="footer-desc text-caption mb-4">
                    Техника и электроника, которая делает повседневное проще. 16 лет на рынке, 84 магазина по России.
                </p>

                <div class="d-flex align-items-center gap-2">
                    <a href="https://t.me" target="_blank" rel="noopener noreferrer" class="footer-social-btn">TG</a>
                    <a href="https://vk.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn">VK</a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn">YT</a>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <p class="text-caption fw-semibold mb-3">КАТАЛОГ</p>
                <?php if (has_nav_menu('catalog_footer')) : ?>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'catalog_footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu list-unstyled d-flex flex-column gap-2 m-0',
                        'depth'          => 1,
                    ));
                    ?>
                <?php endif; ?>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <p class="text-caption fw-semibold mb-3">ПОКУПАТЕЛЯМ</p>
                <?php if (has_nav_menu('customers_footer')) : ?>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'customers_footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu list-unstyled d-flex flex-column gap-2 m-0',
                        'depth'          => 1,
                    ));
                    ?>
                <?php endif; ?>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <p class="text-caption fw-semibold mb-3">КОМПАНИЯ</p>
                <?php if (has_nav_menu('company_footer')) : ?>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'company_footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu list-unstyled d-flex flex-column gap-2 m-0',
                        'depth'          => 1,
                    ));
                    ?>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6 col-lg-3 footer-menu">
                <p class="text-overline mb-3">КОНТАКТЫ</p>
                <ul class="list-unstyled d-flex flex-column gap-3 m-0">

                    <!-- Телефон -->
                    <li class="menu-item">
                        <?php
                        $footer_phone = get_theme_mod('catalog_phone_text', '8 800 555-35-35');
                        if ($footer_phone) : ?>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $footer_phone)); ?>" class="footer-phone text-white fw-semibold fs-5">
                                <?php echo esc_html($footer_phone); ?>
                            </a>
                        <?php endif; ?>
                    </li>

                    <!-- Режим работы (с переносом строки из админки!) -->
                    <li class="menu-item">
                        <?php
                        $text_daily_calfree = get_theme_mod('catalog_daily_callfree_text', "Ежедневно с 8:00 до 23:00\nЗвонок бесплатный");
                        if ($text_daily_calfree) : ?>
                            <p class="text-caption m-0"><?php echo nl2br(esc_html($text_daily_calfree)); ?></p>
                        <?php endif; ?>
                    </li>

                    <!-- Email -->
                    <li class="menu-item">
                        <?php
                        $email_footer = get_theme_mod('catalog_email_footer_text', 'help@volt.store');
                        if ($email_footer) : ?>
                            <a class="d-inline-flex align-items-center gap-2 text-caption" href="mailto:<?php echo esc_attr($email_footer); ?>">
                                <span class="flex-shrink-0 d-inline-flex"><?php echo catalog_icon('volt-icon-mail'); ?></span>
                                <span><?php echo esc_html($email_footer); ?></span>
                            </a>
                        <?php endif; ?>
                    </li>

                    <!-- Адрес -->
                    <li class="menu-item">
                        <?php
                        $adres_footer = get_theme_mod('catalog_adress_footer_text', 'Калининград, ул. Александра Невского, 14');
                        if ($adres_footer) : ?>
                            <p class="d-flex align-items-start gap-2 text-caption m-0">
                                <span class="flex-shrink-0 d-inline-flex mt-1"><?php echo catalog_icon('volt-icon-pin'); ?></span>
                                <span><?php echo esc_html($adres_footer); ?></span>
                            </p>
                        <?php endif ?>
                    </li>

                </ul>
            </div>

        </div>
        <div class="footer-buttom d-flex justify-content-between bd-highlight mb-2 gap-4">
            <div class="">1</div>
            <div class="">2</div>
        </div>
    </div>
</footer>
<?php wp_footer() ?>
</body>

</html>