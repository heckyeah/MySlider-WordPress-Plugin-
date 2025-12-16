<?php
/**
 * Slide types definitions
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slide types class
 */
class My_Slider_Slide_Types {
	
	/**
	 * Get all available slide types
	 *
	 * @return array
	 */
	public static function get_slide_types() {
		return array(
			'background_video' => array(
				'label' => __( 'Background Video Slide', 'my-slider' ),
				'description' => __( 'Full-screen background video with overlay content', 'my-slider' ),
				'fields' => array( 'heading', 'text', 'button', 'video_url', 'video_file', 'overlay_opacity' ),
			),
			'image_only' => array(
				'label' => __( 'Image Only Slide', 'my-slider' ),
				'description' => __( 'Single image slide', 'my-slider' ),
				'fields' => array( 'image' ),
			),
			'text_on_image' => array(
				'label' => __( 'Text on Image Slide', 'my-slider' ),
				'description' => __( 'Image with text overlay', 'my-slider' ),
				'fields' => array( 'image', 'heading', 'text', 'button', 'text_position', 'overlay_opacity' ),
			),
			'text_and_image' => array(
				'label' => __( 'Text and Image Slide', 'my-slider' ),
				'description' => __( 'Split layout with text and image', 'my-slider' ),
				'fields' => array( 'image', 'heading', 'text', 'button', 'layout_direction' ),
			),
			'video_slide' => array(
				'label' => __( 'Video Slide', 'my-slider' ),
				'description' => __( 'Video as main content', 'my-slider' ),
				'fields' => array( 'video_url', 'video_file', 'heading', 'text', 'button' ),
			),
			'content_slide' => array(
				'label' => __( 'Content Slide', 'my-slider' ),
				'description' => __( 'Text-only slide with custom background', 'my-slider' ),
				'fields' => array( 'heading', 'text', 'button', 'background_color' ),
			),
		);
	}
	
	/**
	 * Get slide type definition
	 *
	 * @param string $type Slide type
	 * @return array|null
	 */
	public static function get_slide_type( $type ) {
		$types = self::get_slide_types();
		return isset( $types[ $type ] ) ? $types[ $type ] : null;
	}
	
	/**
	 * Get field definitions
	 *
	 * @return array
	 */
	public static function get_field_definitions() {
		return array(
			'heading' => array(
				'label' => __( 'Heading', 'my-slider' ),
				'type' => 'text',
				'placeholder' => __( 'Enter heading text', 'my-slider' ),
			),
			'text' => array(
				'label' => __( 'Text Content', 'my-slider' ),
				'type' => 'textarea',
				'placeholder' => __( 'Enter text content', 'my-slider' ),
			),
			'button' => array(
				'label' => __( 'Button', 'my-slider' ),
				'type' => 'group',
				'fields' => array(
					'button_text' => array(
						'label' => __( 'Button Text', 'my-slider' ),
						'type' => 'text',
						'placeholder' => __( 'Button text', 'my-slider' ),
					),
					'button_url' => array(
						'label' => __( 'Button URL', 'my-slider' ),
						'type' => 'url',
						'placeholder' => __( 'https://example.com', 'my-slider' ),
					),
					'button_target' => array(
						'label' => __( 'Open in new tab', 'my-slider' ),
						'type' => 'checkbox',
					),
				),
			),
			'image' => array(
				'label' => __( 'Image', 'my-slider' ),
				'type' => 'image',
			),
			'video_url' => array(
				'label' => __( 'Video URL (YouTube/Vimeo)', 'my-slider' ),
				'type' => 'url',
				'placeholder' => __( 'https://youtube.com/watch?v=... or https://vimeo.com/...', 'my-slider' ),
			),
			'video_file' => array(
				'label' => __( 'Video File', 'my-slider' ),
				'type' => 'video',
			),
			'overlay_opacity' => array(
				'label' => __( 'Overlay Opacity', 'my-slider' ),
				'type' => 'range',
				'min' => 0,
				'max' => 100,
				'default' => 40,
				'unit' => '%',
			),
			'text_position' => array(
				'label' => __( 'Text Position', 'my-slider' ),
				'type' => 'select',
				'options' => array(
					'top-left' => __( 'Top Left', 'my-slider' ),
					'top-center' => __( 'Top Center', 'my-slider' ),
					'top-right' => __( 'Top Right', 'my-slider' ),
					'center-left' => __( 'Center Left', 'my-slider' ),
					'center' => __( 'Center', 'my-slider' ),
					'center-right' => __( 'Center Right', 'my-slider' ),
					'bottom-left' => __( 'Bottom Left', 'my-slider' ),
					'bottom-center' => __( 'Bottom Center', 'my-slider' ),
					'bottom-right' => __( 'Bottom Right', 'my-slider' ),
				),
			),
			'layout_direction' => array(
				'label' => __( 'Layout Direction', 'my-slider' ),
				'type' => 'select',
				'options' => array(
					'left' => __( 'Text Left, Image Right', 'my-slider' ),
					'right' => __( 'Image Left, Text Right', 'my-slider' ),
				),
			),
			'background_color' => array(
				'label' => __( 'Background Color', 'my-slider' ),
				'type' => 'color',
				'default' => '#ffffff',
			),
		);
	}
	
	/**
	 * Get field definition
	 *
	 * @param string $field Field name
	 * @return array|null
	 */
	public static function get_field_definition( $field ) {
		$fields = self::get_field_definitions();
		return isset( $fields[ $field ] ) ? $fields[ $field ] : null;
	}
	
	/**
	 * Validate slide content
	 *
	 * @param string $type    Slide type
	 * @param array  $content Slide content
	 * @return array Validated content
	 */
	public static function validate_slide_content( $type, $content ) {
		$slide_type = self::get_slide_type( $type );
		
		if ( ! $slide_type ) {
			return array();
		}
		
		$validated = array();
		$fields = $slide_type['fields'];
		
		foreach ( $fields as $field ) {
			if ( 'button' === $field ) {
				$validated['button'] = array(
					'button_text' => isset( $content['button']['button_text'] ) ? sanitize_text_field( $content['button']['button_text'] ) : '',
					'button_url' => isset( $content['button']['button_url'] ) ? esc_url_raw( $content['button']['button_url'] ) : '',
					'button_target' => isset( $content['button']['button_target'] ) ? (bool) $content['button']['button_target'] : false,
				);
			} else {
				$field_def = self::get_field_definition( $field );
				if ( $field_def ) {
					switch ( $field_def['type'] ) {
						case 'text':
						case 'url':
							$validated[ $field ] = isset( $content[ $field ] ) ? sanitize_text_field( $content[ $field ] ) : '';
							break;
						case 'textarea':
							$validated[ $field ] = isset( $content[ $field ] ) ? sanitize_textarea_field( $content[ $field ] ) : '';
							break;
						case 'image':
						case 'video':
							$validated[ $field ] = isset( $content[ $field ] ) ? intval( $content[ $field ] ) : 0;
							break;
						case 'select':
							$validated[ $field ] = isset( $content[ $field ] ) && isset( $field_def['options'][ $content[ $field ] ] ) ? sanitize_text_field( $content[ $field ] ) : '';
							break;
						case 'range':
							$validated[ $field ] = isset( $content[ $field ] ) ? intval( $content[ $field ] ) : ( isset( $field_def['default'] ) ? $field_def['default'] : 0 );
							break;
						case 'color':
							$validated[ $field ] = isset( $content[ $field ] ) ? sanitize_hex_color( $content[ $field ] ) : ( isset( $field_def['default'] ) ? $field_def['default'] : '#ffffff' );
							break;
						case 'checkbox':
							$validated[ $field ] = isset( $content[ $field ] ) ? (bool) $content[ $field ] : false;
							break;
						default:
							$validated[ $field ] = isset( $content[ $field ] ) ? $content[ $field ] : '';
					}
				}
			}
		}
		
		return $validated;
	}
}

