<?php defined( 'ABSPATH' ) || exit; ?>

<!-- Landscape warning (mobile) -->
<div class="landscape-alert" role="alert" aria-live="polite">
	<div class="landscape-alert__inner">
		<p><?php esc_html_e( 'Please rotate your device to portrait mode for the best experience.', DGS_TEXTDOMAIN ); ?></p>
	</div>
</div>

<!-- Page loader -->
<div class="page-loader" id="pageLoader" aria-hidden="true">
	<div class="page-loader__inner">
		<?php
		$logo = dgs_get_option( 'site_logo' );
		if ( $logo ) :
		?>
			<img src="<?php echo esc_url( $logo['url'] ); ?>"
			     alt="<?php echo esc_attr( $logo['alt'] ?: get_bloginfo( 'name' ) ); ?>"
			     width="<?php echo esc_attr( $logo['width'] ); ?>"
			     height="<?php echo esc_attr( $logo['height'] ); ?>"
			     class="page-loader__logo"
			     loading="eager">
		<?php else : ?>
			<span class="page-loader__site-name"><?php bloginfo( 'name' ); ?></span>
		<?php endif; ?>
	</div>
</div>

<style>
.page-loader {
	position: fixed;
	inset: 0;
	z-index: 9999;
	background: #fff;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: opacity .4s ease, visibility .4s ease;
}
.page-loader.is-hidden {
	opacity: 0;
	visibility: hidden;
}
.landscape-alert {
	display: none;
	position: fixed;
	inset: 0;
	z-index: 10000;
	background: #000;
	color: #fff;
	align-items: center;
	justify-content: center;
	text-align: center;
	padding: 2rem;
}
@media (max-height: 450px) and (orientation: landscape) {
	.landscape-alert { display: flex; }
}
</style>

<script>
window.addEventListener('load', function () {
	var loader = document.getElementById('pageLoader');
	if (loader) { loader.classList.add('is-hidden'); }
});
</script>
