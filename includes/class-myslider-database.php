<?php
/**
 * Database operations for MySlider
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Database class
 */
class My_Slider_Database {
	
	/**
	 * Get table name with prefix
	 *
	 * @param string $table Table name
	 * @return string
	 */
	private static function get_table_name( $table ) {
		global $wpdb;
		return $wpdb->prefix . 'myslider_' . $table;
	}
	
	/**
	 * Create database tables
	 */
	public static function create_tables() {
		global $wpdb;
		
		$charset_collate = $wpdb->get_charset_collate();
		
		// Sliders table
		$sliders_table = self::get_table_name( 'sliders' );
		$sliders_sql = "CREATE TABLE IF NOT EXISTS $sliders_table (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			name varchar(255) NOT NULL,
			shortcode varchar(100) NOT NULL,
			settings longtext,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY shortcode (shortcode)
		) $charset_collate;";
		
		// Slides table
		$slides_table = self::get_table_name( 'slides' );
		$slides_sql = "CREATE TABLE IF NOT EXISTS $slides_table (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			slider_id bigint(20) UNSIGNED NOT NULL,
			slide_type varchar(50) NOT NULL,
			slide_order int(11) NOT NULL DEFAULT 0,
			content longtext,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY slider_id (slider_id)
		) $charset_collate;";
		
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sliders_sql );
		dbDelta( $slides_sql );
	}
	
	/**
	 * Get all sliders
	 *
	 * @return array
	 */
	public static function get_all_sliders() {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		
		$results = $wpdb->get_results(
			"SELECT * FROM $table ORDER BY created_at DESC",
			ARRAY_A
		);
		
		return $results ? $results : array();
	}
	
	/**
	 * Get slider by ID
	 *
	 * @param int $slider_id Slider ID
	 * @return array|null
	 */
	public static function get_slider( $slider_id ) {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		
		$slider = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table WHERE id = %d",
				$slider_id
			),
			ARRAY_A
		);
		
		return $slider;
	}
	
	/**
	 * Get slider by shortcode
	 *
	 * @param string $shortcode Shortcode
	 * @return array|null
	 */
	public static function get_slider_by_shortcode( $shortcode ) {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		
		$slider = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table WHERE shortcode = %s",
				$shortcode
			),
			ARRAY_A
		);
		
		return $slider;
	}
	
	/**
	 * Create slider
	 *
	 * @param array $data Slider data
	 * @return int|false Slider ID or false on failure
	 */
	public static function create_slider( $data ) {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		
		$default_settings = array(
			'autoplay' => true,
			'speed' => 3000,
			'navigation' => true,
			'pagination' => true,
			'loop' => true,
			'effect' => 'slide',
			'height' => 'fixed',
		);
		
		$insert_data = array(
			'name' => sanitize_text_field( $data['name'] ),
			'shortcode' => sanitize_text_field( $data['shortcode'] ),
			'settings' => wp_json_encode( isset( $data['settings'] ) ? array_merge( $default_settings, $data['settings'] ) : $default_settings ),
		);
		
		$result = $wpdb->insert( $table, $insert_data );
		
		if ( $result ) {
			return $wpdb->insert_id;
		}
		
		return false;
	}
	
	/**
	 * Update slider
	 *
	 * @param int   $slider_id Slider ID
	 * @param array $data      Slider data
	 * @return bool
	 */
	public static function update_slider( $slider_id, $data ) {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		
		$update_data = array();
		
		if ( isset( $data['name'] ) ) {
			$update_data['name'] = sanitize_text_field( $data['name'] );
		}
		
		if ( isset( $data['settings'] ) ) {
			// Ensure boolean values are properly set
			$settings = $data['settings'];
			
			// Convert string "1" or "0" to boolean if needed
			if ( isset( $settings['autoplay'] ) ) {
				$settings['autoplay'] = filter_var( $settings['autoplay'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['navigation'] ) ) {
				$settings['navigation'] = filter_var( $settings['navigation'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['pagination'] ) ) {
				$settings['pagination'] = filter_var( $settings['pagination'], FILTER_VALIDATE_BOOLEAN );
			}
			if ( isset( $settings['loop'] ) ) {
				$settings['loop'] = filter_var( $settings['loop'], FILTER_VALIDATE_BOOLEAN );
			}
			
			$update_data['settings'] = wp_json_encode( $settings );
		}
		
		if ( empty( $update_data ) ) {
			return false;
		}
		
		$result = $wpdb->update(
			$table,
			$update_data,
			array( 'id' => $slider_id ),
			null,
			array( '%d' )
		);
		
		return false !== $result;
	}
	
	/**
	 * Delete slider
	 *
	 * @param int $slider_id Slider ID
	 * @return bool
	 */
	public static function delete_slider( $slider_id ) {
		global $wpdb;
		$table = self::get_table_name( 'sliders' );
		$slides_table = self::get_table_name( 'slides' );
		
		// Delete all slides first
		$wpdb->delete(
			$slides_table,
			array( 'slider_id' => $slider_id ),
			array( '%d' )
		);
		
		// Delete slider
		$result = $wpdb->delete(
			$table,
			array( 'id' => $slider_id ),
			array( '%d' )
		);
		
		return false !== $result;
	}
	
	/**
	 * Get slides by slider ID
	 *
	 * @param int $slider_id Slider ID
	 * @return array
	 */
	public static function get_slides( $slider_id ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		$slides = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $table WHERE slider_id = %d ORDER BY slide_order ASC, id ASC",
				$slider_id
			),
			ARRAY_A
		);
		
		return $slides ? $slides : array();
	}
	
	/**
	 * Get slide by ID
	 *
	 * @param int $slide_id Slide ID
	 * @return array|null
	 */
	public static function get_slide( $slide_id ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		$slide = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table WHERE id = %d",
				$slide_id
			),
			ARRAY_A
		);
		
		return $slide;
	}
	
	/**
	 * Create slide
	 *
	 * @param array $data Slide data
	 * @return int|false Slide ID or false on failure
	 */
	public static function create_slide( $data ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		// Get max order for this slider
		$max_order = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT MAX(slide_order) FROM $table WHERE slider_id = %d",
				$data['slider_id']
			)
		);
		
		$insert_data = array(
			'slider_id' => intval( $data['slider_id'] ),
			'slide_type' => sanitize_text_field( $data['slide_type'] ),
			'slide_order' => intval( $max_order ) + 1,
			'content' => wp_json_encode( $data['content'] ),
		);
		
		$result = $wpdb->insert( $table, $insert_data );
		
		if ( $result ) {
			return $wpdb->insert_id;
		}
		
		return false;
	}
	
	/**
	 * Update slide
	 *
	 * @param int   $slide_id Slide ID
	 * @param array $data     Slide data
	 * @return bool
	 */
	public static function update_slide( $slide_id, $data ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		$update_data = array();
		
		if ( isset( $data['slide_type'] ) ) {
			$update_data['slide_type'] = sanitize_text_field( $data['slide_type'] );
		}
		
		if ( isset( $data['content'] ) ) {
			$update_data['content'] = wp_json_encode( $data['content'] );
		}
		
		if ( isset( $data['slide_order'] ) ) {
			$update_data['slide_order'] = intval( $data['slide_order'] );
		}
		
		if ( empty( $update_data ) ) {
			return false;
		}
		
		$result = $wpdb->update(
			$table,
			$update_data,
			array( 'id' => $slide_id ),
			null,
			array( '%d' )
		);
		
		return false !== $result;
	}
	
	/**
	 * Delete slide
	 *
	 * @param int $slide_id Slide ID
	 * @return bool
	 */
	public static function delete_slide( $slide_id ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		$result = $wpdb->delete(
			$table,
			array( 'id' => $slide_id ),
			array( '%d' )
		);
		
		return false !== $result;
	}
	
	/**
	 * Update slide order
	 *
	 * @param array $slide_orders Array of slide_id => order
	 * @return bool
	 */
	public static function update_slide_orders( $slide_orders ) {
		global $wpdb;
		$table = self::get_table_name( 'slides' );
		
		foreach ( $slide_orders as $slide_id => $order ) {
			$wpdb->update(
				$table,
				array( 'slide_order' => intval( $order ) ),
				array( 'id' => intval( $slide_id ) ),
				array( '%d' ),
				array( '%d' )
			);
		}
		
		return true;
	}
}

