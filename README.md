# MySlider WordPress Plugin

A powerful WordPress slider plugin with multiple slide types, shortcode support, and Swiper.js integration.

## Features

- **Multiple Slide Types**: Background video, image only, text on image, text and image, video slide, and content slide
- **Easy Management**: Intuitive admin interface for creating and managing sliders
- **Shortcode Support**: Simple shortcode to display sliders anywhere
- **Drag & Drop**: Reorder slides easily with drag-and-drop
- **Media Library Integration**: Upload images and videos directly from WordPress media library
- **Video Support**: YouTube, Vimeo, and video file uploads
- **Responsive**: Mobile-friendly slider display
- **Customizable**: Control autoplay, speed, navigation, pagination, and more

## Installation

1. Upload the `my-slider` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to 'MySlider' in the admin menu to start creating sliders

## Usage

### Creating a Slider

1. Go to **MySlider** in the WordPress admin menu
2. Click **Create New Slider**
3. Enter a name for your slider
4. Configure slider settings (autoplay, speed, navigation, etc.)
5. Click **Add New Slide** to add slides
6. Select a slide type and fill in the content
7. Save your slide
8. Copy the generated shortcode

### Using the Shortcode

Paste the shortcode anywhere in your posts, pages, or widgets:

```
[myslider id="myslider_xxxxx"]
```

### Slide Types

1. **Background Video Slide**: Full-screen background video with overlay content
2. **Image Only Slide**: Single image slide
3. **Text on Image Slide**: Image with text overlay
4. **Text and Image Slide**: Split layout with text and image
5. **Video Slide**: Video as main content
6. **Content Slide**: Text-only slide with custom background color

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Notes

- Swiper.js is loaded from CDN (jsdelivr.net)
- All slider data is stored in custom database tables
- Images and videos are stored in WordPress media library

## Support

For issues or feature requests, please contact the plugin developer.

