/**
 * MySlider Admin JavaScript
 */

(function($) {
	'use strict';
	
	var MySliderAdmin = {
		
		init: function() {
			this.bindEvents();
			this.initSortable();
		},
		
		bindEvents: function() {
			// Create slider modal
			$(document).on('click', '#myslider-create-slider', this.openCreateModal);
			$(document).on('click', '.myslider-modal-close, .myslider-modal-cancel', this.closeModal);
			$(document).on('submit', '#myslider-create-form', this.createSlider);
			
			// Height setting change handler
			$(document).on('change', '#slider-height', this.handleHeightChange);
			
			// Copy shortcode
			$(document).on('click', '.myslider-copy-shortcode', this.copyShortcode);
			
			// Delete slider
			$(document).on('click', '.myslider-delete-slider', this.deleteSlider);
			
			// Save slider settings
			$(document).on('submit', '#myslider-settings-form', this.saveSliderSettings);
			
			// Add slide
			$(document).on('click', '#myslider-add-slide', this.openSlideTypeModal);
			$(document).on('click', '.myslider-slide-type-card', this.selectSlideType);
			
			// Edit/Delete slide
			$(document).on('click', '.myslider-edit-slide', this.editSlide);
			$(document).on('click', '.myslider-delete-slide', this.deleteSlide);
			
			// Save slide
			$(document).on('submit', '#myslider-slide-editor-form', this.saveSlide);
			
			// Media upload
			$(document).on('click', '.myslider-upload-image', this.uploadImage);
			$(document).on('click', '.myslider-upload-video', this.uploadVideo);
			$(document).on('click', '.myslider-remove-image, .myslider-remove-video', this.removeMedia);
			
			// Range input
			$(document).on('input', 'input[type="range"]', this.updateRangeValue);
			
			// Close modal on outside click
			$(document).on('click', '.myslider-modal', function(e) {
				if ($(e.target).hasClass('myslider-modal')) {
					MySliderAdmin.closeModal();
				}
			});
		},
		
		initSortable: function() {
			if ($.fn.sortable && $('#myslider-slides-list').length) {
				$('#myslider-slides-list').sortable({
					handle: '.myslider-slide-handle',
					axis: 'y',
					update: function(event, ui) {
						MySliderAdmin.saveSlideOrder();
					}
				});
			}
		},
		
		openCreateModal: function(e) {
			e.preventDefault();
			$('#myslider-create-modal').fadeIn(200);
			$('#slider-name').focus();
		},
		
		closeModal: function() {
			$('.myslider-modal').fadeOut(200);
			$('#myslider-slide-editor-form')[0]?.reset();
			$('#myslider-slide-editor-fields').html('<p class="myslider-editor-message">Please select a slide type first.</p>');
		},
		
		createSlider: function(e) {
			e.preventDefault();
			
			var formData = {
				action: 'myslider_create_slider',
				nonce: mySliderAdmin.nonce,
				name: $('#slider-name').val()
			};
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: formData,
				success: function(response) {
					if (response.success) {
						window.location.href = response.data.redirect;
					} else {
						alert(response.data.message || mySliderAdmin.strings.error);
					}
				},
				error: function() {
					alert(mySliderAdmin.strings.error);
				}
			});
		},
		
		copyShortcode: function(e) {
			e.preventDefault();
			var shortcode = $(this).data('shortcode');
			var shortcodeText = '[myslider id="' + shortcode + '"]';
			
			// Copy to clipboard
			var temp = $('<input>');
			$('body').append(temp);
			temp.val(shortcodeText).select();
			document.execCommand('copy');
			temp.remove();
			
			// Show feedback
			var $btn = $(this);
			var originalText = $btn.text();
			$btn.text('Copied!');
			setTimeout(function() {
				$btn.text(originalText);
			}, 2000);
		},
		
		deleteSlider: function(e) {
			e.preventDefault();
			
			if (!confirm(mySliderAdmin.strings.confirmDelete)) {
				return;
			}
			
			var sliderId = $(this).data('slider-id');
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'myslider_delete_slider',
					nonce: mySliderAdmin.nonce,
					slider_id: sliderId
				},
				success: function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert(response.data.message || mySliderAdmin.strings.error);
					}
				},
				error: function() {
					alert(mySliderAdmin.strings.error);
				}
			});
		},
		
		saveSliderSettings: function(e) {
			e.preventDefault();
			
			var heightValue = $('#slider-height').val();
			// If custom height is selected, use the vh value
			if (heightValue === 'custom') {
				var vhValue = parseInt($('#slider-height-vh').val()) || 50;
				heightValue = vhValue + 'vh';
			}
			
			var settings = {
				autoplay: $('#slider-autoplay').is(':checked'),
				speed: parseInt($('#slider-speed').val()) || 3000,
				navigation: $('#slider-navigation').is(':checked'),
				pagination: $('#slider-pagination').is(':checked'),
				loop: $('#slider-loop').is(':checked'),
				effect: $('#slider-effect').val(),
				height: heightValue
			};
			
			var formData = {
				action: 'myslider_update_slider',
				nonce: mySliderAdmin.nonce,
				slider_id: $('input[name="slider_id"]').val(),
				name: $('#slider-name-edit').val(),
				settings_json: JSON.stringify(settings) // Send as JSON string
			};
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: formData,
				success: function(response) {
					if (response.success) {
						alert(mySliderAdmin.strings.sliderSaved);
					} else {
						alert(response.data.message || mySliderAdmin.strings.error);
					}
				},
				error: function() {
					alert(mySliderAdmin.strings.error);
				}
			});
		},
		
		openSlideTypeModal: function(e) {
			e.preventDefault();
			$('#myslider-slide-type-modal').fadeIn(200);
		},
		
		selectSlideType: function() {
			var slideType = $(this).data('slide-type');
			var sliderId = $('#myslider-slides-list').data('slider-id');
			
			$('#slide-type').val(slideType);
			$('#slider-id').val(sliderId);
			$('#slide-id').val('');
			
			// Build form fields based on slide type
			MySliderAdmin.buildSlideForm(slideType);
			
			$('#myslider-slide-type-modal').fadeOut(200);
			$('#myslider-slide-editor-modal').fadeIn(200);
		},
		
		buildSlideForm: function(slideType) {
			// Get fields from template
			var $template = $('#myslider-field-templates');
			var $fields = $('#myslider-slide-editor-fields');
			$fields.empty();
			
			// Field mapping for each slide type
			var fieldMap = {
				'background_video': ['heading', 'text', 'button', 'video_url', 'video_file', 'overlay_opacity'],
				'image_only': ['image'],
				'text_on_image': ['image', 'heading', 'text', 'button', 'text_position', 'overlay_opacity'],
				'text_and_image': ['image', 'heading', 'text', 'button', 'layout_direction'],
				'video_slide': ['video_url', 'video_file', 'heading', 'text', 'button'],
				'content_slide': ['heading', 'text', 'button', 'background_color']
			};
			
			var fields = fieldMap[slideType] || [];
			
			if (fields.length === 0) {
				$fields.html('<p class="myslider-editor-message">No fields available for this slide type.</p>');
				return;
			}
			
			// Clone and append fields from template
			fields.forEach(function(fieldKey) {
				var $field = $template.find('[data-field="' + fieldKey + '"]').first();
				if ($field.length) {
					var $cloned = $field.clone(true, true); // Deep clone with events
					$fields.append($cloned);
				} else {
					console.warn('Field template not found for: ' + fieldKey);
				}
			});
			
			// Initialize range inputs
			$fields.find('input[type="range"]').each(function() {
				var $input = $(this);
				var value = $input.val();
				var unit = $input.siblings('.myslider-range-value').text().replace(/[0-9]/g, '') || '%';
				$input.siblings('.myslider-range-value').text(value + unit);
			});
			
			// Show the fields container
			$fields.show();
		},
		
		editSlide: function(e) {
			e.preventDefault();
			var slideId = $(this).data('slide-id');
			var sliderId = $('#myslider-slides-list').data('slider-id');
			
			// Fetch slide data via AJAX
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'myslider_get_slide',
					nonce: mySliderAdmin.nonce,
					slide_id: slideId
				},
				success: function(response) {
					if (response.success) {
						var slide = response.data.slide;
						var content = JSON.parse(slide.content);
						var slideType = slide.slide_type;
						
						$('#slide-id').val(slideId);
						$('#slider-id').val(sliderId);
						$('#slide-type').val(slideType);
						
						MySliderAdmin.buildSlideForm(slideType);
						
						// Populate fields
						setTimeout(function() {
							MySliderAdmin.populateSlideForm(content);
						}, 100);
						
						$('#myslider-slide-editor-modal').fadeIn(200);
					}
				}
			});
		},
		
		populateSlideForm: function(content) {
			if (!content || typeof content !== 'object') {
				return;
			}
			
			$.each(content, function(key, value) {
				if (key === 'button' && typeof value === 'object') {
					$('input[name="content[button][button_text]"]').val(value.button_text || '');
					$('input[name="content[button][button_url]"]').val(value.button_url || '');
					$('input[name="content[button][button_target]"]').prop('checked', value.button_target || false);
				} else {
					var $field = $('#myslider-slide-editor-fields').find('input[name="content[' + key + ']"], textarea[name="content[' + key + ']"], select[name="content[' + key + ']"]');
					if ($field.length) {
						if ($field.attr('type') === 'checkbox') {
							$field.prop('checked', value);
						} else if ($field.attr('type') === 'range') {
							$field.val(value);
							var unit = $field.siblings('.myslider-range-value').text().replace(/[0-9]/g, '') || '%';
							$field.siblings('.myslider-range-value').text(value + unit);
						} else {
							$field.val(value);
						}
					}
					
					// Handle media fields
					if ((key === 'image' || key === 'video_file') && value) {
						MySliderAdmin.setMediaPreview(value, key);
					}
				}
			});
		},
		
		saveSlide: function(e) {
			e.preventDefault();
			
			var action = $('#slide-id').val() ? 'myslider_update_slide' : 'myslider_create_slide';
			var content = {};
			
			// Collect form data
			$('#myslider-slide-editor-form').find('input, textarea, select').each(function() {
				var $field = $(this);
				var name = $field.attr('name');
				
				if (!name || name.indexOf('content[') !== 0) {
					return;
				}
				
				// Match content[button][button_text] or content[key]
				var buttonMatch = name.match(/^content\[button\]\[([^\]]+)\]$/);
				var simpleMatch = name.match(/^content\[([^\]]+)\]$/);
				
				if (buttonMatch) {
					// Button field: content[button][button_text]
					var subKey = buttonMatch[1];
					if (!content.button) {
						content.button = {};
					}
					if ($field.attr('type') === 'checkbox') {
						content.button[subKey] = $field.is(':checked');
					} else {
						var value = $field.val();
						// Include empty strings for button fields so they can be cleared
						content.button[subKey] = value !== null ? value : '';
					}
				} else if (simpleMatch) {
					// Simple field: content[key]
					var key = simpleMatch[1];
					
					if ($field.attr('type') === 'checkbox') {
						content[key] = $field.is(':checked');
					} else if ($field.attr('type') === 'hidden' && $field.hasClass('myslider-media-id')) {
						// Only include media ID if it has a value
						var value = $field.val();
						if (value) {
							content[key] = parseInt(value) || 0;
						}
					} else {
						var value = $field.val();
						// Include the value even if empty for text fields
						content[key] = value !== null ? value : '';
					}
				}
			});
			
			// Build form data with proper structure for PHP
			var formData = {
				action: action,
				nonce: mySliderAdmin.nonce,
				slider_id: $('#slider-id').val(),
				slide_id: $('#slide-id').val(),
				slide_type: $('#slide-type').val()
			};
			
			// Add content fields individually to ensure proper PHP array structure
			$.each(content, function(key, value) {
				if (key === 'button' && typeof value === 'object') {
					// Handle nested button object - PHP will parse content[button][button_text] correctly
					if (value.button_text !== undefined) {
						formData['content[button][button_text]'] = value.button_text || '';
					}
					if (value.button_url !== undefined) {
						formData['content[button][button_url]'] = value.button_url || '';
					}
					if (value.button_target !== undefined) {
						formData['content[button][button_target]'] = value.button_target ? '1' : '0';
					}
				} else if (value !== null && value !== undefined && value !== '') {
					formData['content[' + key + ']'] = value;
				}
			});
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: formData,
				success: function(response) {
					if (response.success) {
						MySliderAdmin.closeModal();
						location.reload();
					} else {
						alert(response.data.message || mySliderAdmin.strings.error);
					}
				},
				error: function() {
					alert(mySliderAdmin.strings.error);
				}
			});
		},
		
		deleteSlide: function(e) {
			e.preventDefault();
			
			if (!confirm(mySliderAdmin.strings.confirmDelete)) {
				return;
			}
			
			var slideId = $(this).data('slide-id');
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'myslider_delete_slide',
					nonce: mySliderAdmin.nonce,
					slide_id: slideId
				},
				success: function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert(response.data.message || mySliderAdmin.strings.error);
					}
				},
				error: function() {
					alert(mySliderAdmin.strings.error);
				}
			});
		},
		
		saveSlideOrder: function() {
			var slideOrders = {};
			
			$('#myslider-slides-list .myslider-slide-item').each(function(index) {
				var slideId = $(this).data('slide-id');
				slideOrders[slideId] = index + 1;
			});
			
			$.ajax({
				url: mySliderAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'myslider_reorder_slides',
					nonce: mySliderAdmin.nonce,
					slide_orders: slideOrders
				}
			});
		},
		
		uploadImage: function(e) {
			e.preventDefault();
			
			var $button = $(this);
			var $field = $button.siblings('.myslider-media-id');
			var $preview = $button.siblings('.myslider-media-preview');
			
			var frame = wp.media({
				title: 'Select Image',
				button: {
					text: 'Use this image'
				},
				multiple: false,
				library: {
					type: 'image'
				}
			});
			
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				$field.val(attachment.id);
				$preview.html('<img src="' + attachment.url + '" alt="" />');
				$button.siblings('.myslider-remove-image').show();
			});
			
			frame.open();
		},
		
		uploadVideo: function(e) {
			e.preventDefault();
			
			var $button = $(this);
			var $field = $button.siblings('.myslider-media-id');
			var $preview = $button.siblings('.myslider-media-preview');
			
			var frame = wp.media({
				title: 'Select Video',
				button: {
					text: 'Use this video'
				},
				multiple: false,
				library: {
					type: 'video'
				}
			});
			
			frame.on('select', function() {
				var attachment = frame.state().get('selection').first().toJSON();
				$field.val(attachment.id);
				$preview.html('<video src="' + attachment.url + '" controls></video>');
				$button.siblings('.myslider-remove-video').show();
			});
			
			frame.open();
		},
		
		removeMedia: function(e) {
			e.preventDefault();
			var $button = $(this);
			var $field = $button.siblings('.myslider-media-id');
			var $preview = $button.siblings('.myslider-media-preview');
			
			$field.val('');
			$preview.empty();
			$button.hide();
		},
		
		setMediaPreview: function(mediaId, type) {
			var $field = $('#myslider-slide-editor-fields').find('input[name="content[' + type + ']"]');
			if (!$field.length) {
				return;
			}
			
			var $preview = $field.siblings('.myslider-media-preview');
			var $remove = $field.siblings('.myslider-remove-' + (type === 'image' ? 'image' : 'video'));
			
			// Use WordPress media library to get attachment URL
			if (typeof wp !== 'undefined' && wp.media && wp.media.attachment) {
				var attachment = wp.media.attachment(mediaId);
				attachment.fetch().then(function() {
					var url = attachment.get('url');
					$field.val(mediaId);
					if (type === 'image') {
						$preview.html('<img src="' + url + '" alt="" style="max-width: 300px; height: auto;" />');
					} else {
						$preview.html('<video src="' + url + '" controls style="max-width: 300px; height: auto;"></video>');
					}
					$remove.show();
				}).catch(function() {
					// Fallback: try to get URL via AJAX
					$.ajax({
						url: mySliderAdmin.ajaxUrl,
						type: 'POST',
						data: {
							action: 'myslider_get_attachment_url',
							nonce: mySliderAdmin.nonce,
							attachment_id: mediaId
						},
						success: function(response) {
							if (response.success) {
								var url = response.data.url;
								$field.val(mediaId);
								if (type === 'image') {
									$preview.html('<img src="' + url + '" alt="" style="max-width: 300px; height: auto;" />');
								} else {
									$preview.html('<video src="' + url + '" controls style="max-width: 300px; height: auto;"></video>');
								}
								$remove.show();
							}
						}
					});
				});
			} else {
				// Fallback: try to get URL via AJAX
				$.ajax({
					url: mySliderAdmin.ajaxUrl,
					type: 'POST',
					data: {
						action: 'myslider_get_attachment_url',
						nonce: mySliderAdmin.nonce,
						attachment_id: mediaId
					},
					success: function(response) {
						if (response.success) {
							var url = response.data.url;
							$field.val(mediaId);
							if (type === 'image') {
								$preview.html('<img src="' + url + '" alt="" style="max-width: 300px; height: auto;" />');
							} else {
								$preview.html('<video src="' + url + '" controls style="max-width: 300px; height: auto;"></video>');
							}
							$remove.show();
						}
					}
				});
			}
		},
		
		updateRangeValue: function() {
			var $input = $(this);
			var value = $input.val();
			var unit = $input.siblings('.myslider-range-value').text().replace(/[0-9]/g, '');
			$input.siblings('.myslider-range-value').text(value + unit);
		},
		
		handleHeightChange: function() {
			var heightType = $('#slider-height').val();
			if (heightType === 'custom') {
				$('#slider-height-custom-row').show();
			} else {
				$('#slider-height-custom-row').hide();
			}
		}
	};
	
		// Initialize on document ready
		$(document).ready(function() {
			MySliderAdmin.init();
			// Initialize height setting on page load
			if ($('#slider-height').length) {
				$('#slider-height').trigger('change');
			}
		});
	
	// Add AJAX handler for getting slide
	$(document).on('click', '.myslider-edit-slide', function() {
		// This is handled in editSlide method
	});
	
})(jQuery);

