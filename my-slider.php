<?php
/**
 * Plugin Name: MySlider
 * Plugin URI: https://example.com/my-slider
 * Description: A powerful WordPress slider plugin with multiple slide types, shortcode support, and Swiper.js integration.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: my-slider
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'MY_SLIDER_VERSION', '1.0.0' );
define( 'MY_SLIDER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MY_SLIDER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MY_SLIDER_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class
 */
class My_Slider {
	
	/**
	 * Instance of this class
	 *
	 * @var My_Slider
	 */
	private static $instance = null;
	
	/**
	 * Get instance of this class
	 *
	 * @return My_Slider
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
		$this->load_dependencies();
		$this->init_hooks();
	}
	
	/**
	 * Load required files
	 */
	private function load_dependencies() {
		require_once MY_SLIDER_PLUGIN_DIR . 'includes/class-myslider-database.php';
		require_once MY_SLIDER_PLUGIN_DIR . 'includes/class-myslider-slide-types.php';
		require_once MY_SLIDER_PLUGIN_DIR . 'includes/class-myslider-admin.php';
		require_once MY_SLIDER_PLUGIN_DIR . 'includes/class-myslider-shortcode.php';
		require_once MY_SLIDER_PLUGIN_DIR . 'includes/class-myslider-frontend.php';
	}
	
	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		// Activation and deactivation hooks
		register_activation_hook( __FILE__, array( $this, 'activate' ) );
		register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
		
		// Initialize components
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}
	
	/**
	 * Initialize plugin components
	 */
	public function init() {
		// Initialize admin
		if ( is_admin() ) {
			My_Slider_Admin::get_instance();
		}
		
		// Initialize shortcode
		My_Slider_Shortcode::get_instance();
		
		// Initialize frontend
		My_Slider_Frontend::get_instance();
	}
	
	/**
	 * Plugin activation
	 */
	public function activate() {
		My_Slider_Database::create_tables();
		flush_rewrite_rules();
	}
	
	/**
	 * Plugin deactivation
	 */
	public function deactivate() {
		flush_rewrite_rules();
	}
}

/**
 * Initialize the plugin
 */
function my_slider_init() {
	return My_Slider::get_instance();
}

// Start the plugin
my_slider_init();

