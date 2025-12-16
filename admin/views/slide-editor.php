<?php
/**
 * Slide editor template
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slide_types = My_Slider_Slide_Types::get_slide_types();
$field_definitions = My_Slider_Slide_Types::get_field_definitions();
?>

<form id="myslider-slide-editor-form">
	<input type="hidden" id="slide-id" name="slide_id" value="" />
	<input type="hidden" id="slider-id" name="slider_id" value="" />
	<input type="hidden" id="slide-type" name="slide_type" value="" />
	
	<div id="myslider-slide-editor-fields">
		<p class="myslider-editor-message">
			<?php esc_html_e( 'Please select a slide type first.', 'my-slider' ); ?>
		</p>
	</div>
	
	<p class="submit">
		<button type="submit" class="button button-primary">
			<?php esc_html_e( 'Save Slide', 'my-slider' ); ?>
		</button>
		<button type="button" class="button myslider-modal-cancel">
			<?php esc_html_e( 'Cancel', 'my-slider' ); ?>
		</button>
	</p>
</form>

<!-- Hidden container for field templates -->
<div id="myslider-field-templates" style="display: none;">
	<?php
	// Generate field templates for each field type
	foreach ( $field_definitions as $field_key => $field_def ) :
		if ( 'group' === $field_def['type'] ) {
			// Button group fields
			?>
			<div class="myslider-field-group" data-field="button">
				<h4><?php echo esc_html( $field_def['label'] ); ?></h4>
				<?php foreach ( $field_def['fields'] as $sub_key => $sub_field ) : ?>
					<p>
						<label>
							<strong><?php echo esc_html( $sub_field['label'] ); ?></strong>
							<?php if ( 'text' === $sub_field['type'] || 'url' === $sub_field['type'] ) : ?>
								<input type="<?php echo esc_attr( $sub_field['type'] ); ?>" name="content[button][<?php echo esc_attr( $sub_key ); ?>]" class="regular-text" placeholder="<?php echo esc_attr( isset( $sub_field['placeholder'] ) ? $sub_field['placeholder'] : '' ); ?>" />
							<?php elseif ( 'checkbox' === $sub_field['type'] ) : ?>
								<input type="checkbox" name="content[button][<?php echo esc_attr( $sub_key ); ?>]" value="1" />
							<?php endif; ?>
						</label>
					</p>
				<?php endforeach; ?>
			</div>
			<?php
		} else {
			// Regular fields
			?>
			<div class="myslider-field" data-field="<?php echo esc_attr( $field_key ); ?>">
				<p>
					<label>
						<strong><?php echo esc_html( $field_def['label'] ); ?></strong>
					</label>
					<?php if ( 'text' === $field_def['type'] || 'url' === $field_def['type'] ) : ?>
						<input type="<?php echo esc_attr( $field_def['type'] ); ?>" name="content[<?php echo esc_attr( $field_key ); ?>]" class="regular-text" placeholder="<?php echo esc_attr( isset( $field_def['placeholder'] ) ? $field_def['placeholder'] : '' ); ?>" />
					<?php elseif ( 'textarea' === $field_def['type'] ) : ?>
						<textarea name="content[<?php echo esc_attr( $field_key ); ?>]" class="large-text" rows="4" placeholder="<?php echo esc_attr( isset( $field_def['placeholder'] ) ? $field_def['placeholder'] : '' ); ?>"></textarea>
					<?php elseif ( 'image' === $field_def['type'] ) : ?>
						<div class="myslider-media-upload">
							<input type="hidden" name="content[<?php echo esc_attr( $field_key ); ?>]" class="myslider-media-id" value="" />
							<div class="myslider-media-preview"></div>
							<button type="button" class="button myslider-upload-image">
								<?php esc_html_e( 'Select Image', 'my-slider' ); ?>
							</button>
							<button type="button" class="button myslider-remove-image" style="display: none;">
								<?php esc_html_e( 'Remove Image', 'my-slider' ); ?>
							</button>
						</div>
					<?php elseif ( 'video' === $field_def['type'] ) : ?>
						<div class="myslider-media-upload">
							<input type="hidden" name="content[<?php echo esc_attr( $field_key ); ?>]" class="myslider-media-id" value="" />
							<div class="myslider-media-preview"></div>
							<button type="button" class="button myslider-upload-video">
								<?php esc_html_e( 'Select Video', 'my-slider' ); ?>
							</button>
							<button type="button" class="button myslider-remove-video" style="display: none;">
								<?php esc_html_e( 'Remove Video', 'my-slider' ); ?>
							</button>
						</div>
					<?php elseif ( 'select' === $field_def['type'] ) : ?>
						<select name="content[<?php echo esc_attr( $field_key ); ?>]">
							<?php foreach ( $field_def['options'] as $opt_value => $opt_label ) : ?>
								<option value="<?php echo esc_attr( $opt_value ); ?>"><?php echo esc_html( $opt_label ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'range' === $field_def['type'] ) : ?>
						<div style="display: flex; align-items: center; gap: 10px;">
							<input type="range" name="content[<?php echo esc_attr( $field_key ); ?>]" min="<?php echo esc_attr( $field_def['min'] ); ?>" max="<?php echo esc_attr( $field_def['max'] ); ?>" value="<?php echo esc_attr( isset( $field_def['default'] ) ? $field_def['default'] : $field_def['min'] ); ?>" style="flex: 1;" />
							<span class="myslider-range-value" style="min-width: 50px;"><?php echo esc_html( isset( $field_def['default'] ) ? $field_def['default'] : $field_def['min'] ); ?><?php echo esc_html( isset( $field_def['unit'] ) ? $field_def['unit'] : '' ); ?></span>
						</div>
					<?php elseif ( 'color' === $field_def['type'] ) : ?>
						<input type="color" name="content[<?php echo esc_attr( $field_key ); ?>]" value="<?php echo esc_attr( isset( $field_def['default'] ) ? $field_def['default'] : '#ffffff' ); ?>" />
					<?php endif; ?>
				</p>
			</div>
			<?php
		}
	endforeach;
	?>
</div>

