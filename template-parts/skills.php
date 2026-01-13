<?php
    $title = get_field('skills_title');
?>

<?php if (have_rows('skills')): ?>

    <section id="moje-dovednosti" class="skills u-bg-light">

        <div class="u-content-width skills__content">
            <?php if ($title): ?>
                <h2><?php echo esc_html($title); ?></h2>
            <?php endif; ?>

            <div class="skills__list">
                <?php while (have_rows('skills')): the_row(); ?>
                    <button type="button" class="skills__card">
                        <h3><?php the_sub_field('title'); ?></h3>
                        <p><?php the_sub_field('text'); ?></p>
                    </button>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
