<?php
/**
 * Feature CTA block render template.
 *
 * @var array  $block      The block settings and attributes.
 * @var string $content    The block inner HTML (empty for ACF Blocks).
 * @var bool   $is_preview True during backend preview render.
 */

// Get field values.
$feature_image = get_field( 'feature_image' );
$heading       = get_field( 'heading' );
$description   = get_field( 'description' );
$button_link   = get_field( 'link' );
// var_dump($button_link); // Debugging line to check the structure of $button_link
// Build the block's CSS classes.
$class_name = 'wpvibes-feature-cta';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
	$class_name .= ' align' . $block['align'];
}

// Anchor for HTML ID.
$anchor = ! empty( $block['anchor'] ) ? 'id="' . esc_attr( $block['anchor'] ) . '" ' : '';
?>

<div <?php echo $anchor; ?>class="<?php echo esc_attr( $class_name ); ?>">

	<?php if ( $feature_image ) : ?>
		<div class="wpvibes-feature-cta__image">
			<img
				src="<?php echo esc_url( $feature_image['sizes']['medium'] ); ?>"
				alt="<?php echo esc_attr( $feature_image['alt'] ); ?>"
			/>
		</div>
	<?php endif; ?>

	<div class="wpvibes-feature-cta__content">

		<?php if ( $heading ) : ?>
			<h3 class="wpvibes-feature-cta__heading">
				<?php echo esc_html( $heading ); ?>
			</h3>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="wpvibes-feature-cta__description">
				<?php echo esc_html( $description ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $button_link ) : ?>
			<a 
				class="wpvibes-feature-cta__button"
				href="<?php echo esc_url( $button_link['url'] ); ?>"
				target="<?php echo esc_attr( $button_link['target'] ? $button_link['target'] : '_self' ); ?>"
				<?php echo ( '_blank' === $button_link['target'] ) ? 'rel="noopener noreferrer"' : ''; ?>
			>
				<?php echo esc_html( $button_link['title'] ); ?>
			</a>
		<?php endif; ?>

	</div>

</div>