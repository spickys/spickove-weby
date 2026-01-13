<!-- FOOTER --> 
<footer class="footer">
    <div class="footer__content">

        <div class="footer__container">
            <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">
                <?php echo esc_html( get_field('footer_privacy_text', 'option') ?: 'Zpracování osobních údajů' ); ?>
            </a>

            <p>
                <?php echo esc_html( get_field('footer_info', 'option') ); ?>
            </p>

            <p>
                <?php 
                    $ico = get_field('footer_ico', 'option');
                    if ($ico) {
                        echo 'IČO: ' . esc_html($ico);
                    }
                ?>
            </p>
        </div>

        <div class="footer__copy">
            <p>
                © 2022 – <?php echo date('Y'); ?> | 
                <?php echo esc_html( get_field('footer_copyright', 'option') ?: get_bloginfo('name') ); ?>
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
