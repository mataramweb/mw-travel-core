/**
 * Travel Core & Elementor Addons - Admin JavaScript
 * Handles:
 * 1) Multiple Media Uploader & Sortable Preview for `package_gallery`
 * 2) Dynamic JS Repeater for `itinerary_list`
 * 3) Term Media Uploader for `tour-categories` `foto` meta field
 */

jQuery(function ($) {
	'use strict';

	/* ==========================================================================
	   1. Package Gallery Multiple Media Uploader + Sortable
	   ========================================================================== */
	var galleryFrame = null;
	var $galleryInput = $('#tc_package_gallery_input');
	var $galleryList = $('#tc_gallery_preview_list');
	var $clearGalleryBtn = $('#tc_clear_gallery_btn');

	function syncGalleryInput() {
		if (!$galleryList.length || !$galleryInput.length) return;
		var ids = [];
		$galleryList.find('.tc-gallery-item').each(function () {
			var id = $(this).attr('data-id');
			if (id) {
				ids.push(id);
			}
		});
		$galleryInput.val(ids.join(','));
		if ($clearGalleryBtn.length) {
			$clearGalleryBtn.toggle(ids.length > 0);
		}
	}

	if ($galleryList.length && $.fn.sortable) {
		$galleryList.sortable({
			items: '.tc-gallery-item',
			cursor: 'move',
			opacity: 0.75,
			update: function () {
				syncGalleryInput();
			}
		});
	}

	$(document).on('click', '#tc_add_gallery_btn', function (e) {
		e.preventDefault();

		if (galleryFrame) {
			galleryFrame.open();
			return;
		}

		galleryFrame = wp.media({
			title: (window.TravelCoreAdmin && TravelCoreAdmin.galleryTitle) || 'Pilih Foto Galeri Paket Tour',
			button: {
				text: (window.TravelCoreAdmin && TravelCoreAdmin.galleryButton) || 'Tambahkan ke Galeri'
			},
			library: {
				type: 'image'
			},
			multiple: true
		});

		galleryFrame.on('select', function () {
			var selection = galleryFrame.state().get('selection');
			selection.map(function (attachment) {
				var att = attachment.toJSON();
				if (!att.id) return;

				// Avoid duplicate attachment IDs.
				if ($galleryList.find('.tc-gallery-item[data-id="' + att.id + '"]').length > 0) {
					return;
				}

				var thumbUrl = (att.sizes && att.sizes.thumbnail && att.sizes.thumbnail.url) ? att.sizes.thumbnail.url : att.url;
				var $item = $(
					'<div class="tc-gallery-item" data-id="' + att.id + '">' +
						'<img src="' + thumbUrl + '" alt="" />' +
						'<button type="button" class="tc-gallery-remove" title="Hapus">&times;</button>' +
					'</div>'
				);
				$galleryList.append($item);
			});

			syncGalleryInput();
		});

		galleryFrame.open();
	});

	$(document).on('click', '.tc-gallery-remove', function (e) {
		e.preventDefault();
		$(this).closest('.tc-gallery-item').remove();
		syncGalleryInput();
	});

	$(document).on('click', '#tc_clear_gallery_btn', function (e) {
		e.preventDefault();
		$galleryList.empty();
		syncGalleryInput();
	});

	/* ==========================================================================
	   2. Dynamic Itinerary Repeater (`itinerary_list`)
	   ========================================================================== */
	var $repeaterContainer = $('#tc_itinerary_repeater_rows');

	function reindexItineraryRows() {
		if (!$repeaterContainer.length) return;
		var prefix = (window.TravelCoreAdmin && TravelCoreAdmin.scheduleLabel) || 'Jadwal #';

		$repeaterContainer.find('.tc-repeater-row').each(function (idx) {
			var $row = $(this);
			$row.attr('data-index', idx);
			$row.find('.tc-row-num-label').text(prefix + (idx + 1));
			$row.find('.tc-itinerary-title-input').attr('name', 'itinerary_list[' + idx + '][day_title]');
			$row.find('.tc-itinerary-time-input').attr('name', 'itinerary_list[' + idx + '][day_time]');
			$row.find('.tc-itinerary-desc-input').attr('name', 'itinerary_list[' + idx + '][day_description]');
		});
	}

	$(document).on('click', '#tc_add_itinerary_row', function (e) {
		e.preventDefault();
		var templateHtml = $('#tmpl-tc-itinerary-row').html();
		if (!templateHtml) return;

		var newIndex = $repeaterContainer.find('.tc-repeater-row').length;
		var rowHtml = templateHtml.replace(/__INDEX__/g, newIndex);
		$repeaterContainer.append(rowHtml);
		reindexItineraryRows();
	});

	$(document).on('click', '.tc-remove-itinerary-row', function (e) {
		e.preventDefault();
		var $rows = $repeaterContainer.find('.tc-repeater-row');
		if ($rows.length <= 1) {
			// Clear values if it's the last remaining row.
			$(this).closest('.tc-repeater-row').find('input, textarea').val('');
			return;
		}
		$(this).closest('.tc-repeater-row').remove();
		reindexItineraryRows();
	});

	$(document).on('click', '.tc-move-row-up', function (e) {
		e.preventDefault();
		var $row = $(this).closest('.tc-repeater-row');
		var $prev = $row.prev('.tc-repeater-row');
		if ($prev.length) {
			$row.insertBefore($prev);
			reindexItineraryRows();
		}
	});

	$(document).on('click', '.tc-move-row-down', function (e) {
		e.preventDefault();
		var $row = $(this).closest('.tc-repeater-row');
		var $next = $row.next('.tc-repeater-row');
		if ($next.length) {
			$row.insertAfter($next);
			reindexItineraryRows();
		}
	});

	/* ==========================================================================
	   3. Taxonomy `tour-categories` Term Meta (`foto`) Media Uploader
	   ========================================================================== */
	var termFotoFrame = null;

	function setTermFoto(id, url) {
		var $field = $('#tc_term_foto_field');
		var $img = $field.find('.tc-term-foto-img');
		$('#tc_term_foto').val(id || '');
		if (url) {
			$img.attr('src', url);
		} else {
			$img.removeAttr('src');
		}
		$field.toggleClass('has-image', !!url);
	}

	function openTermFotoFrame(e) {
		if (e) e.preventDefault();

		if (termFotoFrame) {
			termFotoFrame.open();
			return;
		}

		termFotoFrame = wp.media({
			title: (window.TravelCoreAdmin && TravelCoreAdmin.termFotoTitle) || 'Pilih Foto Kategori Tour',
			button: {
				text: (window.TravelCoreAdmin && TravelCoreAdmin.termFotoBtn) || 'Gunakan Foto Ini'
			},
			library: {
				type: 'image'
			},
			multiple: false
		});

		termFotoFrame.on('select', function () {
			var attachment = termFotoFrame.state().get('selection').first().toJSON();
			if (!attachment) return;

			var sizes = attachment.sizes || {};
			var previewUrl = (sizes.medium_large && sizes.medium_large.url) ||
				(sizes.large && sizes.large.url) ||
				(sizes.medium && sizes.medium.url) ||
				attachment.url;

			setTermFoto(attachment.id, previewUrl);
		});

		termFotoFrame.open();
	}

	$(document).on('click', '#tc_upload_term_foto_btn, #tc_term_foto_preview', openTermFotoFrame);

	$(document).on('keydown', '#tc_term_foto_preview', function (e) {
		if (e.key === 'Enter' || e.key === ' ') {
			openTermFotoFrame(e);
		}
	});

	$(document).on('click', '#tc_remove_term_foto_btn', function (e) {
		e.preventDefault();
		setTermFoto('', '');
	});

	// Reset term foto field after AJAX "Add New Category" submission on edit-tags.php.
	$(document).ajaxComplete(function (event, xhr, settings) {
		if (settings && settings.data && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
			setTermFoto('', '');
		}
	});
});
