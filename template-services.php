<?php
/**
 * Template Name: Services
 */
get_header();
?>

<main class="site-main page-services">

	<?php get_template_part( 'includes/inner-hero', null, [ 'class' => 'hero--services' ] ); ?>

	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php the_content(); ?>
			<?php // TODO: add ACF section includes here ?>
		<?php endwhile; ?>
	</div>

</main>

<?php get_footer(); ?>
