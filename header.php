<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Page loader — skip on 404 to avoid hiding error page
if ( ! is_404() ) {
	get_template_part( 'includes/loader' );
}
?>

<header class="site-header" id="siteHeader">
	<div class="site-header__inner container">

		<!-- Logo -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php
			$logo = dgs_get_option( 'site_logo' );
			if ( $logo ) :
			?>
				<img src="<?php echo esc_url( $logo['url'] ); ?>"
				     alt="<?php echo esc_attr( $logo['alt'] ?: get_bloginfo( 'name' ) ); ?>"
				     width="<?php echo esc_attr( $logo['width'] ); ?>"
				     height="<?php echo esc_attr( $logo['height'] ); ?>"
				     loading="eager">
			<?php else : ?>
				<span><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<!-- Primary Navigation -->
		<nav class="site-nav" id="siteNav" aria-label="<?php esc_attr_e( 'Primary Navigation', DGS_TEXTDOMAIN ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'walker'         => new DGS_Nav_Walker(),
			] );
			?>
		</nav>

		<!-- Language switcher (WPML) -->
		<?php
		$show_lang = dgs_get_option( 'show_language_switcher', true );
		if ( $show_lang && defined( 'ICL_LANGUAGE_CODE' ) ) :
		?>
		<div class="site-header__lang">
			<?php do_action( 'wpml_add_language_selector' ); ?>
		</div>
		<?php endif; ?>

		<!-- Mobile menu toggle -->
		<button class="site-header__menu-toggle" id="menuToggle"
		        aria-expanded="false"
		        aria-controls="siteNav"
		        aria-label="<?php esc_attr_e( 'Toggle menu', DGS_TEXTDOMAIN ); ?>">
			<span></span>
			<span></span>
			<span></span>
		</button>

	</div><!-- .site-header__inner -->
</header><!-- .site-header -->
