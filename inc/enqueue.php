<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {

	$ver = DGS_VERSION;
	$uri = DGS_ASSETS_URI;
	$dir = DGS_ASSETS_DIR;

	// ── Vendor CSS from CDN ───────────────────────────────────────────────────
	// Swiper
	wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11.0.0' );
	// Fancybox (only if used — remove otherwise)
	// wp_enqueue_style( 'fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css', [], '5.0.0' );

	// ── Theme CSS — split strategy ────────────────────────────────────────────
	// Homepage gets its own bundle; all other pages share custom.min.css.
	// RTL variants are enqueued automatically when WPML is in Arabic/RTL mode.
	$is_rtl  = is_rtl();
	$is_home = is_front_page();

	if ( $is_home ) {
		$home_css = $is_rtl ? '/css/home-rtl.min.css' : '/css/home.min.css';
		if ( file_exists( $dir . $home_css ) ) {
			wp_enqueue_style( 'dgs-home', $uri . $home_css, [ 'swiper' ], $ver );
		}
	} else {
		$inner_css = $is_rtl ? '/css/custom-rtl.min.css' : '/css/custom.min.css';
		if ( file_exists( $dir . $inner_css ) ) {
			wp_enqueue_style( 'dgs-custom', $uri . $inner_css, [ 'swiper' ], $ver );
		}
	}

	// ── Vendor JS from CDN ────────────────────────────────────────────────────
	wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11.0.0', true );
	// Fancybox (remove if unused)
	// wp_enqueue_script( 'fancybox-js', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js', [], '5.0.0', true );

	// ── Theme JS — split strategy ─────────────────────────────────────────────
	if ( $is_home ) {
		if ( file_exists( $dir . '/js/home.min.js' ) ) {
			wp_enqueue_script( 'dgs-home-js', $uri . '/js/home.min.js', [ 'swiper-js' ], $ver, true );
		}
	} else {
		if ( file_exists( $dir . '/js/custom.min.js' ) ) {
			wp_enqueue_script( 'dgs-custom-js', $uri . '/js/custom.min.js', [ 'swiper-js' ], $ver, true );
		}
	}

	// jQuery (available globally in WordPress — no need to re-register)
	wp_enqueue_script( 'jquery' );

	// ── AJAX url for JS ───────────────────────────────────────────────────────
	wp_localize_script(
		$is_home ? 'dgs-home-js' : 'dgs-custom-js',
		'DGS',
		[
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'dgs_nonce' ),
			'lang'    => dgs_get_current_language(),
		]
	);

} );
