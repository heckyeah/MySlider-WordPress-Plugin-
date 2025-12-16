<?php
/**
 * Admin interface for MySlider
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin class
 */
class My_Slider_Admin {
	
	/**
	 * Instance of this class
	 *
	 * @var My_Slider_Admin
	 */
	private static $instance = null;
	
	/**
	 * Get instance of this class
	 *
	 * @return My_Slider_Admin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}
	
	/**
	 * Constructor
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_ajax_myslider_create_slider', array( $this, 'ajax_create_slider' ) );
		add_action( 'wp_ajax_myslider_update_slider', array( $this, 'ajax_update_slider' ) );
		add_action( 'wp_ajax_myslider_delete_slider', array( $this, 'ajax_delete_slider' ) );
		add_action( 'wp_ajax_myslider_create_slide', array( $this, 'ajax_create_slide' ) );
		add_action( 'wp_ajax_myslider_update_slide', array( $this, 'ajax_update_slide' ) );
		add_action( 'wp_ajax_myslider_delete_slide', array( $this, 'ajax_delete_slide' ) );
		add_action( 'wp_ajax_myslider_reorder_slides', array( $this, 'ajax_reorder_slides' ) );
		add_action( 'wp_ajax_myslider_get_slide', array( $this, 'ajax_get_slide' ) );
		add_action( 'wp_ajax_myslider_get_attachment_url', array( $this, 'ajax_get_attachment_url' ) );
	}
	
	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'MySlider', 'my-slider' ),
			__( 'MySlider', 'my-slider' ),
			'manage_options',
			'my-slider',
			array( $this, 'render_slider_list_page' ),
			'dashicons-slides',
			30
		);
		
		add_submenu_page(
			'my-slider',
			__( 'All Sliders', 'my-slider' ),
			__( 'All Sliders', 'my-slider' ),
			'manage_options',
			'my-slider',
			array( $this, 'render_slider_list_page' )
		);
	}
	
	/**
	 * Enqueue admin assets
	 *
	 * @param string $hook Current admin page hook
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( strpos( $hook, 'my-slider' ) === false ) {
			return;
		}
		
		wp_enqueue_media();
		wp_enqueue_style(
			'my-slider-admin',
			MY_SLIDER_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			MY_SLIDER_VERSION
		);
		
		wp_enqueue_script(
			'my-slider-admin',
			MY_SLIDER_PLUGIN_URL . 'admin/js/admin.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			MY_SLIDER_VERSION,
			true
		);
		
		wp_localize_script(
			'my-slider-admin',
			'mySliderAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'my-slider-admin' ),
				'strings' => array(
					'confirmDelete' => __( 'Are you sure you want to delete this?', 'my-slider' ),
					'slideSaved' => __( 'Slide saved successfully!', 'my-slider' ),
					'sliderSaved' => __( 'Slider saved successfully!', 'my-slider' ),
					'error' => __( 'An error occurred. Please try again.', 'my-slider' ),
				),
			)
		);
	}
	
	/**
	 * Render slider list page
	 */
	public function render_slider_list_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		
		$action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
		$slider_id = isset( $_GET['slider_id'] ) ? intval( $_GET['slider_id'] ) : 0;
		
		if ( 'edit' === $action && $slider_id ) {
			$this->render_slider_edit_page( $slider_id );
		} else {
			$this->render_slider_list();
		}
	}
	
	/**
	 * Render slider list
	 */
	private function render_slider_list() {
		$sliders = My_Slider_Database::get_all_sliders();
		include MY_SLIDER_PLUGIN_DIR . 'admin/views/slider-list.php';
	}
	
	/**
	 * Render slider edit page
	 *
	 * @param int $slider_id Slider ID
	 */
	private function render_slider_edit_page( $slider_id ) {
		$slider = My_Slider_Database::get_slider( $slider_id );
		
		if ( ! $slider ) {
			wp_die( __( 'Slider not found.', 'my-slider' ) );
		}
		
		$slides = My_Slider_Database::get_slides( $slider_id );
		$settings = json_decode( $slider['settings'], true );
		
		include MY_SLIDER_PLUGIN_DIR . 'admin/views/slider-edit.php';
	}
	
	/**
	 * AJAX: Create slider
	 */
	public function ajax_create_slider() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
		$settings = isset( $_POST['settings'] ) ? $_POST['settings'] : array();
		
		if ( empty( $name ) ) {
			wp_send_json_error( array( 'message' => __( 'Slider name is required.', 'my-slider' ) ) );
		}
		
		// Generate unique shortcode
		$shortcode = 'myslider_' . uniqid();
		
		$slider_id = My_Slider_Database::create_slider( array(
			'name' => $name,
			'shortcode' => $shortcode,
			'settings' => $settings,
		) );
		
		if ( $slider_id ) {
			wp_send_json_success( array(
				'slider_id' => $slider_id,
				'shortcode' => $shortcode,
				'redirect' => admin_url( 'admin.php?page=my-slider&action=edit&slider_id=' . $slider_id ),
			) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to create slider.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Update slider
	 */
	public function ajax_update_slider() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slider_id = isset( $_POST['slider_id'] ) ? intval( $_POST['slider_id'] ) : 0;
		$name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
		
		if ( ! $slider_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slider ID.', 'my-slider' ) ) );
		}
		
		// Get settings - try JSON string first, then fallback to array
		$settings = array();
		if ( isset( $_POST['settings_json'] ) && ! empty( $_POST['settings_json'] ) ) {
			$settings = json_decode( stripslashes( $_POST['settings_json'] ), true );
			if ( ! is_array( $settings ) ) {
				$settings = array();
			}
		} elseif ( isset( $_POST['settings'] ) && is_array( $_POST['settings'] ) ) {
			$settings = $_POST['settings'];
		}
		
		// Ensure all settings are properly formatted and always include all fields
		$default_settings = array(
			'autoplay' => true,
			'speed' => 3000,
			'navigation' => true,
			'pagination' => true,
			'loop' => true,
			'effect' => 'slide',
			'height' => 'fixed',
		);
		
		// Merge with defaults, then override with submitted values
		$final_settings = $default_settings;
		if ( ! empty( $settings ) && is_array( $settings ) ) {
			// Convert checkbox values to proper booleans
			if ( isset( $settings['autoplay'] ) ) {
				$final_settings['autoplay'] = filter_var( $settings['autoplay'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['navigation'] ) ) {
				$final_settings['navigation'] = filter_var( $settings['navigation'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['pagination'] ) ) {
				$final_settings['pagination'] = filter_var( $settings['pagination'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['loop'] ) ) {
				$final_settings['loop'] = filter_var( $settings['loop'], FILTER_VALIDATE_BOOLEAN );
			}
			
			// Ensure speed is a number
			if ( isset( $settings['speed'] ) ) {
				$final_settings['speed'] = intval( $settings['speed'] );
			}
			
			// Sanitize effect and height
			if ( isset( $settings['effect'] ) ) {
				$final_settings['effect'] = sanitize_text_field( $settings['effect'] );
			}
			if ( isset( $settings['height'] ) ) {
				$height_value = sanitize_text_field( $settings['height'] );
				// If custom height with vh, validate and format it
				if ( preg_match( '/^(\d+)vh$/i', $height_value, $matches ) ) {
					$vh = intval( $matches[1] );
					// Clamp between 10 and 100
					$vh = max( 10, min( 100, $vh ) );
					$final_settings['height'] = $vh . 'vh';
				} elseif ( in_array( $height_value, array( 'fixed', 'full' ), true ) ) {
					$final_settings['height'] = $height_value;
				} else {
					$final_settings['height'] = 'fixed';
				}
			}
		}
		$settings = $final_settings;
		
		$update_data = array();
		if ( ! empty( $name ) ) {
			$update_data['name'] = $name;
		}
		if ( ! empty( $settings ) ) {
			$update_data['settings'] = $settings;
		}
		
		$result = My_Slider_Database::update_slider( $slider_id, $update_data );
		
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Slider updated successfully.', 'my-slider' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update slider.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Delete slider
	 */
	public function ajax_delete_slider() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slider_id = isset( $_POST['slider_id'] ) ? intval( $_POST['slider_id'] ) : 0;
		
		if ( ! $slider_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slider ID.', 'my-slider' ) ) );
		}
		
		$result = My_Slider_Database::delete_slider( $slider_id );
		
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Slider deleted successfully.', 'my-slider' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to delete slider.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Create slide
	 */
	public function ajax_create_slide() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slider_id = isset( $_POST['slider_id'] ) ? intval( $_POST['slider_id'] ) : 0;
		$slide_type = isset( $_POST['slide_type'] ) ? sanitize_text_field( $_POST['slide_type'] ) : '';
		
		// Parse content from POST data
		$content = $this->parse_slide_content_from_post();
		
		if ( ! $slider_id || ! $slide_type ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data.', 'my-slider' ) ) );
		}
		
		$validated_content = My_Slider_Slide_Types::validate_slide_content( $slide_type, $content );
		
		$slide_id = My_Slider_Database::create_slide( array(
			'slider_id' => $slider_id,
			'slide_type' => $slide_type,
			'content' => $validated_content,
		) );
		
		if ( $slide_id ) {
			$slide = My_Slider_Database::get_slide( $slide_id );
			wp_send_json_success( array(
				'slide_id' => $slide_id,
				'slide' => $slide,
			) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to create slide.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Update slide
	 */
	public function ajax_update_slide() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slide_id = isset( $_POST['slide_id'] ) ? intval( $_POST['slide_id'] ) : 0;
		$slide_type = isset( $_POST['slide_type'] ) ? sanitize_text_field( $_POST['slide_type'] ) : '';
		
		// Parse content from POST data
		$content = $this->parse_slide_content_from_post();
		
		if ( ! $slide_id || ! $slide_type ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data.', 'my-slider' ) ) );
		}
		
		$validated_content = My_Slider_Slide_Types::validate_slide_content( $slide_type, $content );
		
		$result = My_Slider_Database::update_slide( $slide_id, array(
			'slide_type' => $slide_type,
			'content' => $validated_content,
		) );
		
		if ( $result ) {
			$slide = My_Slider_Database::get_slide( $slide_id );
			wp_send_json_success( array(
				'slide' => $slide,
				'message' => __( 'Slide updated successfully.', 'my-slider' ),
			) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update slide.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * Parse slide content from POST data
	 *
	 * @return array
	 */
	private function parse_slide_content_from_post() {
		$content = array();
		
		// First, check if content is already a nested array (PHP auto-parsed it)
		if ( isset( $_POST['content'] ) && is_array( $_POST['content'] ) ) {
			// Check if it has nested button structure
			if ( isset( $_POST['content']['button'] ) && is_array( $_POST['content']['button'] ) ) {
				$content = $_POST['content'];
			} else {
				// It's a flat array, use it as base
				$content = $_POST['content'];
			}
		}
		
		// Parse from flat POST keys like content[button][button_text]
		// This handles the case where jQuery sends data as flat bracket notation
		foreach ( $_POST as $key => $value ) {
			if ( strpos( $key, 'content[' ) === 0 ) {
				// Handle nested structure like content[button][button_text]
				if ( preg_match( '/^content\[button\]\[([^\]]+)\]$/', $key, $matches ) ) {
					if ( ! isset( $content['button'] ) ) {
						$content['button'] = array();
					}
					$sub_key = $matches[1];
					if ( $sub_key === 'button_target' ) {
						$content['button'][ $sub_key ] = (bool) $value;
					} else {
						$content['button'][ $sub_key ] = sanitize_text_field( $value );
					}
				} elseif ( preg_match( '/^content\[([^\]]+)\]$/', $key, $matches ) ) {
					// Handle simple content[key] - but skip if it's already set from array
					$content_key = $matches[1];
					// Only set if not already set or if it's a button field (which we handle separately)
					if ( $content_key !== 'button' && ! isset( $content[ $content_key ] ) ) {
						// Sanitize based on expected type
						if ( in_array( $content_key, array( 'image', 'video_file' ), true ) ) {
							$content[ $content_key ] = intval( $value );
						} elseif ( $content_key === 'text' ) {
							$content[ $content_key ] = sanitize_textarea_field( $value );
						} else {
							$content[ $content_key ] = sanitize_text_field( $value );
						}
					}
				}
			}
		}
		
		return $content;
	}
	
	/**
	 * AJAX: Delete slide
	 */
	public function ajax_delete_slide() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slide_id = isset( $_POST['slide_id'] ) ? intval( $_POST['slide_id'] ) : 0;
		
		if ( ! $slide_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slide ID.', 'my-slider' ) ) );
		}
		
		$result = My_Slider_Database::delete_slide( $slide_id );
		
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Slide deleted successfully.', 'my-slider' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to delete slide.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Reorder slides
	 */
	public function ajax_reorder_slides() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slide_orders = isset( $_POST['slide_orders'] ) ? $_POST['slide_orders'] : array();
		
		if ( empty( $slide_orders ) || ! is_array( $slide_orders ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data.', 'my-slider' ) ) );
		}
		
		$result = My_Slider_Database::update_slide_orders( $slide_orders );
		
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Slides reordered successfully.', 'my-slider' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to reorder slides.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Get slide
	 */
	public function ajax_get_slide() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slide_id = isset( $_POST['slide_id'] ) ? intval( $_POST['slide_id'] ) : 0;
		
		if ( ! $slide_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slide ID.', 'my-slider' ) ) );
		}
		
		$slide = My_Slider_Database::get_slide( $slide_id );
		
		if ( $slide ) {
			wp_send_json_success( array( 'slide' => $slide ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Slide not found.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Get attachment URL
	 */
	public function ajax_get_attachment_url() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$attachment_id = isset( $_POST['attachment_id'] ) ? intval( $_POST['attachment_id'] ) : 0;
		
		if ( ! $attachment_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid attachment ID.', 'my-slider' ) ) );
		}
		
		$url = wp_get_attachment_url( $attachment_id );
		
		if ( $url ) {
			wp_send_json_success( array( 'url' => $url ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Attachment not found.', 'my-slider' ) ) );
		}
	}
}

