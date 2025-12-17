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
		add_action( 'wp_ajax_myslider_update_woocommerce_settings', array( $this, 'ajax_update_woocommerce_settings' ) );
		add_action( 'wp_ajax_myslider_get_woocommerce_products', array( $this, 'ajax_get_woocommerce_products' ) );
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
					'loading' => __( 'Loading...', 'my-slider' ),
					'product' => __( 'product', 'my-slider' ),
					'products' => __( 'products', 'my-slider' ),
					'noProducts' => __( 'No products match the current filters.', 'my-slider' ),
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
		
		$settings = json_decode( $slider['settings'], true );
		$slider_type = isset( $settings['slider_type'] ) ? $settings['slider_type'] : 'normal';
		
		// Check if this is a WooCommerce Product Slider
		if ( 'woocommerce' === $slider_type || ( isset( $_GET['type'] ) && 'woocommerce' === $_GET['type'] ) ) {
			$woocommerce_settings = isset( $settings['woocommerce'] ) ? $settings['woocommerce'] : array();
			include MY_SLIDER_PLUGIN_DIR . 'admin/views/woocommerce-slider-edit.php';
		} else {
			$slides = My_Slider_Database::get_slides( $slider_id );
			include MY_SLIDER_PLUGIN_DIR . 'admin/views/slider-edit.php';
		}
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
		$slider_type = isset( $_POST['slider_type'] ) ? sanitize_text_field( $_POST['slider_type'] ) : 'normal';
		$settings = isset( $_POST['settings'] ) ? $_POST['settings'] : array();
		
		if ( empty( $name ) ) {
			wp_send_json_error( array( 'message' => __( 'Slider name is required.', 'my-slider' ) ) );
		}
		
		// Handle WooCommerce Product Slider settings
		if ( 'woocommerce' === $slider_type ) {
			$woocommerce_settings = isset( $_POST['woocommerce_settings'] ) ? $_POST['woocommerce_settings'] : array();
			
			// Sanitize WooCommerce settings
			$sanitized_wc_settings = array();
			
			if ( isset( $woocommerce_settings['categories'] ) && is_array( $woocommerce_settings['categories'] ) ) {
				$sanitized_wc_settings['categories'] = array_map( 'intval', $woocommerce_settings['categories'] );
			}
			
			if ( isset( $woocommerce_settings['colors'] ) && is_array( $woocommerce_settings['colors'] ) ) {
				$sanitized_wc_settings['colors'] = array_map( 'intval', $woocommerce_settings['colors'] );
			}
			
			if ( isset( $woocommerce_settings['price_min'] ) ) {
				$sanitized_wc_settings['price_min'] = floatval( $woocommerce_settings['price_min'] );
			}
			
			if ( isset( $woocommerce_settings['price_max'] ) ) {
				$sanitized_wc_settings['price_max'] = floatval( $woocommerce_settings['price_max'] );
			}
			
			// Handle on_sale checkbox - explicitly set to false if not checked
		$sanitized_wc_settings['on_sale'] = false;
		if ( isset( $woocommerce_settings['on_sale'] ) ) {
			// Check if it's "1", 1, true, or "true"
			$on_sale_value = $woocommerce_settings['on_sale'];
			$sanitized_wc_settings['on_sale'] = ( $on_sale_value === '1' || $on_sale_value === 1 || $on_sale_value === true || $on_sale_value === 'true' );
		}
			$sanitized_wc_settings['limit'] = isset( $woocommerce_settings['limit'] ) ? intval( $woocommerce_settings['limit'] ) : 10;
			$sanitized_wc_settings['orderby'] = isset( $woocommerce_settings['orderby'] ) ? sanitize_text_field( $woocommerce_settings['orderby'] ) : 'date';
			$sanitized_wc_settings['order'] = isset( $woocommerce_settings['order'] ) ? sanitize_text_field( $woocommerce_settings['order'] ) : 'DESC';
			
			$settings['slider_type'] = 'woocommerce';
			$settings['woocommerce'] = $sanitized_wc_settings;
		} else {
			$settings['slider_type'] = 'normal';
		}
		
		// Generate unique shortcode
		$shortcode = 'myslider_' . uniqid();
		
		$slider_id = My_Slider_Database::create_slider( array(
			'name' => $name,
			'shortcode' => $shortcode,
			'settings' => $settings,
		) );
		
		if ( $slider_id ) {
			$redirect_url = admin_url( 'admin.php?page=my-slider&action=edit&slider_id=' . $slider_id );
			if ( 'woocommerce' === $slider_type ) {
				$redirect_url = admin_url( 'admin.php?page=my-slider&action=edit&slider_id=' . $slider_id . '&type=woocommerce' );
			}
			
			wp_send_json_success( array(
				'slider_id' => $slider_id,
				'shortcode' => $shortcode,
				'redirect' => $redirect_url,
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
		
		// Get current slider to preserve slider_type and woocommerce settings
		$current_slider = My_Slider_Database::get_slider( $slider_id );
		$current_settings = $current_slider ? json_decode( $current_slider['settings'], true ) : array();
		if ( ! is_array( $current_settings ) ) {
			$current_settings = array();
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
		
		// Preserve slider_type and woocommerce settings from current slider
		if ( isset( $current_settings['slider_type'] ) ) {
			$default_settings['slider_type'] = $current_settings['slider_type'];
		}
		if ( isset( $current_settings['woocommerce'] ) ) {
			$default_settings['woocommerce'] = $current_settings['woocommerce'];
		}
		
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
			if ( isset( $settings['show_name'] ) ) {
				$final_settings['show_name'] = filter_var( $settings['show_name'], FILTER_VALIDATE_BOOLEAN );
			}
			
			// Ensure speed is a number
			if ( isset( $settings['speed'] ) ) {
				$final_settings['speed'] = intval( $settings['speed'] );
			}
			
			// Sanitize effect and height
			if ( isset( $settings['effect'] ) ) {
				$final_settings['effect'] = sanitize_text_field( $settings['effect'] );
			}
			if ( isset( $settings['custom_class'] ) ) {
				$final_settings['custom_class'] = sanitize_text_field( $settings['custom_class'] );
			}
			if ( isset( $settings['height'] ) ) {
				$height_value = sanitize_text_field( $settings['height'] );
				// If custom height with vh, validate and format it
				if ( preg_match( '/^(\d+)vh$/i', $height_value, $matches ) ) {
					$vh = intval( $matches[1] );
					// Clamp between 10 and 100
					$vh = max( 10, min( 100, $vh ) );
					$final_settings['height'] = $vh . 'vh';
				} elseif ( in_array( $height_value, array( 'fixed', 'full', 'auto' ), true ) ) {
					$final_settings['height'] = $height_value;
				} else {
					$final_settings['height'] = 'fixed';
				}
			}
			
			// Preserve WooCommerce slider settings (slides_per_view, space_between, etc.)
			if ( isset( $settings['slides_per_view'] ) && is_array( $settings['slides_per_view'] ) ) {
				$final_settings['slides_per_view'] = array(
					'desktop' => isset( $settings['slides_per_view']['desktop'] ) ? floatval( $settings['slides_per_view']['desktop'] ) : 4,
					'tablet' => isset( $settings['slides_per_view']['tablet'] ) ? floatval( $settings['slides_per_view']['tablet'] ) : 3,
					'mobile' => isset( $settings['slides_per_view']['mobile'] ) ? floatval( $settings['slides_per_view']['mobile'] ) : 1,
				);
			}
			
			if ( isset( $settings['space_between'] ) ) {
				$final_settings['space_between'] = intval( $settings['space_between'] );
			}
			
			if ( isset( $settings['speed_transition'] ) ) {
				$final_settings['speed_transition'] = intval( $settings['speed_transition'] );
			}
			
			if ( isset( $settings['grab_cursor'] ) ) {
				$final_settings['grab_cursor'] = filter_var( $settings['grab_cursor'], FILTER_VALIDATE_BOOLEAN );
			}
			
			if ( isset( $settings['centered_slides'] ) ) {
				$final_settings['centered_slides'] = filter_var( $settings['centered_slides'], FILTER_VALIDATE_BOOLEAN );
			}
			
			if ( isset( $settings['navigation_type'] ) ) {
				$final_settings['navigation_type'] = sanitize_text_field( $settings['navigation_type'] );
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
	
	/**
	 * AJAX: Update WooCommerce settings
	 */
	public function ajax_update_woocommerce_settings() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		$slider_id = isset( $_POST['slider_id'] ) ? intval( $_POST['slider_id'] ) : 0;
		
		if ( ! $slider_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slider ID.', 'my-slider' ) ) );
		}
		
		// Get current slider settings
		$slider = My_Slider_Database::get_slider( $slider_id );
		if ( ! $slider ) {
			wp_send_json_error( array( 'message' => __( 'Slider not found.', 'my-slider' ) ) );
		}
		
		$settings = json_decode( $slider['settings'], true );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		
		// Sanitize WooCommerce settings
		$woocommerce_settings = isset( $_POST['woocommerce_settings'] ) ? $_POST['woocommerce_settings'] : array();
		$sanitized_wc_settings = array();
		
		if ( isset( $woocommerce_settings['categories'] ) && is_array( $woocommerce_settings['categories'] ) ) {
			$sanitized_wc_settings['categories'] = array_map( 'intval', $woocommerce_settings['categories'] );
		}
		
		if ( isset( $woocommerce_settings['colors'] ) && is_array( $woocommerce_settings['colors'] ) ) {
			$sanitized_wc_settings['colors'] = array_map( 'intval', $woocommerce_settings['colors'] );
		}
		
		if ( isset( $woocommerce_settings['price_min'] ) && $woocommerce_settings['price_min'] !== '' ) {
			$sanitized_wc_settings['price_min'] = floatval( $woocommerce_settings['price_min'] );
		}
		
		if ( isset( $woocommerce_settings['price_max'] ) && $woocommerce_settings['price_max'] !== '' ) {
			$sanitized_wc_settings['price_max'] = floatval( $woocommerce_settings['price_max'] );
		}
		
		// Handle on_sale checkbox - explicitly set to false if not checked
		$sanitized_wc_settings['on_sale'] = false;
		if ( isset( $woocommerce_settings['on_sale'] ) ) {
			// Check if it's "1", 1, true, or "true"
			$on_sale_value = $woocommerce_settings['on_sale'];
			$sanitized_wc_settings['on_sale'] = ( $on_sale_value === '1' || $on_sale_value === 1 || $on_sale_value === true || $on_sale_value === 'true' );
		}
		$sanitized_wc_settings['limit'] = isset( $woocommerce_settings['limit'] ) ? intval( $woocommerce_settings['limit'] ) : 10;
		$sanitized_wc_settings['orderby'] = isset( $woocommerce_settings['orderby'] ) ? sanitize_text_field( $woocommerce_settings['orderby'] ) : 'date';
		$sanitized_wc_settings['order'] = isset( $woocommerce_settings['order'] ) ? sanitize_text_field( $woocommerce_settings['order'] ) : 'DESC';
		
		// Update settings
		$settings['woocommerce'] = $sanitized_wc_settings;
		
		$result = My_Slider_Database::update_slider( $slider_id, array(
			'settings' => $settings,
		) );
		
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'WooCommerce settings updated successfully.', 'my-slider' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update WooCommerce settings.', 'my-slider' ) ) );
		}
	}
	
	/**
	 * AJAX: Get WooCommerce products based on filter settings
	 */
	public function ajax_get_woocommerce_products() {
		check_ajax_referer( 'my-slider-admin', 'nonce' );
		
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'my-slider' ) ) );
		}
		
		if ( ! class_exists( 'WooCommerce' ) ) {
			wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'my-slider' ) ) );
		}
		
		// Get filter settings from POST
		$woocommerce_settings = isset( $_POST['woocommerce_settings'] ) ? $_POST['woocommerce_settings'] : array();
		
		// Build query args using WP_Query - this ensures all product types are included
		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1, // Get all matching products
			'fields'         => 'ids',
		);
		
		$tax_query = array( 'relation' => 'AND' );
		$meta_query = array();
		
		// Categories filter
		if ( isset( $woocommerce_settings['categories'] ) && is_array( $woocommerce_settings['categories'] ) && ! empty( $woocommerce_settings['categories'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => array_map( 'intval', $woocommerce_settings['categories'] ),
				'operator' => 'IN',
			);
		}
		
		// Colors filter (product attribute)
		if ( isset( $woocommerce_settings['colors'] ) && is_array( $woocommerce_settings['colors'] ) && ! empty( $woocommerce_settings['colors'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'pa_color',
				'field'    => 'term_id',
				'terms'    => array_map( 'intval', $woocommerce_settings['colors'] ),
				'operator' => 'IN',
			);
		}
		
		// Price range filter
		if ( isset( $woocommerce_settings['price_min'] ) && $woocommerce_settings['price_min'] !== '' ) {
			$min_price = floatval( $woocommerce_settings['price_min'] );
		} else {
			$min_price = 0;
		}
		
		if ( isset( $woocommerce_settings['price_max'] ) && $woocommerce_settings['price_max'] !== '' ) {
			$max_price = floatval( $woocommerce_settings['price_max'] );
		} else {
			$max_price = 999999;
		}
		
		if ( $min_price > 0 || $max_price < 999999 ) {
			$meta_query[] = array(
				'key'     => '_price',
				'value'   => array( $min_price, $max_price ),
				'compare' => 'BETWEEN',
				'type'    => 'DECIMAL',
			);
		}
		
		// On sale filter - check if explicitly set to true
		$on_sale_enabled = false;
		if ( isset( $woocommerce_settings['on_sale'] ) ) {
			$on_sale_value = $woocommerce_settings['on_sale'];
			$on_sale_enabled = ( $on_sale_value === true || $on_sale_value === '1' || $on_sale_value === 1 || $on_sale_value === 'true' );
		}
		
		if ( $on_sale_enabled ) {
			$on_sale_ids = wc_get_product_ids_on_sale();
			if ( ! empty( $on_sale_ids ) ) {
				if ( ! isset( $args['post__in'] ) ) {
					$args['post__in'] = $on_sale_ids;
				} else {
					$args['post__in'] = array_intersect( $args['post__in'], $on_sale_ids );
				}
			} else {
				// No products on sale, return empty result
				wp_send_json_success( array(
					'count'    => 0,
					'products' => array(),
				) );
				return;
			}
		}
		
		// Add tax query if we have any taxonomy filters
		if ( ! empty( $tax_query ) ) {
			// If we have more than just the relation, add the tax query
			if ( count( $tax_query ) > 1 ) {
				$args['tax_query'] = $tax_query;
			}
		}
		
		// Add meta query if we have price filters
		if ( ! empty( $meta_query ) ) {
			$args['meta_query'] = $meta_query;
		}
		
		// Execute query - WP_Query should include all product types by default
		// We don't filter by product_type taxonomy, so all types are included
		$query = new WP_Query( $args );
		
		$product_ids = $query->posts;
		$total_count = $query->found_posts;
		
		// Get product names
		$products = array();
		if ( ! empty( $product_ids ) ) {
			foreach ( $product_ids as $product_id ) {
				$product = wc_get_product( $product_id );
				if ( $product && is_a( $product, 'WC_Product' ) ) {
					$products[] = array(
						'id'   => $product_id,
						'name' => $product->get_name(),
					);
				}
			}
		}
		
		wp_reset_postdata();
		
		wp_send_json_success( array(
			'count'    => $total_count,
			'products' => $products,
		) );
	}
}

