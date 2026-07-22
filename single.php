<?php get_header(); ?>

<main class="site-main page-single">
	<?php while ( have_posts() ) : the_post(); ?>

		<article <?php post_class( 'single-post' ); ?>>
			<div class="container">
				<h1><?php the_title(); ?></h1>
				<div class="single-post__content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>

	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
