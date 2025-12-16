<?php
/**
 * Slider list page template
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrap myslider-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'MySlider', 'my-slider' ); ?></h1>
	<button type="button" class="page-title-action" id="myslider-create-slider">
		<?php esc_html_e( 'Create New Slider', 'my-slider' ); ?>
	</button>
	<hr class="wp-header-end">
	
	<?php if ( empty( $sliders ) ) : ?>
		<div class="myslider-empty-state">
			<p><?php esc_html_e( 'No sliders found. Create your first slider to get started!', 'my-slider' ); ?></p>
		</div>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th scope="col" class="manage-column column-name"><?php esc_html_e( 'Name', 'my-slider' ); ?></th>
					<th scope="col" class="manage-column column-shortcode"><?php esc_html_e( 'Shortcode', 'my-slider' ); ?></th>
					<th scope="col" class="manage-column column-slides"><?php esc_html_e( 'Slides', 'my-slider' ); ?></th>
					<th scope="col" class="manage-column column-date"><?php esc_html_e( 'Created', 'my-slider' ); ?></th>
					<th scope="col" class="manage-column column-actions"><?php esc_html_e( 'Actions', 'my-slider' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $sliders as $slider ) : 
					$slides = My_Slider_Database::get_slides( $slider['id'] );
					$slides_count = count( $slides );
				?>
					<tr>
						<td class="column-name">
							<strong>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-slider&action=edit&slider_id=' . $slider['id'] ) ); ?>">
									<?php echo esc_html( $slider['name'] ); ?>
								</a>
							</strong>
						</td>
						<td class="column-shortcode">
							<code class="myslider-shortcode" data-shortcode="<?php echo esc_attr( $slider['shortcode'] ); ?>">
								[myslider id="<?php echo esc_attr( $slider['shortcode'] ); ?>"]
							</code>
							<button type="button" class="button button-small myslider-copy-shortcode" data-shortcode="<?php echo esc_attr( $slider['shortcode'] ); ?>">
								<?php esc_html_e( 'Copy', 'my-slider' ); ?>
							</button>
						</td>
						<td class="column-slides">
							<?php echo esc_html( $slides_count ); ?> <?php echo esc_html( _n( 'slide', 'slides', $slides_count, 'my-slider' ) ); ?>
						</td>
						<td class="column-date">
							<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $slider['created_at'] ) ) ); ?>
						</td>
						<td class="column-actions">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-slider&action=edit&slider_id=' . $slider['id'] ) ); ?>" class="button button-small">
								<?php esc_html_e( 'Edit', 'my-slider' ); ?>
							</a>
							<button type="button" class="button button-small button-link-delete myslider-delete-slider" data-slider-id="<?php echo esc_attr( $slider['id'] ); ?>">
								<?php esc_html_e( 'Delete', 'my-slider' ); ?>
							</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>

<!-- Create Slider Modal -->
<div id="myslider-create-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'Create New Slider', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<form id="myslider-create-form">
				<p>
					<label for="slider-name">
						<strong><?php esc_html_e( 'Slider Name', 'my-slider' ); ?></strong>
					</label>
					<input type="text" id="slider-name" name="name" class="regular-text" required />
				</p>
				<p class="submit">
					<button type="submit" class="button button-primary">
						<?php esc_html_e( 'Create Slider', 'my-slider' ); ?>
					</button>
					<button type="button" class="button myslider-modal-cancel">
						<?php esc_html_e( 'Cancel', 'my-slider' ); ?>
					</button>
				</p>
			</form>
		</div>
	</div>
</div>

