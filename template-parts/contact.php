<?php
    $title = get_field('contact_title');
    $text = get_field('contact_text');
    $image = get_field('contact_image');
    $form = get_field('contact_form');
?>

<?php if ($title || $text): ?>
    <section id="kontakt" class="contact u-bg-light">
        <div class="u-content-width u-pb-0">

            <div class="contact__content">

                <div class="contact__text">
                    <?php if ($title): ?>
                        <h2><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>

                    <?php if ($text): ?>
                        <?php echo wp_kses_post($text); ?>
                    <?php endif; ?>
                </div>

                <div class="contact__container">
                                        
                    <?php if ($form): 
                      
                    echo wp_get_attachment_image(
                        $image['ID'],
                        'content_350',
                        false,
                        [
                            'class' => 'contact__picture',
                            'sizes' => '(max-width: 350px) 100vw, 350px',
                            'alt'   => esc_attr($image['alt']),
                            'loading' => 'lazy',
                            'decoding'=> 'async',
                        ]
                    );?>
                        
                        <div class="contact__form">
                            
                            <?php echo ($form); ?>
                           
                        </div>
                    <?php endif; ?>
                </div>	
            </div>

        </div>
    </section>
<?php endif; ?>