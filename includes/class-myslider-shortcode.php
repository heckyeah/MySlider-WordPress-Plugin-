<?php
/**
 * Shortcode handler for MySlider
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode class
 */
class My_Slider_Shortcode {
	
	/**
	 * Instance of this class
	 *
	 * @var My_Slider_Shortcode
	 */
	private static $instance = null;
	
	/**
	 * Get instance of this class
	 *
	 * @return My_Slider_Shortcode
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
		add_shortcode( 'myslider', array( $this, 'render_shortcode' ) );
	}
	
	/**
	 * Render shortcode
	 *
	 * @param array $atts Shortcode attributes
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'id' => '',
		), $atts, 'myslider' );
		
		if ( empty( $atts['id'] ) ) {
			return '';
		}
		
		// Get slider by shortcode
		$slider = My_Slider_Database::get_slider_by_shortcode( $atts['id'] );
		
		if ( ! $slider ) {
			return '';
		}
		
		// Parse settings
		$settings = json_decode( $slider['settings'], true );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		
		// Check if this is a WooCommerce product slider
		$slider_type = isset( $settings['slider_type'] ) ? $settings['slider_type'] : 'normal';
		
		if ( 'woocommerce' === $slider_type ) {
			return $this->render_woocommerce_product_slider( $slider, $settings );
		}
		
		// Get slides for normal slider
		$slides = My_Slider_Database::get_slides( $slider['id'] );
		
		if ( empty( $slides ) ) {
			return '';
		}
		
		// Enqueue frontend assets
		My_Slider_Frontend::enqueue_assets();
		
		// Generate unique ID for this slider instance
		$slider_id = 'myslider-' . $slider['id'] . '-' . uniqid();
		
		// Build HTML
		ob_start();
		
		// Get custom class if set
		$custom_class = isset( $settings['custom_class'] ) ? sanitize_text_field( $settings['custom_class'] ) : '';
		$section_classes = 'myslider-section';
		if ( ! empty( $custom_class ) ) {
			// Sanitize and add custom classes
			$custom_classes = array_map( 'sanitize_html_class', explode( ' ', $custom_class ) );
			$section_classes .= ' ' . implode( ' ', $custom_classes );
		}
		?>
		<section class="<?php echo esc_attr( $section_classes ); ?>">
			<?php 
			// Check if slider name should be displayed
			$show_name = isset( $settings['show_name'] ) ? (bool) $settings['show_name'] : true; // Default to true for backward compatibility
			if ( $show_name && ! empty( $slider['name'] ) ) : 
			?>
				<div class="myslider-title-wrapper">
					<h2 class="myslider-title"><?php echo esc_html( $slider['name'] ); ?></h2>
				</div>
			<?php endif; ?>
			<?php
			// Get height setting
			$height_setting = isset( $settings['height'] ) ? $settings['height'] : 'fixed';
			$height_style = '';
			if ( 'full' === $height_setting ) {
				$height_style = 'height: 100vh;';
			} elseif ( preg_match( '/^(\d+)vh$/i', $height_setting, $matches ) ) {
				$vh_value = intval( $matches[1] );
				$height_style = 'height: ' . $vh_value . 'vh;';
			} else {
				$height_style = 'height: 600px;';
			}
			?>
			<div class="myslider-container" id="<?php echo esc_attr( $slider_id ); ?>" data-slider-id="<?php echo esc_attr( $slider['id'] ); ?>" data-settings="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>" data-height="<?php echo esc_attr( $height_setting ); ?>" style="<?php echo esc_attr( $height_style ); ?>">
			<div class="swiper myslider-swiper">
				<div class="swiper-wrapper">
					<?php foreach ( $slides as $slide ) : 
						$slide_content = json_decode( $slide['content'], true );
						$this->render_slide( $slide['slide_type'], $slide_content );
					?>
					<?php endforeach; ?>
				</div>
				
				<?php 
				// Check navigation setting - use explicit value if set, otherwise default to true
				$navigation_enabled = array_key_exists( 'navigation', $settings ) ? (bool) $settings['navigation'] : true;
				if ( $navigation_enabled ) : 
				?>
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
				<?php endif; ?>
				
				<?php 
				// Check pagination setting - use explicit value if set, otherwise default to true
				$pagination_enabled = array_key_exists( 'pagination', $settings ) ? (bool) $settings['pagination'] : true;
				if ( $pagination_enabled ) : 
				?>
					<div class="swiper-pagination"></div>
				<?php endif; ?>
			</div>
		</div>
		</section>
		<?php
		return ob_get_clean();
	}
	
	/**
	 * Render slide HTML
	 *
	 * @param string $type    Slide type
	 * @param array  $content Slide content
	 */
	private function render_slide( $type, $content ) {
		$content = $content ? $content : array();
		
		switch ( $type ) {
			case 'background_video':
				$this->render_background_video_slide( $content );
				break;
			case 'image_only':
				$this->render_image_only_slide( $content );
				break;
			case 'text_on_image':
				$this->render_text_on_image_slide( $content );
				break;
			case 'text_and_image':
				$this->render_text_and_image_slide( $content );
				break;
			case 'video_slide':
				$this->render_video_slide( $content );
				break;
			case 'content_slide':
				$this->render_content_slide( $content );
				break;
		}
	}
	
	/**
	 * Render background video slide
	 *
	 * @param array $content Slide content
	 */
	private function render_background_video_slide( $content ) {
		$video_url = isset( $content['video_url'] ) ? $content['video_url'] : '';
		$video_file = isset( $content['video_file'] ) ? $content['video_file'] : 0;
		$overlay_opacity = isset( $content['overlay_opacity'] ) ? intval( $content['overlay_opacity'] ) : 40;
		$heading = isset( $content['heading'] ) ? $content['heading'] : '';
		$text = isset( $content['text'] ) ? $content['text'] : '';
		$button = isset( $content['button'] ) ? $content['button'] : array();
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-background-video">
			<?php if ( $video_url ) : ?>
				<div class="myslider-video-background" data-video-url="<?php echo esc_url( $video_url ); ?>"></div>
			<?php elseif ( $video_file ) : 
				$video_attachment = wp_get_attachment_url( $video_file );
				if ( $video_attachment ) :
			?>
				<div class="myslider-video-background">
					<video autoplay muted loop playsinline>
						<source src="<?php echo esc_url( $video_attachment ); ?>" type="video/mp4">
						<?php
						// Try to detect video type
						$video_ext = strtolower( pathinfo( $video_attachment, PATHINFO_EXTENSION ) );
						if ( 'webm' === $video_ext ) :
						?>
							<source src="<?php echo esc_url( $video_attachment ); ?>" type="video/webm">
						<?php endif; ?>
					</video>
				</div>
			<?php 
				endif;
			endif; 
			?>
			<div class="myslider-overlay" style="opacity: <?php echo esc_attr( $overlay_opacity / 100 ); ?>;"></div>
			<div class="myslider-slide-content">
				<?php if ( $heading ) : ?>
					<h2 class="myslider-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="myslider-text"><?php echo wp_kses_post( nl2br( $text ) ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $button['button_text'] ) && ! empty( $button['button_url'] ) ) : ?>
					<a href="<?php echo esc_url( $button['button_url'] ); ?>" class="myslider-button" <?php echo ! empty( $button['button_target'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php echo esc_html( $button['button_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Render image only slide
	 *
	 * @param array $content Slide content
	 */
	private function render_image_only_slide( $content ) {
		$image_id = isset( $content['image'] ) ? intval( $content['image'] ) : 0;
		
		if ( ! $image_id ) {
			return;
		}
		
		$image_url = wp_get_attachment_image_url( $image_id, 'full' );
		$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-image-only">
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" />
		</div>
		<?php
	}
	
	/**
	 * Render text on image slide
	 *
	 * @param array $content Slide content
	 */
	private function render_text_on_image_slide( $content ) {
		$image_id = isset( $content['image'] ) ? intval( $content['image'] ) : 0;
		$text_position = isset( $content['text_position'] ) ? $content['text_position'] : 'center';
		$overlay_opacity = isset( $content['overlay_opacity'] ) ? intval( $content['overlay_opacity'] ) : 40;
		$heading = isset( $content['heading'] ) ? $content['heading'] : '';
		$text = isset( $content['text'] ) ? $content['text'] : '';
		$button = isset( $content['button'] ) ? $content['button'] : array();
		
		if ( ! $image_id ) {
			return;
		}
		
		$image_url = wp_get_attachment_image_url( $image_id, 'full' );
		$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-text-on-image myslider-text-position-<?php echo esc_attr( $text_position ); ?>">
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" />
			<div class="myslider-overlay" style="opacity: <?php echo esc_attr( $overlay_opacity / 100 ); ?>;"></div>
			<div class="myslider-slide-content">
				<?php if ( $heading ) : ?>
					<h2 class="myslider-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="myslider-text"><?php echo wp_kses_post( nl2br( $text ) ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $button['button_text'] ) && ! empty( $button['button_url'] ) ) : ?>
					<a href="<?php echo esc_url( $button['button_url'] ); ?>" class="myslider-button" <?php echo ! empty( $button['button_target'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php echo esc_html( $button['button_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Render text and image slide
	 *
	 * @param array $content Slide content
	 */
	private function render_text_and_image_slide( $content ) {
		$image_id = isset( $content['image'] ) ? intval( $content['image'] ) : 0;
		$layout_direction = isset( $content['layout_direction'] ) ? $content['layout_direction'] : 'left';
		$heading = isset( $content['heading'] ) ? $content['heading'] : '';
		$text = isset( $content['text'] ) ? $content['text'] : '';
		$button = isset( $content['button'] ) ? $content['button'] : array();
		
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
		$image_alt = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-text-and-image myslider-layout-<?php echo esc_attr( $layout_direction ); ?>">
			<div class="myslider-slide-inner">
				<div class="myslider-text-section">
					<?php if ( $heading ) : ?>
						<h2 class="myslider-heading"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<div class="myslider-text"><?php echo wp_kses_post( nl2br( $text ) ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $button['button_text'] ) && ! empty( $button['button_url'] ) ) : ?>
						<a href="<?php echo esc_url( $button['button_url'] ); ?>" class="myslider-button" <?php echo ! empty( $button['button_target'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo esc_html( $button['button_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>
				<?php if ( $image_url ) : ?>
					<div class="myslider-image-section">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" />
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Render video slide
	 *
	 * @param array $content Slide content
	 */
	private function render_video_slide( $content ) {
		$video_url = isset( $content['video_url'] ) ? $content['video_url'] : '';
		$video_file = isset( $content['video_file'] ) ? $content['video_file'] : 0;
		$heading = isset( $content['heading'] ) ? $content['heading'] : '';
		$text = isset( $content['text'] ) ? $content['text'] : '';
		$button = isset( $content['button'] ) ? $content['button'] : array();
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-video">
			<div class="myslider-video-slide-inner">
				<div class="myslider-video-section">
					<?php if ( $video_url ) : ?>
						<div class="myslider-video-embed" data-video-url="<?php echo esc_url( $video_url ); ?>"></div>
					<?php elseif ( $video_file ) : 
						$video_attachment = wp_get_attachment_url( $video_file );
					?>
						<video class="myslider-video-player" controls>
							<source src="<?php echo esc_url( $video_attachment ); ?>" type="video/mp4">
						</video>
					<?php endif; ?>
				</div>
				<?php if ( $heading || $text || ! empty( $button['button_text'] ) ) : ?>
					<div class="myslider-content-section">
						<?php if ( $heading ) : ?>
							<h2 class="myslider-heading"><?php echo esc_html( $heading ); ?></h2>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<div class="myslider-text"><?php echo wp_kses_post( nl2br( $text ) ); ?></div>
						<?php endif; ?>
						<?php if ( ! empty( $button['button_text'] ) && ! empty( $button['button_url'] ) ) : ?>
							<a href="<?php echo esc_url( $button['button_url'] ); ?>" class="myslider-button" <?php echo ! empty( $button['button_target'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php echo esc_html( $button['button_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Render content slide
	 *
	 * @param array $content Slide content
	 */
	private function render_content_slide( $content ) {
		$background_color = isset( $content['background_color'] ) ? $content['background_color'] : '#ffffff';
		$heading = isset( $content['heading'] ) ? $content['heading'] : '';
		$text = isset( $content['text'] ) ? $content['text'] : '';
		$button = isset( $content['button'] ) ? $content['button'] : array();
		
		?>
		<div class="swiper-slide myslider-slide myslider-slide-content" style="background-color: <?php echo esc_attr( $background_color ); ?>;">
			<div class="myslider-slide-content">
				<?php if ( $heading ) : ?>
					<h2 class="myslider-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="myslider-text"><?php echo wp_kses_post( nl2br( $text ) ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $button['button_text'] ) && ! empty( $button['button_url'] ) ) : ?>
					<a href="<?php echo esc_url( $button['button_url'] ); ?>" class="myslider-button" <?php echo ! empty( $button['button_target'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php echo esc_html( $button['button_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
	
	/**
	 * Render WooCommerce product slider
	 *
	 * @param array $slider   Slider data
	 * @param array $settings Slider settings
	 * @return string
	 */
	private function render_woocommerce_product_slider( $slider, $settings ) {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}
		
		$woocommerce_settings = isset( $settings['woocommerce'] ) ? $settings['woocommerce'] : array();
		
		// Ensure we have a valid settings array
		if ( ! is_array( $woocommerce_settings ) ) {
			$woocommerce_settings = array();
		}
		
		// Build query args using WP_Query - this ensures all product types are included
		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => isset( $woocommerce_settings['limit'] ) && $woocommerce_settings['limit'] > 0 ? intval( $woocommerce_settings['limit'] ) : 10,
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
		$min_price = isset( $woocommerce_settings['price_min'] ) && $woocommerce_settings['price_min'] !== '' ? floatval( $woocommerce_settings['price_min'] ) : 0;
		$max_price = isset( $woocommerce_settings['price_max'] ) && $woocommerce_settings['price_max'] !== '' ? floatval( $woocommerce_settings['price_max'] ) : 999999;
		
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
				// No products on sale, return empty
				return '';
			}
		}
		
		// Order by
		$orderby = isset( $woocommerce_settings['orderby'] ) ? $woocommerce_settings['orderby'] : 'date';
		$order = isset( $woocommerce_settings['order'] ) ? $woocommerce_settings['order'] : 'DESC';
		
		switch ( $orderby ) {
			case 'price':
				$args['meta_key'] = '_price';
				$args['orderby'] = 'meta_value_num';
				$args['order'] = $order;
				break;
			case 'popularity':
				$args['meta_key'] = 'total_sales';
				$args['orderby'] = 'meta_value_num';
				$args['order'] = $order;
				break;
			case 'rating':
				$args['meta_key'] = '_wc_average_rating';
				$args['orderby'] = 'meta_value_num';
				$args['order'] = $order;
				break;
			case 'title':
				$args['orderby'] = 'title';
				$args['order'] = $order;
				break;
			default:
				$args['orderby'] = 'date';
				$args['order'] = $order;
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
		
		// Execute query - WP_Query will include all product types by default
		// We don't filter by product_type taxonomy, so simple, variable, grouped, and external products are all included
		$query = new WP_Query( $args );
		
		if ( ! $query->have_posts() ) {
			wp_reset_postdata();
			return '';
		}
		
		// Enqueue frontend assets
		My_Slider_Frontend::enqueue_assets();
		
		// Generate unique ID for this slider instance
		$slider_id = 'myslider-' . $slider['id'] . '-' . uniqid();
		
		// Get height setting - default to auto for product sliders
		$height_setting = isset( $settings['height'] ) ? $settings['height'] : 'auto';
		$height_style = '';
		if ( 'full' === $height_setting ) {
			$height_style = 'height: 100vh;';
		} elseif ( preg_match( '/^(\d+)vh$/i', $height_setting, $matches ) ) {
			$vh_value = intval( $matches[1] );
			$height_style = 'height: ' . $vh_value . 'vh;';
		} elseif ( 'fixed' === $height_setting ) {
			$height_style = 'height: 600px;';
		}
		// For 'auto', no height style is set, letting content determine height
		
		// Determine navigation type
		$navigation_type = isset( $settings['navigation_type'] ) ? $settings['navigation_type'] : 'both';
		$show_navigation = ( 'both' === $navigation_type || 'arrows' === $navigation_type );
		$show_pagination = ( 'both' === $navigation_type || 'dots' === $navigation_type );
		
		ob_start();
		
		// Get custom class if set
		$custom_class = isset( $settings['custom_class'] ) ? sanitize_text_field( $settings['custom_class'] ) : '';
		$section_classes = 'myslider-section';
		if ( ! empty( $custom_class ) ) {
			// Sanitize and add custom classes
			$custom_classes = array_map( 'sanitize_html_class', explode( ' ', $custom_class ) );
			$section_classes .= ' ' . implode( ' ', $custom_classes );
		}
		?>
		<section class="<?php echo esc_attr( $section_classes ); ?>">
			<?php 
			// Check if slider name should be displayed
			$show_name = isset( $settings['show_name'] ) ? (bool) $settings['show_name'] : true; // Default to true for backward compatibility
			if ( $show_name && ! empty( $slider['name'] ) ) : 
			?>
				<div class="myslider-title-wrapper">
					<h2 class="myslider-title"><?php echo esc_html( $slider['name'] ); ?></h2>
				</div>
			<?php endif; ?>
			<div class="myslider-container myslider-woocommerce front-page-product-slider" id="<?php echo esc_attr( $slider_id ); ?>" data-slider-id="<?php echo esc_attr( $slider['id'] ); ?>" data-settings="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>" data-height="<?php echo esc_attr( $height_setting ); ?>" style="<?php echo esc_attr( $height_style ); ?>">
			<div class="product-slider-container">
				<div class="swiper product-slider-swiper myslider-swiper">
					<div class="swiper-wrapper">
						<?php 
						while ( $query->have_posts() ) : $query->the_post(); 
							$product = wc_get_product( get_the_ID() );
							
							if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
								continue;
							}
						?>
							<div class="swiper-slide">
								<div class="product-slide-item">
									<?php
									// Product image
									$image_id = $product->get_image_id();
									if ( $image_id ) {
										$image_url = wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' );
										$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
										?>
										<div class="product-image">
											<a href="<?php echo esc_url( $product->get_permalink() ); ?>">
												<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ? $image_alt : $product->get_name() ); ?>" />
											</a>
											<?php if ( $product->is_on_sale() ) : ?>
												<span class="product-badge sale-badge"><?php esc_html_e( 'Sale', 'my-slider' ); ?></span>
											<?php endif; ?>
										</div>
										<?php
									}
									?>
									<div class="product-info">
										<h3 class="product-title">
											<a href="<?php echo esc_url( $product->get_permalink() ); ?>">
												<?php echo esc_html( $product->get_name() ); ?>
											</a>
										</h3>
										<div class="product-price">
											<?php echo $product->get_price_html(); ?>
										</div>
									</div>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
					
					<?php if ( $show_navigation ) : ?>
						<div class="swiper-button-next"></div>
						<div class="swiper-button-prev"></div>
					<?php endif; ?>
					
					<?php if ( $show_pagination ) : ?>
						<div class="swiper-pagination"></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		</section>
		<?php
		wp_reset_postdata();
		return ob_get_clean();
	}
}

