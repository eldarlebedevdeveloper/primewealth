<footer id="foooter" class="foooter">
    <div class="footer__container container-fluid">
        <div class="footer-top">
            <div class="footer-top__shadow-bg--pw-deep-indigo"></div>
            <div class="footer-top__shadow-bg--pw-magenta"></div>
            <div class="footer-top__container container">
                <h2>Join a new generation of investors</h2>
                <div class="footer__cta">
                    <a href="/" class="cta cta--white">
                        <h5>Create Account</h5>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom__container container">
                <div class="footer__logo">
                    <a href="/" class="logo">
                        <img src="<?php echo get_template_directory_uri() ?>/assets/images/logo_light.png" alt="" class="logo__image desk">
                        <img src="<?php echo get_template_directory_uri() ?>/assets/images/logo.png" alt="" class="logo__image tabl">
                    </a>
                </div>
                <div class="footer__navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-navigation',
                            'menu_id'        => 'footer-navigation',
                            'menu_class'     => 'footer-navigation',
                            'container'      => 'nav'
                        )
                    );
                    ?>
                </div>
                <div class="footer__text">
                    <h6>DISCLAIMER: Trading cryptocurrencies carries financial risk and may not be suitable for everyone.
                        Prime Wealth earnings mentioned are not guaranteed and will vary based on market conditions, personal investment and trading activity.
                        Only invest money you can afford to lose. Prime Wealth does not provide financial advice or guarantee specific results.
                        Independent financial advice is recommended before getting started.</h6>
                </div>
                <div class="footer__policy-navigation">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'policy-navigation',
                            'menu_id'        => 'policy-navigation',
                            'menu_class'     => 'policy-navigation',
                            'container'      => 'nav'
                        )
                    );
                    ?>
                </div>
                <div class="footer__copyright">
                    <h6>Prime Wealth</h6>
                    <h6>©2025 – All Rights Reserved</h6>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>