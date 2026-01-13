<?php
/* Template Name: Odesláno */
get_header();
?>

    <div class="u-layout-grow">
        <main id="main" class="main">				
			<section class="cover u-bg-light">

                <div class="u-content-width u-stack-center u-gap-l u-ta-center">

                    <?php if ($title = get_field('nadpis')): ?>
                        <h1><?php echo esc_html($title); ?></h1>
                    <?php endif; ?>

                    <?php if ($text = get_field('text')): ?>
                        <p><?php echo wp_kses_post($text); ?></p>
                    <?php endif; ?>

                    <?php if ($link_text = get_field('text_odkazu')): ?>
                        <a href="<?php echo esc_url( home_url('/') ); ?>"
                            class="button button--primary">
                            <?php echo esc_html($link_text); ?>
                        </a>
                    <?php endif; ?>

                </div>

            </section>
        </main>
    </div>

<?php get_footer(); ?>
