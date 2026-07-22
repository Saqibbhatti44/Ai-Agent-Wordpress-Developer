<?php
/**
 * Template Name: News
 */
get_header();
?>

<main class="site-main page-news">

	<?php get_template_part( 'includes/inner-hero', null, [ 'class' => 'hero--news' ] ); ?>

	<section class="news-listing">
		<div class="container">
			<?php
			// TODO: replace 'dgs_news' with your actual news CPT slug
			$news_query = new WP_Query( [
				'post_type'      => 'dgs_news',
				'posts_per_page' => 12,
				'paged'          => get_query_var( 'paged', 1 ),
			] );

			if ( $news_query->have_posts() ) :
				while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
					<article <?php post_class( 'news-card' ); ?>>
						<a href="<?php the_permalink(); ?>">
							<h2><?php the_title(); ?></h2>
							<?php the_excerpt(); ?>
						</a>
					</article>
				<?php endwhile;
				wp_reset_postdata();
			else : ?>
				<p><?php esc_html_e( 'No news found.', DGS_TEXTDOMAIN ); ?></p>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
