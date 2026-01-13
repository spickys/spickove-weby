<?php get_header(); ?>

<div class="u-layout-grow">

    <main id="main" class="main">

        <section class="cover u-bg-light">

            <div class="u-content-width u-stack-center u-gap-l u-ta-center">

                <h1>
                    <?php echo esc_html( get_field('404_title', 'option') ?: '404 – Stránka nenalezena' ); ?>
                </h1>

                <p>
                    <?php echo esc_html( get_field('404_text', 'option') ?: 'Požadovaná stránka nebyla nalezena.' ); ?>
                </p>

                <?php 
					$button_link = get_field('404_button_link', 'option') ?: home_url('/');
                    $button_text = get_field('404_button_text', 'option');
                ?>

                <a href="<?php echo esc_url($button_link); ?>" class="button button--primary">
                    <?php echo esc_html($button_text ?: 'Zpět na úvod'); ?>
                </a>

            </div>

        </section>

    </main>

</div>

<?php get_footer(); ?>
