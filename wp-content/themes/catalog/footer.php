<footer class="mt-16">
    <div class="container py-5">
        <div class="footer-up border-bottom grid row row-cols-1 row-cols-sm-2 row-cols-lg-5">
            <div class="col gap-1">
                <div class="header-logo flex-shrink-0">
                    <?php
                    $secondary_logo = get_theme_mod('secondary_logo');
                    if ($secondary_logo) : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="secondary-logo-link">
                            <img class="custom-logo" src="<?php echo esc_url($secondary_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                        </a>
                    <?php endif; ?>
                </div>
                <p class="text-caption my-2">Техника и электроника, которая делает повседневное проще. 16 лет на рынке, 84 магазина по России.</p>
                <p class="text-caption">TG VK YT</p>
            </div>
            <div class="col">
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
            <div class="col">
                <p class="text-caption fw-semibold mb-3">ПОКУПАТЕЛЯМ</p>
            </div>
            <div class="col">
                <p class="text-caption fw-semibold mb-3">КОМПАНИЯ</p>
            </div>
            <div class="col">
                <p class="text-caption fw-semibold mb-3">КОНТАКТЫ</p>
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