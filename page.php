<?php get_header(); ?>

<div class="u-layout-grow">
    <main id="main" class="main">
        <section class="text-page cover u-bg-light">
            <div class="text-page__content u-content-width u-stack-center u-gap-s">

                <h1 class="c-light"><?php the_title(); ?></h1>

                <div class="text-page__text">
                    <?php the_content(); ?>
                </div>

            </div>
        </section>
    </main>
</div>

<?php get_footer(); ?>
