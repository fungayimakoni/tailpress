<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-white text-gray-900 antialiased' ); ?>>

<?php do_action( 'tailpress_site_before' ); ?>

<div id="page" class="min-h-screen flex flex-col">

	<?php do_action( 'tailpress_header' ); ?>

	<header class="bg-white border-b">
		<div class="mx-auto container px-4">
			<div class="flex justify-between items-center py-4">
				<!-- Logo -->
				<div class="flex items-center">
					<?php if ( has_custom_logo() ) { ?>
						<a href="<?php echo get_bloginfo( 'url' ); ?>" class="flex items-center">
							<?php the_custom_logo(); ?>
						</a>
					<?php } else { ?>
						<a href="<?php echo get_bloginfo( 'url' ); ?>" class="flex items-center">
							<span class="text-2xl font-bold">
								<span class="text-orange-500">tech</span><span class="text-gray-800">brain</span>
							</span>
						</a>
					<?php } ?>
				</div>

				<!-- Desktop Navigation -->
				<nav class="hidden lg:flex items-center gap-1">
					<?php
					wp_nav_menu(
						array(
							'theme_location'  => 'primary',
							'container'       => false,
							'menu_class'      => 'flex items-center gap-1',
							'walker'          => new Mega_Menu_Walker(),
							'fallback_cb'     => false,
						)
					);
					?>
					
					<!-- Support Link -->
					<a href="#" class="px-4 py-2 text-gray-700 hover:text-orange-500 font-medium transition-colors">Support</a>
					
					<!-- Contact Us Button -->
					<a href="#" class="ml-4 px-6 py-2 border-2 border-orange-500 text-orange-500 rounded-full hover:bg-orange-500 hover:text-white font-medium transition-all">Contact Us</a>
				</nav>

				<!-- Mobile Menu Toggle -->
				<div class="lg:hidden">
					<button aria-label="Toggle navigation" id="primary-menu-toggle" class="text-gray-700">
						<svg viewBox="0 0 20 20" class="w-6 h-6" fill="currentColor">
							<path d="M0,3 L20,3 L20,5 L0,5 L0,3 Z M0,9 L20,9 L20,11 L0,11 L0,9 Z M0,15 L20,15 L20,17 L0,17 L0,15 Z"></path>
						</svg>
					</button>
				</div>
			</div>
		</div>

		<!-- Mobile Menu -->
		<div id="mobile-menu" class="hidden lg:hidden bg-white border-t">
			<div class="container mx-auto px-4 py-4">
				<?php
				wp_nav_menu(
					array(
						'theme_location'  => 'primary',
						'container'       => false,
						'menu_class'      => 'space-y-2',
						'fallback_cb'     => false,
					)
				);
				?>
				<div class="pt-4 space-y-2">
					<a href="#" class="block py-2 text-gray-700 hover:text-orange-500">Support</a>
					<a href="#" class="block py-2 px-4 border border-orange-500 text-orange-500 rounded-full text-center hover:bg-orange-500 hover:text-white">Contact Us</a>
				</div>
			</div>
		</div>
	</header>

	<div id="content" class="site-content flex-grow">

		<!-- Start introduction -->
		<?php if ( is_front_page() ) : ?>
		
		<!-- End introduction -->
		<?php endif; ?>

		<?php do_action( 'tailpress_content_start' ); ?>

		<main>
