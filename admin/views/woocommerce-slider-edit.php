<?php
/**
 * WooCommerce Product Slider edit page template
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$woocommerce_settings = isset( $woocommerce_settings ) ? $woocommerce_settings : array();
?>

<div class="wrap myslider-wrap myslider-edit-wrap">
	<h1 class="wp-heading-inline">
		<?php esc_html_e( 'Edit WooCommerce Product Slider', 'my-slider' ); ?>: <?php echo esc_html( $slider['name'] ); ?>
	</h1>
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-slider' ) ); ?>" class="page-title-action">
		<?php esc_html_e( 'Back to All Sliders', 'my-slider' ); ?>
	</a>
	<hr class="wp-header-end">
	
	<div class="myslider-edit-container">
		<div class="myslider-edit-main">
			<!-- Tabs Navigation -->
			<div class="myslider-tabs-nav">
				<button type="button" class="myslider-tab-button active" data-tab="slider-settings">
					<?php esc_html_e( 'Slider Settings', 'my-slider' ); ?>
				</button>
				<button type="button" class="myslider-tab-button" data-tab="product-filters">
					<?php esc_html_e( 'Product Filters', 'my-slider' ); ?>
				</button>
			</div>
			
			<!-- Tab Content: Slider Settings -->
			<div class="myslider-tab-content active" id="tab-slider-settings">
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
										<label for="slider-navigation-type"><?php esc_html_e( 'Navigation Type', 'my-slider' ); ?></label>
									</th>
									<td>
										<select id="slider-navigation-type" name="settings[navigation_type]">
											<option value="both" <?php selected( isset( $settings['navigation_type'] ) ? $settings['navigation_type'] : 'both', 'both' ); ?>><?php esc_html_e( 'Arrows & Dots', 'my-slider' ); ?></option>
											<option value="arrows" <?php selected( isset( $settings['navigation_type'] ) ? $settings['navigation_type'] : 'both', 'arrows' ); ?>><?php esc_html_e( 'Arrows Only', 'my-slider' ); ?></option>
											<option value="dots" <?php selected( isset( $settings['navigation_type'] ) ? $settings['navigation_type'] : 'both', 'dots' ); ?>><?php esc_html_e( 'Dots Only', 'my-slider' ); ?></option>
											<option value="none" <?php selected( isset( $settings['navigation_type'] ) ? $settings['navigation_type'] : 'both', 'none' ); ?>><?php esc_html_e( 'None', 'my-slider' ); ?></option>
										</select>
										<p class="description"><?php esc_html_e( 'Choose what navigation controls to display.', 'my-slider' ); ?></p>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label><?php esc_html_e( 'Slides Per View', 'my-slider' ); ?></label>
									</th>
									<td>
										<fieldset>
											<label>
												<?php esc_html_e( 'Desktop:', 'my-slider' ); ?>
												<?php
												$desktop_value = isset( $settings['slides_per_view']['desktop'] ) ? floatval( $settings['slides_per_view']['desktop'] ) : 4;
												$desktop_value = number_format( $desktop_value, 2, '.', '' ); // Format to 2 decimal places for precision
												?>
												<input type="number" id="slider-slides-desktop" name="settings[slides_per_view][desktop]" value="<?php echo esc_attr( $desktop_value ); ?>" min="1" max="10" step="any" style="width: 80px; margin-left: 5px;" />
											</label>
											<label style="margin-left: 20px;">
												<?php esc_html_e( 'Tablet:', 'my-slider' ); ?>
												<?php
												$tablet_value = isset( $settings['slides_per_view']['tablet'] ) ? floatval( $settings['slides_per_view']['tablet'] ) : 3;
												$tablet_value = number_format( $tablet_value, 2, '.', '' ); // Format to 2 decimal places for precision
												?>
												<input type="number" id="slider-slides-tablet" name="settings[slides_per_view][tablet]" value="<?php echo esc_attr( $tablet_value ); ?>" min="1" max="8" step="any" style="width: 80px; margin-left: 5px;" />
											</label>
											<label style="margin-left: 20px;">
												<?php esc_html_e( 'Mobile:', 'my-slider' ); ?>
												<?php
												$mobile_value = isset( $settings['slides_per_view']['mobile'] ) ? floatval( $settings['slides_per_view']['mobile'] ) : 1;
												$mobile_value = number_format( $mobile_value, 2, '.', '' ); // Format to 2 decimal places for precision
												?>
												<input type="number" id="slider-slides-mobile" name="settings[slides_per_view][mobile]" value="<?php echo esc_attr( $mobile_value ); ?>" min="1" max="4" step="any" style="width: 80px; margin-left: 5px;" />
											</label>
											<p class="description"><?php esc_html_e( 'Number of slides visible at once. You can use decimals (e.g., 1.5) to show partial slides.', 'my-slider' ); ?></p>
										</fieldset>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label for="slider-space-between"><?php esc_html_e( 'Space Between Slides', 'my-slider' ); ?></label>
									</th>
									<td>
										<input type="number" id="slider-space-between" name="settings[space_between]" value="<?php echo esc_attr( isset( $settings['space_between'] ) ? $settings['space_between'] : 20 ); ?>" min="0" max="100" step="5" />
										<span class="description"><?php esc_html_e( 'px', 'my-slider' ); ?></span>
										<p class="description"><?php esc_html_e( 'Space between slides in pixels.', 'my-slider' ); ?></p>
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
										<p class="description"><?php esc_html_e( 'Time between slide transitions in milliseconds.', 'my-slider' ); ?></p>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label for="slider-loop"><?php esc_html_e( 'Loop', 'my-slider' ); ?></label>
									</th>
									<td>
										<label>
											<input type="checkbox" id="slider-loop" name="settings[loop]" value="1" <?php checked( isset( $settings['loop'] ) ? $settings['loop'] : true ); ?> />
											<?php esc_html_e( 'Loop slides infinitely', 'my-slider' ); ?>
										</label>
										<p class="description"><?php esc_html_e( 'When enabled, the slider will loop back to the first slide after the last one.', 'my-slider' ); ?></p>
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
											<option value="coverflow" <?php selected( isset( $settings['effect'] ) ? $settings['effect'] : 'slide', 'coverflow' ); ?>><?php esc_html_e( 'Coverflow', 'my-slider' ); ?></option>
										</select>
										<p class="description"><?php esc_html_e( 'Animation effect when transitioning between slides.', 'my-slider' ); ?></p>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label for="slider-speed-transition"><?php esc_html_e( 'Transition Speed (ms)', 'my-slider' ); ?></label>
									</th>
									<td>
										<input type="number" id="slider-speed-transition" name="settings[speed_transition]" value="<?php echo esc_attr( isset( $settings['speed_transition'] ) ? $settings['speed_transition'] : 600 ); ?>" min="100" max="2000" step="100" />
										<p class="description"><?php esc_html_e( 'Duration of transition animation in milliseconds.', 'my-slider' ); ?></p>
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
											<option value="auto" <?php selected( $height_option, 'auto' ); ?>><?php esc_html_e( 'Auto (Content Based)', 'my-slider' ); ?></option>
											<option value="custom" <?php selected( $height_option, 'custom' ); ?>><?php esc_html_e( 'Custom Viewport Height', 'my-slider' ); ?></option>
										</select>
										<p class="description"><?php esc_html_e( 'Choose how the slider height is determined.', 'my-slider' ); ?></p>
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
								<tr>
									<th scope="row">
										<label for="slider-grab-cursor"><?php esc_html_e( 'Grab Cursor', 'my-slider' ); ?></label>
									</th>
									<td>
										<label>
											<input type="checkbox" id="slider-grab-cursor" name="settings[grab_cursor]" value="1" <?php checked( isset( $settings['grab_cursor'] ) ? $settings['grab_cursor'] : true ); ?> />
											<?php esc_html_e( 'Show grab cursor on hover', 'my-slider' ); ?>
										</label>
										<p class="description"><?php esc_html_e( 'Shows a grab cursor when hovering over the slider (useful for touch devices).', 'my-slider' ); ?></p>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label for="slider-center-mode"><?php esc_html_e( 'Center Mode', 'my-slider' ); ?></label>
									</th>
									<td>
										<label>
											<input type="checkbox" id="slider-center-mode" name="settings[centered_slides]" value="1" <?php checked( isset( $settings['centered_slides'] ) ? $settings['centered_slides'] : false ); ?> />
											<?php esc_html_e( 'Center active slide', 'my-slider' ); ?>
										</label>
										<p class="description"><?php esc_html_e( 'When enabled, the active slide will be centered.', 'my-slider' ); ?></p>
									</td>
								</tr>
							</tbody>
						</table>
						
						<p class="submit">
							<button type="submit" class="button button-primary">
								<?php esc_html_e( 'Save Slider Settings', 'my-slider' ); ?>
							</button>
						</p>
					</form>
				</div>
			</div>
			
			<!-- Tab Content: Product Filters -->
			<div class="myslider-tab-content" id="tab-product-filters">
				<div class="myslider-settings-panel">
					<h2><?php esc_html_e( 'Product Filters', 'my-slider' ); ?></h2>
					
					<!-- Product Preview Section -->
					<div class="myslider-product-preview" id="myslider-product-preview">
						<div class="myslider-product-preview-header">
							<h3><?php esc_html_e( 'Matching Products', 'my-slider' ); ?></h3>
							<button type="button" class="button button-small" id="myslider-refresh-products">
								<span class="dashicons dashicons-update"></span> <?php esc_html_e( 'Refresh', 'my-slider' ); ?>
							</button>
						</div>
						<div class="myslider-product-preview-content">
							<div class="myslider-product-count">
								<strong><?php esc_html_e( 'Loading...', 'my-slider' ); ?></strong>
							</div>
							<div class="myslider-product-list"></div>
						</div>
					</div>
					
					<form id="myslider-woocommerce-settings-form">
					<input type="hidden" name="slider_id" value="<?php echo esc_attr( $slider['id'] ); ?>" />
					
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row">
									<label for="woocommerce-categories-edit"><?php esc_html_e( 'Categories', 'my-slider' ); ?></label>
								</th>
								<td>
									<?php
									if ( class_exists( 'WooCommerce' ) ) {
										$categories = get_terms( array(
											'taxonomy' => 'product_cat',
											'hide_empty' => false,
										) );
										$selected_categories = isset( $woocommerce_settings['categories'] ) ? $woocommerce_settings['categories'] : array();
										if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
											echo '<select id="woocommerce-categories-edit" name="woocommerce_settings[categories][]" multiple style="width: 100%; min-height: 100px;">';
											foreach ( $categories as $category ) {
												$selected = in_array( $category->term_id, $selected_categories ) ? 'selected' : '';
												echo '<option value="' . esc_attr( $category->term_id ) . '" ' . $selected . '>' . esc_html( $category->name ) . '</option>';
											}
											echo '</select>';
											echo '<p class="description">' . esc_html__( 'Hold Ctrl/Cmd to select multiple categories. Leave empty to show all categories.', 'my-slider' ) . '</p>';
										} else {
											echo '<p>' . esc_html__( 'No product categories found.', 'my-slider' ) . '</p>';
										}
									} else {
										echo '<p>' . esc_html__( 'WooCommerce is not active.', 'my-slider' ) . '</p>';
									}
									?>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-colors-edit"><?php esc_html_e( 'Colors', 'my-slider' ); ?></label>
								</th>
								<td>
									<?php
									if ( class_exists( 'WooCommerce' ) ) {
										$colors = get_terms( array(
											'taxonomy' => 'pa_color',
											'hide_empty' => false,
										) );
										$selected_colors = isset( $woocommerce_settings['colors'] ) ? $woocommerce_settings['colors'] : array();
										if ( ! empty( $colors ) && ! is_wp_error( $colors ) ) {
											echo '<select id="woocommerce-colors-edit" name="woocommerce_settings[colors][]" multiple style="width: 100%; min-height: 100px;">';
											foreach ( $colors as $color ) {
												$selected = in_array( $color->term_id, $selected_colors ) ? 'selected' : '';
												echo '<option value="' . esc_attr( $color->term_id ) . '" ' . $selected . '>' . esc_html( $color->name ) . '</option>';
											}
											echo '</select>';
											echo '<p class="description">' . esc_html__( 'Hold Ctrl/Cmd to select multiple colors. Leave empty to show all colors.', 'my-slider' ) . '</p>';
										} else {
											echo '<p class="description">' . esc_html__( 'No color attributes found. Colors are based on product attributes (pa_color).', 'my-slider' ) . '</p>';
										}
									}
									?>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-price-min-edit"><?php esc_html_e( 'Price Range', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<?php esc_html_e( 'Min Price:', 'my-slider' ); ?>
										<input type="number" id="woocommerce-price-min-edit" name="woocommerce_settings[price_min]" step="0.01" min="0" value="<?php echo esc_attr( isset( $woocommerce_settings['price_min'] ) ? $woocommerce_settings['price_min'] : '' ); ?>" style="width: 100px;" />
									</label>
									<label style="margin-left: 20px;">
										<?php esc_html_e( 'Max Price:', 'my-slider' ); ?>
										<input type="number" id="woocommerce-price-max-edit" name="woocommerce_settings[price_max]" step="0.01" min="0" value="<?php echo esc_attr( isset( $woocommerce_settings['price_max'] ) ? $woocommerce_settings['price_max'] : '' ); ?>" style="width: 100px;" />
									</label>
									<p class="description"><?php esc_html_e( 'Leave empty to show all prices.', 'my-slider' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-on-sale-edit"><?php esc_html_e( 'On Sale', 'my-slider' ); ?></label>
								</th>
								<td>
									<label>
										<?php
										$on_sale_checked = false;
										if ( isset( $woocommerce_settings['on_sale'] ) ) {
											$on_sale_value = $woocommerce_settings['on_sale'];
											$on_sale_checked = ( $on_sale_value === true || $on_sale_value === '1' || $on_sale_value === 1 || $on_sale_value === 'true' );
										}
										?>
										<input type="checkbox" id="woocommerce-on-sale-edit" name="woocommerce_settings[on_sale]" value="1" <?php checked( $on_sale_checked, true ); ?> />
										<?php esc_html_e( 'Show only products on sale', 'my-slider' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-limit-edit"><?php esc_html_e( 'Number of Products', 'my-slider' ); ?></label>
								</th>
								<td>
									<input type="number" id="woocommerce-limit-edit" name="woocommerce_settings[limit]" value="<?php echo esc_attr( isset( $woocommerce_settings['limit'] ) ? $woocommerce_settings['limit'] : 10 ); ?>" min="1" max="50" />
									<p class="description"><?php esc_html_e( 'Maximum number of products to display in the slider.', 'my-slider' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-orderby-edit"><?php esc_html_e( 'Order By', 'my-slider' ); ?></label>
								</th>
								<td>
									<select id="woocommerce-orderby-edit" name="woocommerce_settings[orderby]">
										<option value="date" <?php selected( isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date', 'date' ); ?>><?php esc_html_e( 'Date', 'my-slider' ); ?></option>
										<option value="price" <?php selected( isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date', 'price' ); ?>><?php esc_html_e( 'Price', 'my-slider' ); ?></option>
										<option value="popularity" <?php selected( isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date', 'popularity' ); ?>><?php esc_html_e( 'Popularity', 'my-slider' ); ?></option>
										<option value="rating" <?php selected( isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date', 'rating' ); ?>><?php esc_html_e( 'Rating', 'my-slider' ); ?></option>
										<option value="title" <?php selected( isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date', 'title' ); ?>><?php esc_html_e( 'Title', 'my-slider' ); ?></option>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="woocommerce-order-edit"><?php esc_html_e( 'Order', 'my-slider' ); ?></label>
								</th>
								<td>
									<select id="woocommerce-order-edit" name="woocommerce_settings[order]">
										<option value="ASC" <?php selected( isset( $woocommerce_settings['order'] ) ? $woocommerce_settings['order'] : 'DESC', 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'my-slider' ); ?></option>
										<option value="DESC" <?php selected( isset( $woocommerce_settings['order'] ) ? $woocommerce_settings['order'] : 'DESC', 'DESC' ); ?>><?php esc_html_e( 'Descending', 'my-slider' ); ?></option>
									</select>
								</td>
							</tr>
						</tbody>
					</table>
					
					<p class="submit">
						<button type="submit" class="button button-primary">
							<?php esc_html_e( 'Save Product Filters', 'my-slider' ); ?>
						</button>
					</p>
				</form>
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

