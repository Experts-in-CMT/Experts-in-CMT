/**
 * Copyright (c) 2025-2026 Kenneth Raymond
 * All rights reserved.
 *
 * Part of the Experts in CMT platform.
 * Do not copy, modify, or redistribute without permission.
 */

/**
 * ============================================================
 *  JS: Do Not Sell My Information Modal
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', function() {

	/* ============================================================
	 *  MOVE MODAL TO <body> ROOT
	 * ============================================================ */
	const modal = document.getElementById('dnsmi-modal');
	if (modal && !modal.classList.contains('dnsmi-rebased')) {
		document.body.appendChild(modal);
		modal.classList.add('dnsmi-rebased');
	}
	if (!modal) return;

	const dialog = modal.querySelector('.dnsmi-modal__dialog');
	const closeBtn = modal.querySelector('.dnsmi-modal__close');

	/* ========================================================================
	 *  Success + Form references
	 * ======================================================================== */
	const form = modal.querySelector('.dnsmi-modal__form');
	const success = modal.querySelector('.dnsmi-modal__success');

	/* ========================================================================
	 *  COOKIE HELPERS
	 * ======================================================================== */
	function setCookie(name, value, days) {
		let d = new Date();
		d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
		document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";
	}

	function getCookie(name) {
		let match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
		return match ? match[2] : null;
	}

	/* ========================================================================
	 *  Detect admin (logged-in users skip cookie logic)
	 * ======================================================================== */
	const isAdmin = document.body.classList.contains('logged-in');

	/* ========================================================================
	 *  Disable link if cookie present (non-admin only)
	 * ======================================================================== */
	const dnsmiLink = document.querySelector('a[href="#do-not-sell-my-info"]');

	if (!isAdmin && dnsmiLink && getCookie('dnsmi_submitted')) {
		dnsmiLink.textContent = "Your data will not be sold to any 3rd party.";
		dnsmiLink.removeAttribute('href');
		dnsmiLink.style.pointerEvents = 'none';
		dnsmiLink.style.opacity = '0.7';
	}

	/* ============================================================
	 *  Reset screens (used on EVERY close)
	 * ============================================================ */
	function dnsmiResetScreens() {
		if (form && success) {
			form.style.display = 'block';
			success.style.display = 'none';
			form.reset();

			// REMOVE success-active class
			modal.classList.remove('success-active');
		}
	}

	/* ========================================================================
	 *  OPEN HANDLER
	 * ======================================================================== */
	let lastTrigger = null;

	function openModal(trigger) {
		lastTrigger = trigger || null;
		modal.classList.add('is-active');
		modal.setAttribute('aria-hidden', 'false');
		const first = modal.querySelector('.dnsmi-modal__input') || closeBtn;
		if (first) first.focus();
	}

	function closeModal() {
		if (!modal.classList.contains('is-active')) return;
		modal.classList.remove('is-active');
		modal.setAttribute('aria-hidden', 'true');
		dnsmiResetScreens();
		if (lastTrigger && document.contains(lastTrigger)) lastTrigger.focus();
		lastTrigger = null;
	}

	document
		.querySelectorAll('a[href="#do-not-sell-my-info"]')
		.forEach(link => {
			link.addEventListener('click', function(e) {
				e.preventDefault();
				openModal(link);
			});
		});

	// Keep Tab inside the open dialog
	modal.addEventListener('keydown', function(e) {
		if (e.key !== 'Tab') return;
		const items = Array.from(
			modal.querySelectorAll('button, input, select, textarea, a[href]')
		).filter(el => el.offsetParent !== null);
		if (!items.length) return;
		const first = items[0];
		const last = items[items.length - 1];
		if (e.shiftKey && document.activeElement === first) {
			e.preventDefault();
			last.focus();
		} else if (!e.shiftKey && document.activeElement === last) {
			e.preventDefault();
			first.focus();
		}
	});

	/* ========================================================================
	 *  CLOSE HANDLERS
	 * ======================================================================== */

	closeBtn.addEventListener('click', closeModal);

	modal.addEventListener('click', function(e) {
		if (!dialog.contains(e.target)) closeModal();
	});

	document.addEventListener('keyup', function(e) {
		if (e.key === 'Escape') closeModal();
	});

	modal.querySelectorAll('[data-dnsmi-close]').forEach(el => {
		el.addEventListener('click', closeModal);
	});

	/* ========================================================================
	 *  SUBMIT → CLEAR FORM + SHOW SUCCESS SCREEN
	 * ======================================================================== */
	if (form && success) {
		form.addEventListener('submit', function(e) {
			e.preventDefault();

			if (!isAdmin) {
				setCookie('dnsmi_submitted', 'true', 365);
			}

			form.reset();
			form.style.display = 'none';
			success.style.display = 'block';

			// ADD success-active class
			modal.classList.add('success-active');

			// Move focus to the confirmation
			const done = success.querySelector('[data-dnsmi-close]');
			if (done) done.focus();

			if (!isAdmin && dnsmiLink) {
				dnsmiLink.textContent = "Your data will not be sold to any 3rd party.";
				dnsmiLink.removeAttribute('href');
				dnsmiLink.style.pointerEvents = 'none';
				dnsmiLink.style.opacity = '0.7';
			}
		});
	}

});
