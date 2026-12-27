document.addEventListener('DOMContentLoaded', function () {
	var demoEnquiry = document.querySelector('[data-demo-enquiry]');
	if (demoEnquiry) {
		demoEnquiry.addEventListener('submit', function (event) {
			event.preventDefault();
			var note = demoEnquiry.parentElement.querySelector('.fform__note');
			if (!note) {
				note = document.createElement('p');
				note.setAttribute('role', 'status');
				demoEnquiry.before(note);
			}
			note.className = 'fform__note fform__note--ok';
			note.textContent = 'Demo complete — thank you! No information was sent or stored.';
		});
	}
	var button = document.querySelector('.menu-btn');
	var panel = document.getElementById('menu-panel');

	if (button && panel) {
		function setMenuOpen(open) {
			panel.hidden = !open;
			button.setAttribute('aria-expanded', String(open));
		}

		button.addEventListener('click', function () {
			setMenuOpen(panel.hidden);
		});

		panel.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				setMenuOpen(false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !panel.hidden) {
				setMenuOpen(false);
				button.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (!panel.hidden && !panel.contains(event.target) && !button.contains(event.target)) {
				setMenuOpen(false);
			}
		});
	}

	/* close the mobile panel if the window grows into the desktop nav */
	var desktop = window.matchMedia('(min-width: 1060px)');
	function syncMenu() {
		if (desktop.matches && button && panel) {
			panel.hidden = true;
			button.setAttribute('aria-expanded', 'false');
		}
	}
	if (desktop.addEventListener) { desktop.addEventListener('change', syncMenu); }

	/* header shadow once the page scrolls */
	var header = document.querySelector('.site-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* scroll reveal */
	var items = document.querySelectorAll('[data-reveal]');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
		items.forEach(function (el) { io.observe(el); });
	} else {
		items.forEach(function (el) { el.classList.add('is-in'); });
	}
	
		/* top announcement bar: close for this visit */
	var topbar = document.getElementById('topbar');
	if (topbar) {
		var topbarClose = topbar.querySelector('.topbar__close');
		if (topbarClose) {
			topbarClose.addEventListener('click', function () {
				document.documentElement.classList.add('no-topbar');
				try { sessionStorage.setItem('chaatcoBar', '1'); } catch (e) {}
			});
		}
	}

		/* enquiry form: prevent double submits */
	var enquiryForm = document.querySelector('.fform');
	if (enquiryForm) {
		enquiryForm.addEventListener('submit', function () {
			var btn = enquiryForm.querySelector('button[type="submit"]');
			if (btn && enquiryForm.checkValidity()) {
				btn.disabled = true;
				btn.style.opacity = '.7';
			}
		});
	}
});


/* ==========================================================================
   CHAAT AND CO PRODUCT DETAIL MODAL
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
	const modal = document.getElementById('spProductModal');

	if (!modal) return;

	const modalCard = modal.querySelector('.sp-product-modal-card');
	const closeButton = modal.querySelector('.sp-product-modal-close');
	const backdrop = modal.querySelector('.sp-product-modal-backdrop');

	const modalImage = document.getElementById('spModalImage');
	const noImage = document.getElementById('spModalNoImage');
	const modalTitle = document.getElementById('spModalTitle');
	const modalDescription = document.getElementById('spModalDescription');
	const modalPack = document.getElementById('spModalPack');
	const modalPackWrap = document.getElementById('spModalPackWrap');
	const modalBadge = document.getElementById('spModalBadge');

	let previousFocus = null;

	function openProductModal(button) {
		previousFocus = button;

		const title = button.dataset.title || 'Product';
		const description = button.dataset.description || '';
		const pack = button.dataset.pack || '';
		const badge = button.dataset.badge || '';
		const image = button.dataset.image || '';

		modalTitle.textContent = title;
		modalDescription.textContent = description;

		modalDescription.hidden = !description;

		modalPack.textContent = pack;
		modalPackWrap.hidden = !pack;

		modalBadge.textContent = badge;
		modalBadge.classList.toggle('is-visible', Boolean(badge));

		if (image) {
			modalImage.src = image;
			modalImage.alt = title;
			modalImage.style.display = 'block';
			noImage.classList.remove('is-visible');
		} else {
			modalImage.removeAttribute('src');
			modalImage.style.display = 'none';
			noImage.classList.add('is-visible');
		}

		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('sp-modal-active');
		document.body.style.overflow = 'hidden';

		closeButton.focus();
	}

	function closeProductModal() {
		if (!modal.classList.contains('is-open')) return;

		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');

		document.body.classList.remove('sp-modal-active');
		document.body.style.overflow = '';

		if (previousFocus) {
			previousFocus.focus();
		}
	}

	document.querySelectorAll('.sp-product-trigger').forEach(function (button) {
		button.addEventListener('click', function () {
			openProductModal(button);
		});
	});

	closeButton.addEventListener('click', closeProductModal);
	backdrop.addEventListener('click', closeProductModal);

	document.addEventListener('keydown', function (event) {
		if (!modal.classList.contains('is-open')) return;

		if (event.key === 'Escape') {
			closeProductModal();
		}

		// Keep keyboard focus inside the open modal.
		if (event.key === 'Tab') {
			const focusable = modalCard.querySelectorAll(
				'button:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
			);

			if (!focusable.length) return;

			const first = focusable[0];
			const last = focusable[focusable.length - 1];

			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});
});


/* ==========================================================================
   FRANCHISE POPUP
========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const popup = document.getElementById('franchisePopup');

    if (!popup) return;

    const closeButton = popup.querySelector('.franchise-popup__close');
    const laterButton = popup.querySelector('.franchise-popup__later');
    const overlay = popup.querySelector('.franchise-popup__overlay');

    function closePopup() {
        popup.classList.remove('is-visible');
        popup.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('franchise-popup-open');

        sessionStorage.setItem('chaatcoFranchisePopupSeen', 'true');
    }

    function openPopup() {
        popup.classList.add('is-visible');
        popup.setAttribute('aria-hidden', 'false');
        document.body.classList.add('franchise-popup-open');
    }

    if (!sessionStorage.getItem('chaatcoFranchisePopupSeen')) {
        setTimeout(openPopup, 800);
    }

    closeButton.addEventListener('click', closePopup);
    laterButton.addEventListener('click', closePopup);
    overlay.addEventListener('click', closePopup);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && popup.classList.contains('is-visible')) {
            closePopup();
        }
    });

});

/* ==========================================================================
   REVIEW SUCCESS MESSAGE
========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const notice = document.getElementById('reviewSuccessNotice');

    if (!notice) return;

    // Remove the success message after 5 seconds.
    setTimeout(function () {
        notice.style.transition = 'opacity 0.5s ease';
        notice.style.opacity = '0';

        setTimeout(function () {
            notice.remove();
        }, 500);

    }, 5000);

    // Remove the submitted parameter from the URL.
    const url = new URL(window.location.href);

    if (url.searchParams.has('review_status')) {
        url.searchParams.delete('review_status');

        window.history.replaceState(
            {},
            document.title,
            url.pathname + url.search + url.hash
        );
    }

});