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

<!-- Slider Type Selection Modal -->
<div id="myslider-slider-type-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'Choose Slider Type', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<div class="myslider-slider-types-grid">
				<div class="myslider-slider-type-card" data-slider-type="normal">
					<h3><?php esc_html_e( 'Normal Slider', 'my-slider' ); ?></h3>
					<p><?php esc_html_e( 'Create a custom slider with your own images, videos, and content.', 'my-slider' ); ?></p>
				</div>
				<div class="myslider-slider-type-card" data-slider-type="woocommerce">
					<h3><?php esc_html_e( 'WooCommerce Product Slider', 'my-slider' ); ?></h3>
					<p><?php esc_html_e( 'Create a slider that automatically displays products based on filters like category, price, color, and more.', 'my-slider' ); ?></p>
				</div>
			</div>
			<p class="submit">
				<button type="button" class="button myslider-modal-cancel">
					<?php esc_html_e( 'Cancel', 'my-slider' ); ?>
				</button>
			</p>
		</div>
	</div>
</div>

<!-- Create Normal Slider Modal -->
<div id="myslider-create-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'Create New Slider', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<form id="myslider-create-form">
				<input type="hidden" id="slider-type" name="slider_type" value="normal" />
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

<!-- WooCommerce Product Slider Settings Modal -->
<div id="myslider-woocommerce-settings-modal" class="myslider-modal" style="display: none;">
	<div class="myslider-modal-content myslider-modal-large">
		<div class="myslider-modal-header">
			<h2><?php esc_html_e( 'WooCommerce Product Slider Settings', 'my-slider' ); ?></h2>
			<button type="button" class="myslider-modal-close">&times;</button>
		</div>
		<div class="myslider-modal-body">
			<form id="myslider-woocommerce-form">
				<input type="hidden" id="woocommerce-slider-type" name="slider_type" value="woocommerce" />
				<p>
					<label for="woocommerce-slider-name">
						<strong><?php esc_html_e( 'Slider Name', 'my-slider' ); ?></strong>
					</label>
					<input type="text" id="woocommerce-slider-name" name="name" class="regular-text" required />
				</p>
				
				<h3><?php esc_html_e( 'Product Filters', 'my-slider' ); ?></h3>
				
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">
								<label for="woocommerce-categories"><?php esc_html_e( 'Categories', 'my-slider' ); ?></label>
							</th>
							<td>
								<?php
								if ( class_exists( 'WooCommerce' ) ) {
									$categories = get_terms( array(
										'taxonomy' => 'product_cat',
										'hide_empty' => false,
									) );
									if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
										echo '<select id="woocommerce-categories" name="woocommerce_settings[categories][]" multiple style="width: 100%; min-height: 100px;">';
										foreach ( $categories as $category ) {
											echo '<option value="' . esc_attr( $category->term_id ) . '">' . esc_html( $category->name ) . '</option>';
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
								<label for="woocommerce-colors"><?php esc_html_e( 'Colors', 'my-slider' ); ?></label>
							</th>
							<td>
								<?php
								if ( class_exists( 'WooCommerce' ) ) {
									$colors = get_terms( array(
										'taxonomy' => 'pa_color',
										'hide_empty' => false,
									) );
									if ( ! empty( $colors ) && ! is_wp_error( $colors ) ) {
										echo '<select id="woocommerce-colors" name="woocommerce_settings[colors][]" multiple style="width: 100%; min-height: 100px;">';
										foreach ( $colors as $color ) {
											echo '<option value="' . esc_attr( $color->term_id ) . '">' . esc_html( $color->name ) . '</option>';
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
								<label for="woocommerce-price-min"><?php esc_html_e( 'Price Range', 'my-slider' ); ?></label>
							</th>
							<td>
								<label>
									<?php esc_html_e( 'Min Price:', 'my-slider' ); ?>
									<input type="number" id="woocommerce-price-min" name="woocommerce_settings[price_min]" step="0.01" min="0" style="width: 100px;" />
								</label>
								<label style="margin-left: 20px;">
									<?php esc_html_e( 'Max Price:', 'my-slider' ); ?>
									<input type="number" id="woocommerce-price-max" name="woocommerce_settings[price_max]" step="0.01" min="0" style="width: 100px;" />
								</label>
								<p class="description"><?php esc_html_e( 'Leave empty to show all prices.', 'my-slider' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="woocommerce-on-sale"><?php esc_html_e( 'On Sale', 'my-slider' ); ?></label>
							</th>
							<td>
								<label>
									<input type="checkbox" id="woocommerce-on-sale" name="woocommerce_settings[on_sale]" value="1" />
									<?php esc_html_e( 'Show only products on sale', 'my-slider' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="woocommerce-limit"><?php esc_html_e( 'Number of Products', 'my-slider' ); ?></label>
							</th>
							<td>
								<input type="number" id="woocommerce-limit" name="woocommerce_settings[limit]" value="10" min="1" max="50" />
								<p class="description"><?php esc_html_e( 'Maximum number of products to display in the slider.', 'my-slider' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="woocommerce-orderby"><?php esc_html_e( 'Order By', 'my-slider' ); ?></label>
							</th>
							<td>
								<select id="woocommerce-orderby" name="woocommerce_settings[orderby]">
									<option value="date"><?php esc_html_e( 'Date', 'my-slider' ); ?></option>
									<option value="price"><?php esc_html_e( 'Price', 'my-slider' ); ?></option>
									<option value="popularity"><?php esc_html_e( 'Popularity', 'my-slider' ); ?></option>
									<option value="rating"><?php esc_html_e( 'Rating', 'my-slider' ); ?></option>
									<option value="title"><?php esc_html_e( 'Title', 'my-slider' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="woocommerce-order"><?php esc_html_e( 'Order', 'my-slider' ); ?></label>
							</th>
							<td>
								<select id="woocommerce-order" name="woocommerce_settings[order]">
									<option value="ASC"><?php esc_html_e( 'Ascending', 'my-slider' ); ?></option>
									<option value="DESC" selected><?php esc_html_e( 'Descending', 'my-slider' ); ?></option>
								</select>
							</td>
						</tr>
					</tbody>
				</table>
				
				<p class="submit">
					<button type="submit" class="button button-primary">
						<?php esc_html_e( 'Create Product Slider', 'my-slider' ); ?>
					</button>
					<button type="button" class="button myslider-modal-cancel">
						<?php esc_html_e( 'Cancel', 'my-slider' ); ?>
					</button>
				</p>
			</form>
		</div>
	</div>
</div>

