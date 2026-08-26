<?php
/**
 * Team Members block render template.
 *
 * @var array  $block      The block settings and attributes.
 * @var string $content    The block inner HTML (empty for ACF Blocks).
 * @var bool   $is_preview True during backend preview render.
 */

// Block-level fields.
$section_heading = get_field( 'section_heading' );
$columns         = get_field( 'column' );
$columns         = $columns ? $columns : 3; // Default to 3 columns if empty.

// Build the block's CSS classes.
$class_name = 'wpvibes-team wpvibes-team--cols-' . intval( $columns );
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
	$class_name .= ' align' . $block['align'];
}

// Anchor.
$anchor = ! empty( $block['anchor'] ) ? 'id="' . esc_attr( $block['anchor'] ) . '" ' : '';
?>

<div <?php echo $anchor; ?>class="<?php echo esc_attr( $class_name ); ?>">

	<?php if ( $section_heading ) : ?>
		<h2 class="wpvibes-team__heading">
			<?php echo esc_html( $section_heading ); ?>
		</h2>
	<?php endif; ?>

	<?php if ( have_rows( 'team_members' ) ) : ?>

		<div class="wpvibes-team__grid">

			<?php while ( have_rows( 'team_members' ) ) : the_row(); ?>

				<?php
				// Get sub-field values for THIS member.
				$member_image = get_sub_field( 'member_image' );
				$member_name  = get_sub_field( 'member_name' );
				$member_role  = get_sub_field( 'member_role' );
				$member_bio   = get_sub_field( 'member_bio' );
				?>

				<div class="wpvibes-team__member">

					<?php if ( $member_image ) : ?>
						<div class="wpvibes-team__image">
							<img
								src="<?php echo esc_url( $member_image['sizes']['medium'] ); ?>"
								alt="<?php echo esc_attr( $member_image['alt'] ); ?>"
							/>
						</div>
					<?php endif; ?>

					<?php if ( $member_name ) : ?>
						<h3 class="wpvibes-team__name">
							<?php echo esc_html( $member_name ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( $member_role ) : ?>
						<p class="wpvibes-team__role">
							<?php echo esc_html( $member_role ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $member_bio ) : ?>
						<p class="wpvibes-team__bio">
							<?php echo esc_html( $member_bio ); ?>
						</p>
					<?php endif; ?>

				</div>

			<?php endwhile; ?>

		</div>

	<?php else : ?>

		<p class="wpvibes-team__empty">
			<?php esc_html_e( 'Add team members using the sidebar.', 'wpvibes-acf-blocks' ); ?>
		</p>

	<?php endif; ?>

</div>