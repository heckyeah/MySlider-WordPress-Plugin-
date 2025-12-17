<?php
/**
 * Slider edit page template
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slide_types = My_Slider_Slide_Types::get_slide_types();
?>

<div class="wrap myslider-wrap myslider-edit-wrap">
	<h1 class="wp-heading-inline">
		<?php esc_html_e( 'Edit Slider', 'my-slider' ); ?>: <?php echo esc_html( $slider['name'] ); ?>
	</h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-slider' ) ); ?>" class="page-title-action">
		<?php esc_html_e( 'Back to All Sliders', 'my-slider' ); ?>
	</a>
	<hr class="wp-header-end">
	
	<div class="myslider-edit-container">
		<div class="myslider-edit-main">
			<!-- Slider Settings -->
			<div class="myslider-settings-panel">
				<h2><?php esc_html_e( 'Slider Settings', 'my-slider' ); ?></h2>
				<form id="myslider-settings-form">
					<input type="hidden" name="slider_id" value="<?php echo esc_attr( $slider['id'] ); ?>" />
					
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="slider-name-edit"><?php esc_html_e( 'Slider Name', 'my-slider' ); ?></label>
								</th>
								<td>
									<input type="text" id="slider-name-edit" name="name" value="<?php echo esc_attr( $slider['name'] ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-show-name"><?php esc_html_e( 'Display Slider Name', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="slider-show-name" name="settings[show_name]" value="1" <?php checked( isset( $settings['show_name'] ) ? $settings['show_name'] : true ); ?> />
										<?php esc_html_e( 'Show slider name on frontend', 'my-slider' ); ?>
									</label>
									<p class="description"><?php esc_html_e( 'Display the slider name above the slider on the frontend.', 'my-slider' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-custom-class"><?php esc_html_e( 'Custom CSS Class', 'my-slider' ); ?></label>
								</th>
								<td>
									<input type="text" id="slider-custom-class" name="settings[custom_class]" value="<?php echo esc_attr( isset( $settings['custom_class'] ) ? $settings['custom_class'] : '' ); ?>" class="regular-text" />
									<p class="description"><?php esc_html_e( 'Add a custom CSS class to the slider section wrapper. Separate multiple classes with spaces.', 'my-slider' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-autoplay"><?php esc_html_e( 'Autoplay', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="slider-autoplay" name="settings[autoplay]" value="1" <?php checked( isset( $settings['autoplay'] ) ? $settings['autoplay'] : true ); ?> />
										<?php esc_html_e( 'Enable autoplay', 'my-slider' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-speed"><?php esc_html_e( 'Autoplay Speed (ms)', 'my-slider' ); ?></label>
								</th>
								<td>
									<input type="number" id="slider-speed" name="settings[speed]" value="<?php echo esc_attr( isset( $settings['speed'] ) ? $settings['speed'] : 3000 ); ?>" min="1000" step="500" />
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-navigation"><?php esc_html_e( 'Navigation Arrows', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="slider-navigation" name="settings[navigation]" value="1" <?php checked( isset( $settings['navigation'] ) ? $settings['navigation'] : true ); ?> />
										<?php esc_html_e( 'Show navigation arrows', 'my-slider' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-pagination"><?php esc_html_e( 'Pagination Dots', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="slider-pagination" name="settings[pagination]" value="1" <?php checked( isset( $settings['pagination'] ) ? $settings['pagination'] : true ); ?> />
										<?php esc_html_e( 'Show pagination dots', 'my-slider' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-loop"><?php esc_html_e( 'Loop', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="slider-loop" name="settings[loop]" value="1" <?php checked( isset( $settings['loop'] ) ? $settings['loop'] : true ); ?> />
										<?php esc_html_e( 'Loop slides', 'my-slider' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-effect"><?php esc_html_e( 'Transition Effect', 'my-slider' ); ?></label>
								</th>
								<td>
									<select id="slider-effect" name="settings[effect]">
										<option value="slide" <?php selected( isset( $settings['effect'] ) ? $settings['effect'] : 'slide', 'slide' ); ?>><?php esc_html_e( 'Slide', 'my-slider' ); ?></option>
										<option value="fade" <?php selected( isset( $settings['effect'] ) ? $settings['effect'] : 'slide', 'fade' ); ?>><?php esc_html_e( 'Fade', 'my-slider' ); ?></option>
										<option value="cube" <?php selected( isset( $settings['effect'] ) ? $settings['effect'] : 'slide', 'cube' ); ?>><?php esc_html_e( 'Cube', 'my-slider' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="slider-height"><?php esc_html_e( 'Slider Height', 'my-slider' ); ?></label>
								</th>
								<td>
									<?php
									$current_height = isset( $settings['height'] ) ? $settings['height'] : 'fixed';
									$is_custom_vh = preg_match( '/^(\d+)vh$/i', $current_height, $vh_matches );
									$height_option = $is_custom_vh ? 'custom' : $current_height;
									?>
									<select id="slider-height" name="settings[height]">
										<option value="fixed" <?php selected( $height_option, 'fixed' ); ?>><?php esc_html_e( 'Fixed (600px)', 'my-slider' ); ?></option>
										<option value="full" <?php selected( $height_option, 'full' ); ?>><?php esc_html_e( 'Full Height (100vh)', 'my-slider' ); ?></option>
										<option value="custom" <?php selected( $height_option, 'custom' ); ?>><?php esc_html_e( 'Custom Viewport Height', 'my-slider' ); ?></option>
									</select>
								</td>
							</tr>
							<tr id="slider-height-custom-row" style="<?php echo $is_custom_vh ? '' : 'display: none;'; ?>">
								<th scope="row">
									<label for="slider-height-vh"><?php esc_html_e( 'Viewport Height (%)', 'my-slider' ); ?></label>
								</th>
								<td>
									<input type="number" id="slider-height-vh" name="settings[height_vh]" min="10" max="100" step="5" value="<?php echo esc_attr( $is_custom_vh ? $vh_matches[1] : '50' ); ?>" />
									<span class="description"><?php esc_html_e( 'Enter height as percentage of viewport (10-100). Example: 50 = 50vh', 'my-slider' ); ?></span>
								</td>
							</tr>
						</tbody>
					</table>
					
					<p class="submit">
						<button type="submit" class="button button-primary">
							<?php esc_html_e( 'Save Settings', 'my-slider' ); ?>
						</button>
					</p>
				</form>
			</div>
			
			<!-- Slides List -->
			<div class="myslider-slides-panel">
				<div class="myslider-slides-header">
					<h2><?php esc_html_e( 'Slides', 'my-slider' ); ?></h2>
					<button type="button" class="button button-primary" id="myslider-add-slide">
						<?php esc_html_e( 'Add New Slide', 'my-slider' ); ?>
					</button>
				</div>
				
				<div class="myslider-slides-list" id="myslider-slides-list" data-slider-id="<?php echo esc_attr( $slider['id'] ); ?>">
					<?php if ( empty( $slides ) ) : ?>
						<p class="myslider-no-slides"><?php esc_html_e( 'No slides yet. Add your first slide!', 'my-slider' ); ?></p>
					<?php else : ?>
						<?php foreach ( $slides as $slide ) : 
							$slide_content = json_decode( $slide['content'], true );
							$slide_type_info = isset( $slide_types[ $slide['slide_type'] ] ) ? $slide_types[ $slide['slide_type'] ] : null;
						?>
							<div class="myslider-slide-item" data-slide-id="<?php echo esc_attr( $slide['id'] ); ?>">
								<div class="myslider-slide-handle">
									<span class="dashicons dashicons-menu"></span>
								</div>
								<div class="myslider-slide-content">
									<div class="myslider-slide-preview">
										<?php if ( isset( $slide_content['image'] ) && $slide_content['image'] ) : 
											$image_url = wp_get_attachment_image_url( $slide_content['image'], 'thumbnail' );
										?>
											<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
										<?php else : ?>
											<div class="myslider-slide-placeholder">
												<span class="dashicons dashicons-format-image"></span>
											</div>
										<?php endif; ?>
									</div>
									<div class="myslider-slide-info">
										<h3><?php echo esc_html( $slide_type_info ? $slide_type_info['label'] : $slide['slide_type'] ); ?></h3>
										<?php if ( isset( $slide_content['heading'] ) && $slide_content['heading'] ) : ?>
											<p><?php echo esc_html( $slide_content['heading'] ); ?></p>
										<?php endif; ?>
									</div>
								</div>
								<div class="myslider-slide-actions">
									<button type="button" class="button button-small myslider-edit-slide" data-slide-id="<?php echo esc_attr( $slide['id'] ); ?>">
										<?php esc_html_e( 'Edit', 'my-slider' ); ?>
									</button>
									<button type="button" class="button button-small button-link-delete myslider-delete-slide" data-slide-id="<?php echo esc_attr( $slide['id'] ); ?>">
										<?php esc_html_e( 'Delete', 'my-slider' ); ?>
									</button>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
		
		<div class="myslider-edit-sidebar">
			<div class="myslider-shortcode-box">
				<h3><?php esc_html_e( 'Shortcode', 'my-slider' ); ?></h3>
				<code class="myslider-shortcode" data-shortcode="<?php echo esc_attr( $slider['shortcode'] ); ?>">
					[myslider id="<?php echo esc_attr( $slider['shortcode'] ); ?>"]
				</code>
				<button type="button" class="button button-primary myslider-copy-shortcode" data-shortcode="<?php echo esc_attr( $slider['shortcode'] ); ?>">
					<?php esc_html_e( 'Copy Shortcode', 'my-slider' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>

<!-- Slide Type Selector Modal -->
<div id="myslider-slide-type-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content myslider-modal-large">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'Select Slide Type', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<div class="myslider-slide-types-grid">
				<?php foreach ( $slide_types as $type_key => $type_info ) : ?>
					<div class="myslider-slide-type-card" data-slide-type="<?php echo esc_attr( $type_key ); ?>">
						<h3><?php echo esc_html( $type_info['label'] ); ?></h3>
						<p><?php echo esc_html( $type_info['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<!-- Slide Editor Modal -->
<div id="myslider-slide-editor-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content myslider-modal-large">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'Edit Slide', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<?php include MY_SLIDER_PLUGIN_DIR . 'admin/views/slide-editor.php'; ?>
		</div>
	</div>
</div>

