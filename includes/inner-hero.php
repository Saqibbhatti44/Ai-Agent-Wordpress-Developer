<?php
defined( 'ABSPATH' ) || exit;
/**
 * Inner page hero banner.
 *
 * Usage — from a page template:
 *   get_template_part( 'includes/inner-hero', null, [
 *       'heading'       => get_the_title(),       // override or use ACF
 *       'desktop_image' => get_field('hero_image_desktop'),  // ACF image array
 *       'mobile_image'  => get_field('hero_image_mobile'),   // ACF image array (optional)
 *       'class'         => 'hero--about',          // extra CSS class
 *   ] );
 *
 * Without $args it falls back to ACF fields named:
 *   hero_heading, hero_image_desktop, hero_image_mobile
 */

$heading       = $args['heading']       ?? get_field( 'hero_heading' )       ?? get_the_title();
$desktop_image = $args['desktop_image'] ?? get_field( 'hero_image_desktop' ) ?? null;
$mobile_image  = $args['mobile_image']  ?? get_field( 'hero_image_mobile' )  ?? null;
$extra_class   = $args['class']         ?? '';
?>

<section class="inner-hero <?php echo esc_attr( $extra_class ); ?>">

	<?php if ( $desktop_image ) : ?>
	<picture class="inner-hero__bg">
		<?php if ( $mobile_image ) : ?>
		<source media="(max-width: 767px)"
		        srcset="<?php echo esc_url( $mobile_image['url'] ); ?>"
		        width="<?php echo esc_attr( $mobile_image['width'] ); ?>"
		        height="<?php echo esc_attr( $mobile_image['height'] ); ?>">
		<?php endif; ?>
		<img src="<?php echo esc_url( $desktop_image['url'] ); ?>"
		     alt="<?php echo esc_attr( $desktop_image['alt'] ?: $heading ); ?>"
		     width="<?php echo esc_attr( $desktop_image['width'] ); ?>"
		     height="<?php echo esc_attr( $desktop_image['height'] ); ?>"
		     loading="eager"
		     fetchpriority="high">
	</picture>
	<?php endif; ?>

	<div class="inner-hero__content">
		<?php if ( $heading ) : ?>
		<h1 class="inner-hero__heading"><?php echo esc_html( $heading ); ?></h1>
		<?php endif; ?>
	</div>

</section>
