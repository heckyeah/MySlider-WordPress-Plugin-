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
		
		// Get slides
		$slides = My_Slider_Database::get_slides( $slider['id'] );
		
		if ( empty( $slides ) ) {
			return '';
		}
		
		// Parse settings
		$settings = json_decode( $slider['settings'], true );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		
		// Enqueue frontend assets
		My_Slider_Frontend::enqueue_assets();
		
		// Generate unique ID for this slider instance
		$slider_id = 'myslider-' . $slider['id'] . '-' . uniqid();
		
		// Build HTML
		ob_start();
		?>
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
}

