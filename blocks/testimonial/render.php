<?php
/**
 * Testimonial block render template.
 *
 * @var array  $block      The block settings and attributes.
 * @var string $content    The block inner HTML (empty for ACF Blocks).
 * @var bool   $is_preview True during backend preview render.
 */


// Get field values.
$testimonial_text = get_field( 'testimonial_text', $block['id'] );
$author_name      = get_field( 'author_name', $block['id'] );
$author_title     = get_field( 'author_title', $block['id'] );
$author_image     = get_field( 'author_image', $block['id'] );

// Build the block's CSS classes — always include the base class + any WordPress-added classes.
$class_name = 'wpvibes-testimonial';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}

if ( ! empty( $block['align'] ) ) {
	$class_name .= ' align' . $block['align'];
}

// Anchor for HTML ID (from block.json anchor support).
$anchor = ! empty( $block['anchor'] ) ? 'id="' . esc_attr( $block['anchor'] ) . '" ' : '';
?>

<div <?php echo $anchor; ?>class="<?php echo esc_attr( $class_name ); ?>">

	<?php if ( $testimonial_text ) : ?>
		<blockquote class="wpvibes-testimonial__quote">
			<?php echo esc_html( $testimonial_text ); ?>
		</blockquote>
	<?php endif; ?>

	<div class="wpvibes-testimonial__author">

		<?php if ( $author_image ) : ?>
			<img
				class="wpvibes-testimonial__image"
				src="<?php echo esc_url( $author_image['sizes']['thumbnail'] ); ?>"
				alt="<?php echo esc_attr( $author_image['alt'] ); ?>"
				width="60"
				height="60"
			/>
		<?php endif; ?>

		<div class="wpvibes-testimonial__info">
			<?php if ( $author_name ) : ?>
				<p class="wpvibes-testimonial__name"><?php echo esc_html( $author_name ); ?></p>
			<?php endif; ?>

			<?php if ( $author_title ) : ?>
				<p class="wpvibes-testimonial__title"><?php echo esc_html( $author_title ); ?></p>
			<?php endif; ?>
		</div>

	</div>

</div>