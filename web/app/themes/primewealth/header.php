<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header id="header" class="header">
        <div class="header__container container">
            <div class="header__logo">
                <a href="/" class="logo">
                    <img src="<?php echo get_template_directory_uri() ?>/assets/images/logo.png" alt="" class="logo__image">
                </a>
            </div>
            <div class="header__desktop-elements">
                <div class="header__navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'header-navigation',
                            'menu_id'        => 'header-navigation',
                            'menu_class'     => 'header-navigation',
                            'container'      => 'nav'
                        )
                    );
                    ?>
                </div>
                <div class="header__language-switcher">
                    <nav class="language-switcher">
                        <ul class="language-switcher__list">
                            <li class="language-switcher__item current-lang">
                                <a href="/en/" class="language-switcher__link">
                                    <span class="language-switcher__current-lang-text">EN</span>
                                    <img src="<?php echo get_template_directory_uri() ?>/assets/images/arrow.png" alt="" class="language-switcher__arrow">
                                </a>
                                <ul class="language-switcher__dropdown">
                                    <li class="language-switcher__dropdown-item">
                                        <a href="/uk/" class="language-switcher__dropdown-link">UK</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="header__cta">
                    <a href="/" class="cta cta--transparent">
                        <h5>Create Account</h5>
                    </a>
                </div>
            </div>
            <button class="header__burger-toggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <div class="header__mobile-menu">
            <div class="header__mobile-menu-content">
                <div class="mobile-menu__navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'header-navigation',
                            'menu_id'        => 'mobile-header-navigation',
                            'menu_class'     => 'mobile-header-navigation',
                            'container'      => 'nav'
                        )
                    );
                    ?>
                </div>
                <hr class="mobile-menu__divider">
                <div class="mobile-menu__language-switcher">
                    <nav class="language-switcher">
                        <ul class="language-switcher__list">
                            <li class="language-switcher__item current-lang">
                                <a href="/en/" class="language-switcher__link">
                                    <span class="language-switcher__current-lang-text">EN</span>
                                    <img src="<?php echo get_template_directory_uri() ?>/assets/images/arrow.png" alt="" class="language-switcher__arrow">
                                </a>
                                <ul class="language-switcher__dropdown">
                                    <li class="language-switcher__dropdown-item">
                                        <a href="/uk/" class="language-switcher__dropdown-link">UK</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="mobile-menu__cta">
                    <a href="/" class="cta cta--mobile">
                        <h5>Create Account</h5>
                    </a>
                </div>
            </div>
        </div>
    </header>