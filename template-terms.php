<?php
/**
 * Template Name: Terms & Conditions
 */
get_header();
?>

<main class="site-main page-terms">

	<?php get_template_part( 'includes/inner-hero', null, [ 'class' => 'hero--terms' ] ); ?>

	<section class="legal-content">
		<div class="container">
			<?php while ( have_posts() ) : the_post(); ?>
				<h1><?php the_title(); ?></h1>
				<div class="legal-content__body"><?php the_content(); ?></div>
			<?php endwhile; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
