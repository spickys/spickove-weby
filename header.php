<!DOCTYPE html>
<html <?php language_attributes() ?>>

<head>
	<meta charset="<?php bloginfo('charset') ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>

</head>
<body <?php body_class();?>>
	<a href="#main" class="skip-link">Přeskočit na obsah</a>

	<!-- HEADER -->
	<header class="header"> 

		<nav aria-label="Hlavní navigace">
			<a href="<?php echo esc_url( home_url('/') ); ?>" class="header__logo">
				<img src="<?php bloginfo('template_url'); ?>/images/header/logo.svg" alt="Špičkové weby">
			</a>

			<button class="header__burger" type="button" aria-expanded="false" aria-controls="header-menu" aria-label="Otevřít menu" >
				<span></span>
				<span></span>
				<span></span>
			</button>

			<?php wp_nav_menu( array( 
				'theme_location' => 'header-menu',
				'menu_class' => 'header__menu',
				'menu_id'    => 'header-menu',
				'container' => false,				
			) ); ?>

		</nav>
	</header>