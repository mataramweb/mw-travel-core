/**
 * Travel Core & Elementor Addons - Frontend Interactive Vanilla JS
 * Zero jQuery dependency. Event-delegated for Elementor Live Editor compatibility.
 */

(function () {
	'use strict';

	/* ==========================================================================
	   1. Event Delegation for Clicks (Search Tabs, Filter Tabs, Accordions, Lightbox)
	   ========================================================================== */
	document.addEventListener('click', function (e) {

		// A. Dual-Tab OTA Search Bar Switcher
		var searchTabBtn = e.target.closest('[data-tc-search-tab]');
		if (searchTabBtn) {
			e.preventDefault();
			var targetPanelKey = searchTabBtn.getAttribute('data-tc-search-tab');
			var searchWrapper = searchTabBtn.closest('[data-tc-search-box]');
			if (!searchWrapper) return;

			searchWrapper.querySelectorAll('[data-tc-search-tab]').forEach(function (btn) {
				var isMatch = btn === searchTabBtn;
				btn.classList.toggle('is-active', isMatch);
				btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
			});

			searchWrapper.querySelectorAll('[data-tc-search-panel]').forEach(function (panel) {
				var isMatch = panel.getAttribute('data-tc-search-panel') === targetPanelKey;
				panel.classList.toggle('is-active', isMatch);
			});
			return;
		}

		// B. Packages Grid Front-End Category Filter Tabs
		var filterTabBtn = e.target.closest('[data-tc-filter-cat]');
		if (filterTabBtn) {
			e.preventDefault();
			var catSlug = filterTabBtn.getAttribute('data-tc-filter-cat');
			var gridWrap = filterTabBtn.closest('[data-tc-filterable-grid]');
			if (!gridWrap) return;

			gridWrap.querySelectorAll('[data-tc-filter-cat]').forEach(function (btn) {
				btn.classList.toggle('is-active', btn === filterTabBtn);
			});

			gridWrap.querySelectorAll('.tc-pkg-card').forEach(function (card) {
				if (catSlug === '*') {
					card.style.display = '';
				} else {
					var cardCats = (card.getAttribute('data-categories') || '').split(/\s+/);
					card.style.display = cardCats.indexOf(catSlug) !== -1 ? '' : 'none';
				}
			});
			return;
		}

		// B2. Fastboat Grid Front-End Route Filter Tabs
		var fbRouteBtn = e.target.closest('[data-tc-fb-filter-route]');
		if (fbRouteBtn) {
			e.preventDefault();
			var routeSlug = fbRouteBtn.getAttribute('data-tc-fb-filter-route');
			var fbGridWrap = fbRouteBtn.closest('[data-tc-fb-filterable-grid]');
			if (!fbGridWrap) return;

			fbGridWrap.querySelectorAll('[data-tc-fb-filter-route]').forEach(function (btn) {
				btn.classList.toggle('is-active', btn === fbRouteBtn);
			});

			fbGridWrap.querySelectorAll('.tc-fb-card').forEach(function (card) {
				if (routeSlug === '*') {
					card.style.display = '';
				} else {
					var cardRoutes = (card.getAttribute('data-routes') || '').split(/\s+/);
					card.style.display = cardRoutes.indexOf(routeSlug) !== -1 ? '' : 'none';
				}
			});
			return;
		}

		// C. Transport Card Style 1: Interactive Accordion Spec Card
		var accTrigger = e.target.closest('[data-tc-accordion-trigger]');
		if (accTrigger) {
			e.preventDefault();
			var accItem = accTrigger.closest('.tc-accordion-item');
			if (!accItem) return;
			var accContent = accItem.querySelector('.tc-accordion-content');
			var isOpen = accItem.classList.contains('is-open');

			accItem.classList.toggle('is-open', !isOpen);
			accTrigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
			if (accContent) {
				accContent.style.display = !isOpen ? 'block' : 'none';
			}
			return;
		}

		// D. Transport Card Style 2: Tabbed Showroom Switcher
		var cardTabBtn = e.target.closest('[data-tc-card-tab]');
		if (cardTabBtn) {
			e.preventDefault();
			var targetPaneId = cardTabBtn.getAttribute('data-tc-card-tab');
			var tabsWrap = cardTabBtn.closest('[data-tc-card-tabs]');
			if (!tabsWrap) return;

			tabsWrap.querySelectorAll('[data-tc-card-tab]').forEach(function (btn) {
				btn.classList.toggle('is-active', btn === cardTabBtn);
			});

			tabsWrap.querySelectorAll('.tc-trn-tab-pane').forEach(function (pane) {
				pane.classList.toggle('is-active', pane.id === targetPaneId);
			});
			return;
		}

		// E. Single Package: Itinerary Timeline Accordion
		var itineraryToggle = e.target.closest('[data-tc-itinerary-toggle]');
		if (itineraryToggle) {
			e.preventDefault();
			var itinItem = itineraryToggle.closest('.tc-itinerary-item');
			if (!itinItem) return;
			var itinBody = itinItem.querySelector('.tc-itinerary-body');
			var isOpenItin = itinItem.classList.contains('is-open');

			itinItem.classList.toggle('is-open', !isOpenItin);
			itineraryToggle.setAttribute('aria-expanded', !isOpenItin ? 'true' : 'false');
			if (itinBody) {
				itinBody.style.display = !isOpenItin ? 'block' : 'none';
			}
			return;
		}

		// F. Single Package: Expand / Collapse All Itinerary Days
		var expandAllBtn = e.target.closest('[data-tc-itinerary-expand-all]');
		if (expandAllBtn) {
			e.preventDefault();
			var section = expandAllBtn.closest('.tc-content-box');
			if (!section) return;
			var items = section.querySelectorAll('.tc-itinerary-item');
			var anyClosed = Array.prototype.some.call(items, function (item) {
				return !item.classList.contains('is-open');
			});

			items.forEach(function (item) {
				var body = item.querySelector('.tc-itinerary-body');
				var btn = item.querySelector('[data-tc-itinerary-toggle]');
				item.classList.toggle('is-open', anyClosed);
				if (btn) btn.setAttribute('aria-expanded', anyClosed ? 'true' : 'false');
				if (body) body.style.display = anyClosed ? 'block' : 'none';
			});

			expandAllBtn.textContent = anyClosed ? 'Tutup Semua' : 'Buka Semua';
			return;
		}

		// G. Single Package: Bento Photo Gallery Lightbox Open
		var lightboxTrigger = e.target.closest('[data-tc-lightbox-index]');
		if (lightboxTrigger) {
			e.preventDefault();
			var gallerySection = lightboxTrigger.closest('[data-tc-gallery]');
			if (!gallerySection) return;
			var rawJson = gallerySection.getAttribute('data-tc-gallery');
			var index = parseInt(lightboxTrigger.getAttribute('data-tc-lightbox-index'), 10) || 0;
			try {
				var images = JSON.parse(rawJson);
				if (Array.isArray(images) && images.length > 0) {
					openLightbox(images, index);
				}
			} catch (err) {
				// Ignore malformed JSON.
			}
			return;
		}

		// H. Lightbox Controls (Close, Prev, Next)
		if (e.target.closest('[data-tc-lightbox-close]') || e.target.classList.contains('tc-lightbox-modal')) {
			closeLightbox();
			return;
		}
		if (e.target.closest('[data-tc-lightbox-prev]')) {
			stepLightbox(-1);
			return;
		}
		if (e.target.closest('[data-tc-lightbox-next]')) {
			stepLightbox(1);
			return;
		}

		// I. Transport Detail Quick-View Popup Open
		var trnTrigger = e.target.closest('[data-tc-trn-popup-trigger]');
		if (trnTrigger) {
			if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || (typeof e.button === 'number' && e.button !== 0)) {
				return;
			}
			var trnCard = trnTrigger.closest('.tc-trn-card');
			if (trnCard && trnCard.querySelector('template.tc-trn-popup-tpl')) {
				e.preventDefault();
				openTransportModal(trnCard, trnTrigger);
				return;
			}
		}

		// J. Transport Detail Popup Modal Controls (Close, Prev/Next, Tabs)
		var trnModal = document.getElementById('tc_trn_detail_modal');
		if (trnModal && trnModal.classList.contains('is-open')) {
			if (e.target.closest('[data-tc-trn-modal-close]') || e.target === trnModal) {
				e.preventDefault();
				closeTransportModal();
				return;
			}
			if (e.target.closest('[data-tc-trn-modal-prev]')) {
				e.preventDefault();
				stepTransportModal(-1);
				return;
			}
			if (e.target.closest('[data-tc-trn-modal-next]')) {
				e.preventDefault();
				stepTransportModal(1);
				return;
			}
			var modalTabBtn = e.target.closest('[data-tc-modal-tab]');
			if (modalTabBtn && trnModal.contains(modalTabBtn)) {
				e.preventDefault();
				var targetKey = modalTabBtn.getAttribute('data-tc-modal-tab');
				trnModal.querySelectorAll('[data-tc-modal-tab]').forEach(function (btn) {
					var active = btn === modalTabBtn;
					btn.classList.toggle('is-active', active);
					btn.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				trnModal.querySelectorAll('[data-tc-modal-pane]').forEach(function (pane) {
					var match = pane.getAttribute('data-tc-modal-pane') === targetKey;
					pane.classList.toggle('is-active', match);
					if (match) {
						pane.removeAttribute('hidden');
					} else {
						pane.setAttribute('hidden', 'hidden');
					}
				});
				return;
			}
		}
	});

	/* ==========================================================================
	   2. Lightbox & Transport Quick-View Modal State & Keyboard Navigation
	   ========================================================================== */
	var lbImages = [];
	var lbCurrentIndex = 0;

	function openLightbox(images, startIndex) {
		var modal = document.getElementById('tc_lightbox_modal');
		if (!modal) return;
		lbImages = images;
		lbCurrentIndex = startIndex;
		updateLightboxView();
		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		var modal = document.getElementById('tc_lightbox_modal');
		if (!modal) return;
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	}

	function stepLightbox(delta) {
		if (!lbImages.length) return;
		lbCurrentIndex = (lbCurrentIndex + delta + lbImages.length) % lbImages.length;
		updateLightboxView();
	}

	function updateLightboxView() {
		var imgEl = document.getElementById('tc_lightbox_img');
		var capEl = document.getElementById('tc_lightbox_caption');
		if (!imgEl || !lbImages[lbCurrentIndex]) return;

		var item = lbImages[lbCurrentIndex];
		imgEl.src = item.src;
		imgEl.alt = item.alt || '';
		if (capEl) {
			capEl.textContent = (item.alt ? item.alt + ' — ' : '') + (lbCurrentIndex + 1) + ' / ' + lbImages.length;
		}
	}

	var trnCards = [];
	var trnCurrentIndex = 0;
	var trnLastTrigger = null;
	var trnPrevBodyOverflow = null;

	function ensureTransportModal() {
		var modal = document.getElementById('tc_trn_detail_modal');
		if (modal) return modal;

		modal = document.createElement('div');
		modal.id = 'tc_trn_detail_modal';
		modal.className = 'tc-trn-modal';
		modal.setAttribute('role', 'dialog');
		modal.setAttribute('aria-modal', 'true');
		modal.setAttribute('aria-hidden', 'true');
		modal.setAttribute('aria-label', 'Detail Unit Transport');
		modal.innerHTML =
			'<div class="tc-trn-modal-backdrop" data-tc-trn-modal-close></div>' +
			'<div class="tc-trn-modal-dialog" tabindex="-1">' +
				'<div class="tc-trn-modal-topbar">' +
					'<span class="tc-trn-modal-topbar-label"><i class="fa-solid fa-car-side" aria-hidden="true"></i> Detail Armada</span>' +
					'<div class="tc-trn-modal-topbar-right">' +
						'<div class="tc-trn-modal-nav" data-tc-trn-modal-nav>' +
							'<button type="button" class="tc-trn-modal-nav-btn" data-tc-trn-modal-prev aria-label="Unit sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>' +
							'<span class="tc-trn-modal-counter" data-tc-trn-modal-counter></span>' +
							'<button type="button" class="tc-trn-modal-nav-btn" data-tc-trn-modal-next aria-label="Unit berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>' +
						'</div>' +
						'<button type="button" class="tc-trn-modal-close" data-tc-trn-modal-close aria-label="Tutup popup">&times;</button>' +
					'</div>' +
				'</div>' +
				'<div class="tc-trn-modal-slot" data-tc-trn-modal-slot></div>' +
			'</div>';

		document.body.appendChild(modal);
		return modal;
	}

	function renderTransportModalContent() {
		var modal = ensureTransportModal();
		var card = trnCards[trnCurrentIndex];
		var slot = modal.querySelector('[data-tc-trn-modal-slot]');
		var navWrap = modal.querySelector('[data-tc-trn-modal-nav]');
		var counterEl = modal.querySelector('[data-tc-trn-modal-counter]');
		if (!card || !slot) return;

		var tpl = card.querySelector('template.tc-trn-popup-tpl');
		if (!tpl) return;

		slot.innerHTML = '';
		slot.appendChild(document.importNode(tpl.content, true));

		if (navWrap) {
			navWrap.hidden = trnCards.length <= 1;
		}
		if (counterEl) {
			counterEl.textContent = (trnCurrentIndex + 1) + ' / ' + trnCards.length;
		}

		slot.scrollTop = 0;
		var dialog = modal.querySelector('.tc-trn-modal-dialog');
		if (dialog) {
			dialog.scrollTop = 0;
		}
	}

	function openTransportModal(clickedCard, triggerEl) {
		var scope = clickedCard.closest('.tc-grid, .tc-card-slider-viewport');
		var pool = scope ? Array.prototype.slice.call(scope.querySelectorAll('.tc-trn-card')) : [clickedCard];
		trnCards = pool.filter(function (c) {
			return !!c.querySelector('template.tc-trn-popup-tpl');
		});
		if (!trnCards.length) {
			trnCards = [clickedCard];
		}

		var idx = trnCards.indexOf(clickedCard);
		trnCurrentIndex = idx !== -1 ? idx : 0;
		trnLastTrigger = triggerEl || clickedCard;

		var modal = ensureTransportModal();
		renderTransportModalContent();

		if (trnPrevBodyOverflow === null) {
			trnPrevBodyOverflow = document.body.style.overflow;
		}
		document.body.style.overflow = 'hidden';
		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');

		var dialog = modal.querySelector('.tc-trn-modal-dialog');
		if (dialog) {
			dialog.focus({ preventScroll: true });
		}
	}

	function closeTransportModal() {
		var modal = document.getElementById('tc_trn_detail_modal');
		if (!modal || !modal.classList.contains('is-open')) return;

		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		if (trnPrevBodyOverflow !== null) {
			document.body.style.overflow = trnPrevBodyOverflow;
			trnPrevBodyOverflow = null;
		} else {
			document.body.style.overflow = '';
		}

		if (trnLastTrigger && typeof trnLastTrigger.focus === 'function' && document.body.contains(trnLastTrigger)) {
			trnLastTrigger.focus({ preventScroll: true });
		}
		trnLastTrigger = null;
	}

	function stepTransportModal(delta) {
		if (!trnCards.length || trnCards.length <= 1) return;
		trnCurrentIndex = (trnCurrentIndex + delta + trnCards.length) % trnCards.length;
		renderTransportModalContent();
	}

	document.addEventListener('keydown', function (e) {
		var trnModal = document.getElementById('tc_trn_detail_modal');
		if (trnModal && trnModal.classList.contains('is-open')) {
			if (e.key === 'Escape') {
				closeTransportModal();
				return;
			}
			var targetTag = e.target && e.target.tagName ? e.target.tagName.toUpperCase() : '';
			var inFormControl = (e.target && e.target.isContentEditable) || targetTag === 'INPUT' || targetTag === 'TEXTAREA' || targetTag === 'SELECT';
			if (!inFormControl && trnCards.length > 1) {
				if (e.key === 'ArrowLeft') {
					e.preventDefault();
					stepTransportModal(-1);
				} else if (e.key === 'ArrowRight') {
					e.preventDefault();
					stepTransportModal(1);
				}
			}
			return;
		}

		var modal = document.getElementById('tc_lightbox_modal');
		if (!modal || !modal.classList.contains('is-open')) return;
		if (e.key === 'Escape') {
			closeLightbox();
		} else if (e.key === 'ArrowLeft') {
			stepLightbox(-1);
		} else if (e.key === 'ArrowRight') {
			stepLightbox(1);
		}
	});

	/* ==========================================================================
	   3. Sticky WhatsApp Booking Form Handler (Single Package & Single Transport)
	   ========================================================================== */
	document.addEventListener('submit', function (e) {
		var form = e.target.closest('[data-tc-wa-booking-form]');
		if (!form) return;

		e.preventDefault();

		var formType = form.getAttribute('data-tc-wa-booking-form');
		var itemTitle = form.getAttribute('data-item-title') || '';
		var itemUrl = form.getAttribute('data-item-url') || window.location.href;
		var itemPrice = form.getAttribute('data-item-price') || '';
		var phone = form.getAttribute('data-wa-phone') || (window.TravelCoreConfig && window.TravelCoreConfig.whatsappNumber) || '6281234567890';

		var formData = new FormData(form);
		var customerName = (formData.get('customer_name') || '').toString().trim();
		var pickup = (formData.get('pickup_location') || '-').toString().trim();
		var notes = (formData.get('notes') || '-').toString().trim();

		var lines = [];

		if (formType === 'package') {
			var travelDate = (formData.get('travel_date') || '').toString().trim();
			var paxCount = (formData.get('pax_count') || '2').toString().trim();

			lines.push('Halo Admin, saya ingin memesan *Paket Tour* berikut:');
			lines.push('');
			lines.push('🏝️ *Paket:* ' + itemTitle);
			if (itemPrice) {
				lines.push('💰 *Harga:* ' + itemPrice);
			}
			lines.push('👤 *Nama Pemesan:* ' + customerName);
			lines.push('📅 *Tanggal Tour:* ' + travelDate);
			lines.push('👥 *Jumlah Peserta:* ' + paxCount + ' Orang');
			lines.push('📍 *Lokasi Jemput:* ' + (pickup || '-'));
			if (notes && notes !== '-') {
				lines.push('📝 *Catatan:* ' + notes);
			}
			lines.push('🔗 *Link:* ' + itemUrl);
		} else {
			var rentalDate = (formData.get('rental_date') || '').toString().trim();
			var rentalDays = (formData.get('rental_days') || '1').toString().trim();
			var serviceType = (formData.get('service_type') || 'Dengan Sopir + BBM').toString().trim();

			lines.push('Halo Admin, saya ingin menyewa *Unit Transport* berikut:');
			lines.push('');
			lines.push('🚗 *Unit Kendaraan:* ' + itemTitle);
			lines.push('👤 *Nama Penyewa:* ' + customerName);
			lines.push('📅 *Tanggal Mulai Sewa:* ' + rentalDate);
			lines.push('⏱️ *Durasi Sewa:* ' + rentalDays + ' Hari');
			lines.push('🛎️ *Layanan:* ' + serviceType);
			lines.push('📍 *Lokasi Jemput/Antar:* ' + (pickup || '-'));
			if (notes && notes !== '-') {
				lines.push('📝 *Catatan:* ' + notes);
			}
			lines.push('🔗 *Link:* ' + itemUrl);
		}

		lines.push('');
		lines.push('Mohon informasi ketersediaan dan konfirmasi pemesanannya. Terima kasih!');

		var waUrl = 'https://wa.me/' + phone.replace(/[^0-9]/g, '') + '?text=' + encodeURIComponent(lines.join('\n'));
		window.open(waUrl, '_blank', 'noopener,noreferrer');
	});

	/* ==========================================================================
	   4. Card Grid Sliders (Tour Packages & Transport)
	   ========================================================================== */
	var cardSliders = [];

	function initCardSliders(root) {
		var scope = root || document;
		var nodes = [];

		if (scope.matches && scope.matches('[data-tc-card-slider]')) {
			nodes.push(scope);
		}
		if (scope.querySelectorAll) {
			nodes = nodes.concat(Array.prototype.slice.call(scope.querySelectorAll('[data-tc-card-slider]')));
		}

		nodes.forEach(function (slider) {
			if (slider.getAttribute('data-tc-slider-ready') === '1') {
				return;
			}

			var viewport = slider.querySelector('.tc-card-slider-viewport');
			if (!viewport) {
				return;
			}

			slider.setAttribute('data-tc-slider-ready', '1');

			var dotsWrap = slider.querySelector('[data-tc-slider-dots]');
			var prevBtn = slider.querySelector('[data-tc-slide-dir="-1"]');
			var nextBtn = slider.querySelector('[data-tc-slide-dir="1"]');
			var loop = slider.getAttribute('data-loop') === '1';
			var autoplay = slider.getAttribute('data-autoplay') === '1';
			var speed = parseInt(slider.getAttribute('data-speed'), 10) || 5000;
			var timer = null;
			var ticking = false;

			function gapSize() {
				var styles = window.getComputedStyle(viewport);
				var gap = parseFloat(styles.columnGap || styles.gap || '0');
				return isNaN(gap) ? 0 : gap;
			}

			function slideStep() {
				var first = viewport.firstElementChild;
				if (!first) {
					return viewport.clientWidth;
				}
				return first.getBoundingClientRect().width + gapSize();
			}

			function visibleCount() {
				var step = slideStep();
				return step > 0 ? Math.max(1, Math.round(viewport.clientWidth / step)) : 1;
			}

			function pageCount() {
				return Math.max(1, Math.ceil(viewport.children.length / visibleCount()));
			}

			function maxScroll() {
				return Math.max(0, viewport.scrollWidth - viewport.clientWidth);
			}

			function currentPage() {
				var pageWidth = slideStep() * visibleCount();
				return pageWidth > 0 ? Math.min(pageCount() - 1, Math.round(viewport.scrollLeft / pageWidth)) : 0;
			}

			function goTo(page) {
				var pageWidth = slideStep() * visibleCount();
				var target = Math.max(0, Math.min(page * pageWidth, maxScroll()));
				viewport.scrollTo({ left: target, behavior: 'smooth' });
			}

			function stepBy(direction) {
				var max = maxScroll();
				if (max <= 0) {
					return;
				}
				if (loop) {
					if (direction > 0 && viewport.scrollLeft >= max - 2) {
						viewport.scrollTo({ left: 0, behavior: 'smooth' });
						return;
					}
					if (direction < 0 && viewport.scrollLeft <= 2) {
						viewport.scrollTo({ left: max, behavior: 'smooth' });
						return;
					}
				}
				viewport.scrollBy({ left: direction * slideStep() * visibleCount(), behavior: 'smooth' });
			}

			function renderDots() {
				if (!dotsWrap) {
					return;
				}
				var pages = pageCount();
				dotsWrap.innerHTML = '';
				for (var i = 0; i < pages; i++) {
					var dot = document.createElement('button');
					dot.type = 'button';
					dot.className = 'tc-card-slider-dot';
					dot.setAttribute('role', 'tab');
					dot.setAttribute('aria-label', 'Ke slide ' + (i + 1));
					dot.setAttribute('data-tc-slide-to', String(i));
					dotsWrap.appendChild(dot);
				}
				updateDots();
			}

			function updateDots() {
				if (!dotsWrap) {
					return;
				}
				var active = currentPage();
				Array.prototype.forEach.call(dotsWrap.children, function (dot, index) {
					var on = index === active;
					dot.classList.toggle('is-active', on);
					dot.setAttribute('aria-selected', on ? 'true' : 'false');
				});
			}

			function syncNav() {
				var isStatic = maxScroll() <= 2;
				slider.classList.toggle('is-static', isStatic);
				if (prevBtn) {
					prevBtn.disabled = isStatic || (!loop && viewport.scrollLeft <= 2);
				}
				if (nextBtn) {
					nextBtn.disabled = isStatic || (!loop && viewport.scrollLeft >= maxScroll() - 2);
				}
			}

			function refresh() {
				renderDots();
				syncNav();
			}

			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					stepBy(-1);
				});
			}
			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					stepBy(1);
				});
			}
			if (dotsWrap) {
				dotsWrap.addEventListener('click', function (e) {
					var dot = e.target.closest('[data-tc-slide-to]');
					if (!dot) {
						return;
					}
					e.preventDefault();
					goTo(parseInt(dot.getAttribute('data-tc-slide-to'), 10) || 0);
				});
			}

			viewport.addEventListener('scroll', function () {
				if (ticking) {
					return;
				}
				ticking = true;
				window.requestAnimationFrame(function () {
					updateDots();
					syncNav();
					ticking = false;
				});
			}, { passive: true });

			function stopAutoplay() {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			}

			function startAutoplay() {
				stopAutoplay();
				if (!autoplay || pageCount() < 2) {
					return;
				}
				timer = window.setInterval(function () {
					if (!loop && viewport.scrollLeft >= maxScroll() - 2) {
						viewport.scrollTo({ left: 0, behavior: 'smooth' });
						return;
					}
					stepBy(1);
				}, speed);
			}

			slider.addEventListener('mouseenter', stopAutoplay);
			slider.addEventListener('mouseleave', startAutoplay);

			slider.addEventListener('keydown', function (e) {
				if ('ArrowLeft' === e.key) {
					e.preventDefault();
					stepBy(-1);
				}
				if ('ArrowRight' === e.key) {
					e.preventDefault();
					stepBy(1);
				}
			});

			slider.__tcSliderRefresh = refresh;
			cardSliders.push(slider);

			refresh();
			startAutoplay();
		});
	}

	var sliderResizeTimer = null;
	window.addEventListener('resize', function () {
		window.clearTimeout(sliderResizeTimer);
		sliderResizeTimer = window.setTimeout(function () {
			cardSliders.forEach(function (slider) {
				if (slider.__tcSliderRefresh) {
					slider.__tcSliderRefresh();
				}
			});
		}, 180);
	});

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', function () {
			initCardSliders(document);
		});
	} else {
		initCardSliders(document);
	}

	function hookElementorCardSliders() {
		if (!window.elementorFrontend || !elementorFrontend.hooks) {
			return;
		}
		['tc_packages_grid', 'tc_transport_grid'].forEach(function (name) {
			elementorFrontend.hooks.addAction('frontend/element_ready/' + name + '.default', function ($scope) {
				initCardSliders($scope && $scope[0] ? $scope[0] : document);
			});
		});
	}

	if (window.elementorFrontend && elementorFrontend.hooks) {
		hookElementorCardSliders();
	} else {
		window.addEventListener('elementor/frontend/init', hookElementorCardSliders);
	}

})();
