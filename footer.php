<footer class="site-footer" id="siteFooter">
	<div class="site-footer__inner container">

		<!-- Footer logo -->
		<?php
		$footer_logo = dgs_get_option( 'footer_logo' );
		if ( $footer_logo ) :
		?>
		<div class="site-footer__logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( $footer_logo['url'] ); ?>"
				     alt="<?php echo esc_attr( $footer_logo['alt'] ?: get_bloginfo( 'name' ) ); ?>"
				     width="<?php echo esc_attr( $footer_logo['width'] ); ?>"
				     height="<?php echo esc_attr( $footer_logo['height'] ); ?>"
				     loading="lazy">
			</a>
		</div>
		<?php endif; ?>

		<!-- TODO: add footer columns / links here -->

		<!-- Social links -->
		<?php
		$social_links = dgs_get_option( 'social_links' );
		if ( $social_links ) :
		?>
		<ul class="site-footer__social">
			<?php foreach ( $social_links as $item ) :
				if ( empty( $item['url'] ) ) continue;
			?>
			<li>
				<a href="<?php echo esc_url( $item['url'] ); ?>"
				   target="_blank"
				   rel="noopener noreferrer"
				   aria-label="<?php echo esc_attr( $item['platform'] ?? '' ); ?>">
					<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $item['icon']['url'] ); ?>"
					     alt="<?php echo esc_attr( $item['platform'] ?? '' ); ?>"
					     width="24" height="24" loading="lazy">
					<?php else : ?>
					<?php echo esc_html( $item['platform'] ?? '' ); ?>
					<?php endif; ?>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>

		<!-- Copyright -->
		<p class="site-footer__copyright">
			<?php
			$copyright = dgs_get_option( 'footer_copyright' );
			echo $copyright
				? wp_kses_post( $copyright )
				: esc_html( '© ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. All Rights Reserved.' );
			?>
		</p>

	</div><!-- .site-footer__inner -->
</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
