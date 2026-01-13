<?php
    $title = get_field('projects_title');
    $text  = get_field('projects_text');
?>

<?php if (have_rows('projects')): ?>
    <section id="projekty" class="projects">
        <div class="u-content-width projects__content">

            <?php if ($title || $desc): ?>
                <div class="projects__text">
                    <?php if ($title): ?>
                        <h2><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <?php if ($text): ?>
                        <?php echo ($text); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="projects__container">
                <div class="projects__cards">

                    <?php while (have_rows('projects')): the_row(); ?>
                        <button type="button" class="projects__card">

                            <h3><?php the_sub_field('title'); ?></h3>
                            <p><?php the_sub_field('text'); ?></p>

                            <?php if (have_rows('roles')): ?>
                                <div class="projects__role">
                                    <h4>Moje role</h4>
                                    <ul>
                                        <?php while (have_rows('roles')): the_row(); ?>
                                            <li><?php the_sub_field('role_text'); ?></li>
                                        <?php endwhile; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <?php if ($tech = get_sub_field('technologies')): ?>
                                <div class="projects__technology">
                                    <p><?php echo esc_html($tech); ?></p>
                                </div>
                            <?php endif; ?>

                        </button>
                    <?php endwhile; ?>

                </div>
            </div>

        </div>
    </section>
<?php endif; ?>
