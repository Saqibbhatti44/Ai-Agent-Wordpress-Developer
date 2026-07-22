<?php get_header(); ?>

<main class="site-main page-archive">
	<div class="container">
		<h1><?php the_archive_title(); ?></h1>

		<?php if ( have_posts() ) : ?>
			<div class="archive-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'archive-item' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', DGS_TEXTDOMAIN ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
