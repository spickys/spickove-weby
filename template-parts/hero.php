<?php
    $headline = get_field('hero_headline');
    $subheadline = get_field('hero_subheadline');
?>

<?php if ($headline): ?>
    <section class="cover u-bg-light">

        <div class="u-content-width">
            <div class="cover__content">

                <h1>
                    <?php echo ($headline); ?>
                </h1>

                <div class="buttons">
                    <a class="button button--primary" href="#projekty">Projekty</a>
                    <a class="button button--secondary" href="#kontakt">Kontakt</a>
                </div>

            </div>
        </div>
        
    </section>
<?php endif; ?>
