<?php
/**
 * Template Name: Contact
 */
get_header();
?>

<main class="site-main page-contact">

	<?php get_template_part( 'includes/inner-hero', null, [ 'class' => 'hero--contact' ] ); ?>

	<section class="contact-section">
		<div class="container">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php the_content(); ?>
				<?php // TODO: embed CF7 shortcode or ACF contact fields here ?>
			<?php endwhile; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
