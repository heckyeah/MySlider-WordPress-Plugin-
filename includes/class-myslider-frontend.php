<?php
/**
 * Frontend display for MySlider
 *
 * @package My_Slider
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Frontend class
 */
class My_Slider_Frontend {
	
	/**
	 * Instance of this class
	 *
	 * @var My_Slider_Frontend
	 */
	private static $instance = null;
	
	/**
	 * Assets enqueued flag
	 *
	 * @var bool
	 */
	private static $assets_enqueued = false;
	
	/**
	 * Get instance of this class
	 *
	 * @return My_Slider_Frontend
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
		add_action( 'wp_footer', array( $this, 'init_sliders' ) );
	}
	
	/**
	 * Enqueue frontend assets
	 */
	public static function enqueue_assets() {
		if ( self::$assets_enqueued ) {
			return;
		}
		
		// Swiper CSS - Using CDN
		wp_enqueue_style(
			'swiper',
			'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
			array(),
			'11.0.0'
		);
		
		// Custom frontend CSS
		wp_enqueue_style(
			'my-slider-frontend',
			MY_SLIDER_PLUGIN_URL . 'public/css/frontend.css',
			array( 'swiper' ),
			MY_SLIDER_VERSION
		);
		
		// Swiper JS - Using CDN
		wp_enqueue_script(
			'swiper',
			'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
			array(),
			'11.0.0',
			true
		);
		
		// Custom frontend JS
		wp_enqueue_script(
			'my-slider-frontend',
			MY_SLIDER_PLUGIN_URL . 'public/js/frontend.js',
			array( 'swiper' ),
			MY_SLIDER_VERSION,
			true
		);
		
		self::$assets_enqueued = true;
	}
	
	/**
	 * Initialize sliders in footer
	 */
	public function init_sliders() {
		?>
		<script type="text/javascript">
		(function() {
			// Helper functions
			function getYouTubeVideoId(url) {
				if (!url) return null;
				var patterns = [
					/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/,
					/youtube\.com\/.*[?&]v=([^&\n?#]+)/,
					/youtu\.be\/([^&\n?#]+)/
				];
				for (var i = 0; i < patterns.length; i++) {
					var match = url.match(patterns[i]);
					if (match && match[1]) return match[1];
				}
				return null;
			}
			
			function getVimeoVideoId(url) {
				if (!url) return null;
				var match = url.match(/(?:vimeo\.com\/)(?:.*\/)?([0-9]+)/);
				return match && match[1] ? match[1] : null;
			}
			
			function initVideoBackgrounds() {
				var videoBackgrounds = document.querySelectorAll('.myslider-video-background[data-video-url]');
				videoBackgrounds.forEach(function(videoBg) {
					if (videoBg.querySelector('iframe')) return; // Already processed
					
					var videoUrl = videoBg.getAttribute('data-video-url');
					if (!videoUrl) return;
					
					var youtubeId = getYouTubeVideoId(videoUrl);
					var vimeoId = getVimeoVideoId(videoUrl);
					
					if (youtubeId) {
						var iframe = document.createElement('iframe');
						iframe.src = 'https://www.youtube.com/embed/' + youtubeId + '?autoplay=1&mute=1&loop=1&playlist=' + youtubeId + '&controls=0&showinfo=0&rel=0&iv_load_policy=3&modestbranding=1&playsinline=1&enablejsapi=1';
						iframe.setAttribute('frameborder', '0');
						iframe.setAttribute('allow', 'autoplay; encrypted-media');
						iframe.setAttribute('allowfullscreen', '');
						iframe.className = 'myslider-youtube-iframe';
						iframe.style.cssText = 'position: absolute; top: 50%; left: 50%; width: 100vw; height: 56.25vw; min-height: 100%; min-width: 177.77vh; transform: translate(-50%, -50%); pointer-events: none; z-index: 0;';
						videoBg.appendChild(iframe);
					} else if (vimeoId) {
						var iframe = document.createElement('iframe');
						iframe.src = 'https://player.vimeo.com/video/' + vimeoId + '?autoplay=1&mute=1&loop=1&background=1';
						iframe.setAttribute('frameborder', '0');
						iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
						iframe.setAttribute('allowfullscreen', '');
						iframe.className = 'myslider-vimeo-iframe';
						iframe.style.cssText = 'position: absolute; top: 50%; left: 50%; width: 100vw; height: 56.25vw; min-height: 100%; min-width: 177.77vh; transform: translate(-50%, -50%); pointer-events: none; z-index: 0;';
						videoBg.appendChild(iframe);
					}
				});
			}
			
			function initSwiper() {
				if (typeof Swiper === 'undefined') return;
				
				var containers = document.querySelectorAll('.myslider-container');
				containers.forEach(function(container) {
					var settingsRaw = container.getAttribute('data-settings') || '{}';
					var settings = {};
					try {
						settings = JSON.parse(settingsRaw);
					} catch(e) {
						console.warn('MySlider: Invalid settings JSON', settingsRaw);
						settings = {};
					}
					
					// Check for explicit true/false values
					// If setting exists, use it (even if false), otherwise default to true for backward compatibility
					// Also handle string "true"/"false" that might come from JSON
					var autoplayEnabled = (settings.hasOwnProperty('autoplay')) ? (settings.autoplay === true || settings.autoplay === 'true' || settings.autoplay === 1) : true;
					var navigationEnabled = (settings.hasOwnProperty('navigation')) ? (settings.navigation === true || settings.navigation === 'true' || settings.navigation === 1) : true;
					var paginationEnabled = (settings.hasOwnProperty('pagination')) ? (settings.pagination === true || settings.pagination === 'true' || settings.pagination === 1) : true;
					var loopEnabled = (settings.hasOwnProperty('loop')) ? (settings.loop === true || settings.loop === 'true' || settings.loop === 1) : true;
					
					// Check if this is a WooCommerce product slider
					var isWooCommerceSlider = container.classList.contains('myslider-woocommerce');
					
					var swiperConfig = {
						slidesPerView: 1,
						spaceBetween: 0,
						loop: loopEnabled,
						autoplay: autoplayEnabled ? {
							delay: settings.speed || 3000,
							disableOnInteraction: false,
						} : false,
						effect: settings.effect || 'slide',
						speed: settings.speed_transition || 600,
					};
					
					// Handle WooCommerce product slider with responsive breakpoints
					// Use default values if slides_per_view is not set
					if (isWooCommerceSlider) {
						if (!settings.slides_per_view) {
							settings.slides_per_view = {
								mobile: 1,
								tablet: 3,
								desktop: 4
							};
						}
					}
					
					if (isWooCommerceSlider && settings.slides_per_view) {
						var slidesPerView = settings.slides_per_view;
						var spaceBetween = settings.space_between || 20;
						
						// Set default mobile value
						var mobileSlides = parseFloat(slidesPerView.mobile) || 1;
						var tabletSlides = parseFloat(slidesPerView.tablet) || 3;
						var desktopSlides = parseFloat(slidesPerView.desktop) || 4;
						
						// Set base config for mobile
						swiperConfig.spaceBetween = spaceBetween;
						swiperConfig.slidesPerView = mobileSlides;
						
						// Add responsive breakpoints (Swiper uses min-width, so values apply from that width and up)
						swiperConfig.breakpoints = {};
						
						// Tablet breakpoint (768px - standard tablet size)
						if (tabletSlides && tabletSlides !== mobileSlides) {
							swiperConfig.breakpoints[768] = {
								slidesPerView: tabletSlides,
								spaceBetween: spaceBetween
							};
						}
						
						// Desktop breakpoint (1024px)
						if (desktopSlides && desktopSlides !== tabletSlides) {
							swiperConfig.breakpoints[1024] = {
								slidesPerView: desktopSlides,
								spaceBetween: spaceBetween
							};
						}
						
						// Debug logging (remove in production if needed)
						if (window.console && console.log) {
							console.log('MySlider WooCommerce Config:', {
								mobile: mobileSlides,
								tablet: tabletSlides,
								desktop: desktopSlides,
								breakpoints: swiperConfig.breakpoints
							});
						}
					} else if (settings.space_between !== undefined) {
						swiperConfig.spaceBetween = settings.space_between;
					}
					
					// Add grab cursor if enabled
					if (settings.grab_cursor !== false) {
						swiperConfig.grabCursor = true;
					}
					
					// Add centered slides if enabled
					if (settings.centered_slides === true) {
						swiperConfig.centeredSlides = true;
					}
					
					// Only add navigation if enabled AND elements exist
					var nextBtn = container.querySelector('.swiper-button-next');
					var prevBtn = container.querySelector('.swiper-button-prev');
					if (navigationEnabled && nextBtn && prevBtn) {
						swiperConfig.navigation = {
							nextEl: nextBtn,
							prevEl: prevBtn,
						};
					}
					
					// Only add pagination if enabled AND element exists
					var paginationEl = container.querySelector('.swiper-pagination');
					if (paginationEnabled && paginationEl) {
						swiperConfig.pagination = {
							el: paginationEl,
							clickable: true,
						};
					}
					
					new Swiper(container.querySelector('.myslider-swiper'), swiperConfig);
				});
			}
			
			// Initialize when DOM is ready
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() {
					initVideoBackgrounds();
					initSwiper();
					// Retry after a delay
					setTimeout(function() {
						initVideoBackgrounds();
					}, 500);
				});
			} else {
				initVideoBackgrounds();
				initSwiper();
				setTimeout(function() {
					initVideoBackgrounds();
				}, 500);
			}
			
			// Also handle video file uploads
			function initVideoFiles() {
				var videoFiles = document.querySelectorAll('.myslider-video-background video');
				videoFiles.forEach(function(video) {
					video.style.position = 'absolute';
					video.style.top = '50%';
					video.style.left = '50%';
					video.style.width = '100%';
					video.style.height = '100%';
					video.style.transform = 'translate(-50%, -50%)';
					video.style.objectFit = 'cover';
				});
			}
			
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', initVideoFiles);
			} else {
				initVideoFiles();
			}
			
			// Handle video embeds (for video slide type, not background)
			function initVideoEmbeds() {
				var videoEmbeds = document.querySelectorAll('.myslider-video-embed[data-video-url]');
				videoEmbeds.forEach(function(videoEmbed) {
					if (videoEmbed.querySelector('iframe')) return;
					
					var videoUrl = videoEmbed.getAttribute('data-video-url');
					if (!videoUrl) return;
					
					var youtubeId = getYouTubeVideoId(videoUrl);
					var vimeoId = getVimeoVideoId(videoUrl);
					
					if (youtubeId) {
						var iframe = document.createElement('iframe');
						iframe.src = 'https://www.youtube.com/embed/' + youtubeId + '?rel=0';
						iframe.setAttribute('frameborder', '0');
						iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
						iframe.setAttribute('allowfullscreen', '');
						iframe.style.width = '100%';
						iframe.style.height = '100%';
						videoEmbed.appendChild(iframe);
					} else if (vimeoId) {
						var iframe = document.createElement('iframe');
						iframe.src = 'https://player.vimeo.com/video/' + vimeoId;
						iframe.setAttribute('frameborder', '0');
						iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
						iframe.setAttribute('allowfullscreen', '');
						iframe.style.width = '100%';
						iframe.style.height = '100%';
						videoEmbed.appendChild(iframe);
					}
				});
			}
			
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', initVideoEmbeds);
			} else {
				initVideoEmbeds();
			}
		})();
		</script>
		<?php
	}
}

