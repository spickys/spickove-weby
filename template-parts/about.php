<?php
    $title = get_field('about_title');
    $text = get_field('about_text');
    $image = get_field('about_image');
?>

<?php if ($title || $text): ?>
    <section id="o-mne" class="about">
        <div class="u-content-width u-pb-0">

            <div class="about__content">
                <div class="about__text">
                    <?php if ($title): ?>
                        <h2><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <?php if ($text): ?>
                        <p><?php echo wp_kses_post($text); ?></p>
                    <?php endif; ?>

                    <a class="button button--primary" href="#kontakt">Kontakt</a>
                </div>

                <?php if ($image): 
                  
                    echo wp_get_attachment_image(
                        $image['ID'],
                        'content_600',
                        false,
                        [
                            'class' => 'about__picture',
                            'sizes' => '(max-width: 600px) 100vw, 600px',
                            'alt'   => esc_attr($image['alt']),
                            'loading'        => 'eager',
                            'fetchpriority'  => 'high',
                            'decoding'       => 'async',
                        ]
                    );
                
                endif; ?>
            </div>

        </div>
    </section>
<?php endif; ?>
