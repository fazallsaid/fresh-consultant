/**
 * FRESH Consultant Front-End Interactivity
 * - Sticky header transition, mobile drawer, & accessible search modal
 * - AJAX catalog filtering, sorting, and pagination with loading/error states
 * - Detail page accordions, sticky tab scroll-spy, and quick registration AJAX
 * - Multi-step registration wizard (3 steps) with validation and toast notifications
 */
(function () {
	'use strict';

	const cfg = window.fcApp || { ajaxUrl: '/wp-admin/admin-ajax.php', nonce: '' };

	/* ======================================================================
	   1. Toast Helper
	   ====================================================================== */
	function showToast(message, type) {
		const region = document.getElementById('fc-toast-region');
		if (!region) return;

		const toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + (type === 'error' ? 'error' : 'success');
		toast.textContent = message;
		region.appendChild(toast);

		window.setTimeout(function () {
			toast.remove();
		}, 4500);
	}

	/* ======================================================================
	   2. Header Scroll State, Dropdown, Mobile Drawer & Search Modal
	   ====================================================================== */
	const header = document.getElementById('site-header');
	if (header && header.dataset.overlay === '1') {
		const onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 40);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	const dropdownTrigger = document.querySelector('.fc-nav__dropdown-trigger');
	if (dropdownTrigger) {
		const parentLi = dropdownTrigger.closest('.fc-nav__has-dropdown');
		dropdownTrigger.addEventListener('click', function () {
			const expanded = dropdownTrigger.getAttribute('aria-expanded') === 'true';
			dropdownTrigger.setAttribute('aria-expanded', String(!expanded));
			if (parentLi) parentLi.classList.toggle('is-open', !expanded);
		});
	}

	const mobileToggle = document.getElementById('fc-mobile-toggle');
	const mobileDrawer = document.getElementById('fc-mobile-drawer');
	if (mobileToggle && mobileDrawer) {
		mobileToggle.addEventListener('click', function () {
			const isOpen = !mobileDrawer.hidden;
			mobileDrawer.hidden = isOpen;
			mobileToggle.setAttribute('aria-expanded', String(!isOpen));
		});
	}

	const searchModal = document.getElementById('fc-search-modal');
	const openSearchBtn = document.getElementById('fc-open-search');
	const modalSearchInput = document.getElementById('fc-modal-search-input');

	function closeSearchModal() {
		if (!searchModal) return;
		searchModal.hidden = true;
		if (openSearchBtn) openSearchBtn.focus();
	}

	if (openSearchBtn && searchModal) {
		openSearchBtn.addEventListener('click', function () {
			const catalogInput = document.getElementById('fc-search-input');
			if (catalogInput) {
				catalogInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
				catalogInput.focus();
				return;
			}
			searchModal.hidden = false;
			if (modalSearchInput) modalSearchInput.focus();
		});

		searchModal.querySelectorAll('[data-close-search]').forEach(function (el) {
			el.addEventListener('click', closeSearchModal);
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			if (searchModal && !searchModal.hidden) closeSearchModal();
			if (mobileDrawer && !mobileDrawer.hidden) {
				mobileDrawer.hidden = true;
				if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
			}
		}
	});

	/* ======================================================================
	   3. Katalog AJAX Filtering & Pagination (Design 1.1)
	   ====================================================================== */
	const filterForm = document.getElementById('fc-catalog-filter-form');
	if (filterForm) {
		const state = { pageSertifikasi: 1, pageNonSertifikasi: 1 };
		const certSection = document.getElementById('section-sertifikasi');
		const nonCertSection = document.getElementById('section-non-sertifikasi');
		const certResults = document.getElementById('fc-results-sertifikasi');
		const nonCertResults = document.getElementById('fc-results-non-sertifikasi');
		const loadingCert = document.getElementById('fc-loading-sertifikasi');
		const loadingNonCert = document.getElementById('fc-loading-non-sertifikasi');
		const errorBox = document.getElementById('fc-catalog-error');
		const retryBtn = document.getElementById('fc-catalog-retry');

		function setLoading(isLoading) {
			if (loadingCert) loadingCert.hidden = !isLoading;
			if (loadingNonCert) loadingNonCert.hidden = !isLoading;
		}

		function fetchCatalog() {
			setLoading(true);
			if (errorBox) errorBox.hidden = true;

			const formData = new FormData(filterForm);
			formData.append('action', 'fc_filter_pelatihan');
			formData.append('nonce', cfg.nonce);
			formData.append('page_sertifikasi', String(state.pageSertifikasi));
			formData.append('page_non_sertifikasi', String(state.pageNonSertifikasi));

			fetch(cfg.ajaxUrl, {
				method: 'POST',
				body: formData,
			})
				.then(function (res) {
					if (!res.ok) throw new Error('HTTP ' + res.status);
					return res.json();
				})
				.then(function (payload) {
					if (!payload || !payload.success) {
						throw new Error('Invalid response');
					}
					const data = payload.data;
					if (certResults) certResults.innerHTML = data.sertifikasi.html;
					if (nonCertResults) nonCertResults.innerHTML = data.non_sertifikasi.html;

					const filterSert = data.filter_sertifikasi || '';
					if (certSection) {
						certSection.hidden = filterSert === 'non-sertifikasi';
					}
					if (nonCertSection) {
						nonCertSection.hidden = filterSert === 'sertifikasi';
					}
				})
				.catch(function () {
					if (errorBox) errorBox.hidden = false;
					showToast('Gagal memperbarui katalog pelatihan.', 'error');
				})
				.finally(function () {
					setLoading(false);
				});
		}

		filterForm.addEventListener('submit', function (e) {
			e.preventDefault();
			state.pageSertifikasi = 1;
			state.pageNonSertifikasi = 1;
			fetchCatalog();
		});

		filterForm.querySelectorAll('select').forEach(function (selectEl) {
			selectEl.addEventListener('change', function () {
				state.pageSertifikasi = 1;
				state.pageNonSertifikasi = 1;
				fetchCatalog();
			});
		});

		if (retryBtn) {
			retryBtn.addEventListener('click', fetchCatalog);
		}

		document.addEventListener('click', function (e) {
			const pageBtn = e.target.closest('.fc-page-btn');
			if (pageBtn && !pageBtn.disabled) {
				const nav = pageBtn.closest('.fc-pagination');
				const targetPage = parseInt(pageBtn.dataset.page || '1', 10);
				if (nav && nav.dataset.group === 'non-sertifikasi') {
					state.pageNonSertifikasi = targetPage;
				} else {
					state.pageSertifikasi = targetPage;
				}
				fetchCatalog();
				if (nav && nav.closest('section')) {
					nav.closest('section').scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			}

			if (e.target.closest('.fc-reset-filter-btn')) {
				filterForm.reset();
				const searchField = document.getElementById('fc-search-input');
				if (searchField) searchField.value = '';
				state.pageSertifikasi = 1;
				state.pageNonSertifikasi = 1;
				fetchCatalog();
			}
		});
	}

	/* ======================================================================
	   4. Detail Page Accordions & Sticky Tab Scroll-Spy (Design 1.2)
	   ====================================================================== */
	document.querySelectorAll('.fc-accordion__trigger').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const card = btn.closest('.fc-accordion');
			if (!card) return;
			const willOpen = !card.classList.contains('is-open');
			card.classList.toggle('is-open', willOpen);
			btn.setAttribute('aria-expanded', String(willOpen));
		});
	});

	const detailTabs = document.querySelectorAll('.fc-detail-tab');
	if (detailTabs.length > 0 && 'IntersectionObserver' in window) {
		const sectionIds = Array.from(detailTabs).map(function (tab) {
			return tab.getAttribute('href').replace('#', '');
		});
		const observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						detailTabs.forEach(function (tab) {
							const match = tab.getAttribute('href') === '#' + entry.target.id;
							tab.classList.toggle('is-active', match);
						});
					}
				});
			},
			{ rootMargin: '-150px 0px -65% 0px', threshold: 0.05 }
		);
		sectionIds.forEach(function (id) {
			const el = document.getElementById(id);
			if (el) observer.observe(el);
		});
	}

	/* ======================================================================
	   5. Form Validation & AJAX Submit Helpers
	   ====================================================================== */
	function clearFormErrors(container) {
		container.querySelectorAll('.fc-field').forEach(function (f) {
			f.classList.remove('has-error');
		});
		container.querySelectorAll('.fc-field-error').forEach(function (err) {
			err.textContent = '';
		});
	}

	function setFieldError(form, name, msg) {
		const input = form.querySelector('[name="' + name + '"]');
		const errSpan = form.querySelector('[data-error-for="' + name + '"]');
		if (input && input.closest('.fc-field')) {
			input.closest('.fc-field').classList.add('has-error');
		}
		if (errSpan) errSpan.textContent = msg;
	}

	function validateScope(form, scope) {
		clearFormErrors(scope);
		let isValid = true;
		const fields = scope.querySelectorAll('input[required], select[required], textarea[required]');

		fields.forEach(function (el) {
			const val = (el.value || '').trim();
			if (!val) {
				setFieldError(form, el.name, 'Kolom ini wajib diisi.');
				isValid = false;
				return;
			}
			if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
				setFieldError(form, el.name, 'Format email tidak valid.');
				isValid = false;
				return;
			}
			if (el.type === 'tel' && !/^[0-9+\-\s]{9,18}$/.test(val)) {
				setFieldError(form, el.name, 'Masukkan 9 sampai 18 digit nomor HP/WA.');
				isValid = false;
			}
		});
		return isValid;
	}

	function setSubmitLoading(form, isLoading) {
		const btn = form.querySelector('[data-submit-btn]');
		if (!btn) return;
		btn.disabled = isLoading;
		const spinner = btn.querySelector('.fc-btn__spinner');
		if (spinner) spinner.hidden = !isLoading;
	}

	function submitRegistrationForm(form, alertEl, onSuccess) {
		const formData = new FormData(form);
		formData.append('action', 'fc_submit_pendaftaran');
		formData.append('nonce', cfg.nonce);

		setSubmitLoading(form, true);
		if (alertEl) {
			alertEl.hidden = true;
			alertEl.className = 'fc-form-alert';
		}

		fetch(cfg.ajaxUrl, {
			method: 'POST',
			body: formData,
		})
			.then(function (res) {
				return res.json();
			})
			.then(function (payload) {
				if (payload && payload.success) {
					const msg = payload.data.message || 'Pendaftaran berhasil dikirim.';
					showToast(msg, 'success');
					if (alertEl) {
						alertEl.textContent = msg;
						alertEl.className = 'fc-form-alert is-success';
						alertEl.hidden = false;
					}
					if (typeof onSuccess === 'function') onSuccess(msg);
				} else {
					const errMsg = (payload && payload.data && payload.data.message) || 'Mohon periksa kembali isian formulir Anda.';
					if (payload && payload.data && payload.data.errors) {
						Object.keys(payload.data.errors).forEach(function (field) {
							setFieldError(form, field, payload.data.errors[field]);
						});
					}
					if (alertEl) {
						alertEl.textContent = errMsg;
						alertEl.className = 'fc-form-alert is-error';
						alertEl.hidden = false;
					}
					showToast(errMsg, 'error');
				}
			})
			.catch(function () {
				const netErr = 'Gagal terhubung ke server. Silakan coba beberapa saat lagi.';
				if (alertEl) {
					alertEl.textContent = netErr;
					alertEl.className = 'fc-form-alert is-error';
					alertEl.hidden = false;
				}
				showToast(netErr, 'error');
			})
			.finally(function () {
				setSubmitLoading(form, false);
			});
	}

	/* Quick Registration Form (Design 1.2) */
	const quickForm = document.getElementById('fc-quick-reg-form');
	if (quickForm) {
		const quickAlert = document.getElementById('fc-quick-form-alert');
		quickForm.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validateScope(quickForm, quickForm)) {
				showToast('Lengkapi semua kolom wajib terlebih dahulu.', 'error');
				return;
			}
			submitRegistrationForm(quickForm, quickAlert, function () {
				const keepJudul = quickForm.querySelector('#q_judul') ? quickForm.querySelector('#q_judul').value : '';
				quickForm.reset();
				if (quickForm.querySelector('#q_judul')) {
					quickForm.querySelector('#q_judul').value = keepJudul;
				}
			});
		});
	}

	/* Multi-Step Registration Wizard (Design 1.3) */
	const multiForm = document.getElementById('fc-multistep-form');
	if (multiForm) {
		const stepLabels = {
			1: 'Kebutuhan Pelatihan',
			2: 'Jadwal & Lokasi',
			3: 'Data Kontak PIC',
		};
		const panes = multiForm.querySelectorAll('.fc-step-pane');
		const bars = document.querySelectorAll('.fc-stepper__bar');
		const progressEl = document.getElementById('fc-stepper-progress');
		const counterEl = document.getElementById('fc-step-counter');
		const labelEl = document.getElementById('fc-step-label');
		const summaryEl = document.getElementById('fc-step-summary');
		const alertEl = document.getElementById('fc-multistep-alert');
		const successBox = document.getElementById('fc-reg-success');
		const successMsg = document.getElementById('fc-reg-success-msg');
		const resetBtn = document.getElementById('fc-reg-reset-btn');

		let currentStep = 1;

		function updateSummary() {
			if (!summaryEl) return;
			const judul = (multiForm.querySelector('#ms_judul').value || '-').trim();
			const peserta = (multiForm.querySelector('#ms_peserta').value || '-').trim();
			const perusahaan = (multiForm.querySelector('#ms_perusahaan').value || '-').trim();
			const metode = (multiForm.querySelector('#ms_metode').value || '-').trim();
			const sertifikasi = (multiForm.querySelector('#ms_sertifikasi').value || '-').trim();
			const tanggal = (multiForm.querySelector('#ms_tanggal').value || '-').trim();
			const lokasi = (multiForm.querySelector('#ms_lokasi').value || '-').trim();

			summaryEl.textContent = '';
			const items = [
				['Program: ', judul + ' (' + peserta + ')'],
				['Perusahaan: ', perusahaan],
				['Pelaksanaan: ', metode + ' | ' + sertifikasi + ' | ' + tanggal + ' (' + lokasi + ')'],
			];
			items.forEach(function (pair) {
				const p = document.createElement('div');
				const b = document.createElement('strong');
				b.textContent = pair[0];
				p.appendChild(b);
				p.appendChild(document.createTextNode(pair[1]));
				summaryEl.appendChild(p);
			});
		}

		function goToStep(step) {
			currentStep = step;
			panes.forEach(function (pane) {
				const isMatch = parseInt(pane.dataset.step, 10) === step;
				pane.hidden = !isMatch;
				pane.classList.toggle('is-active', isMatch);
			});
			bars.forEach(function (bar) {
				const idx = parseInt(bar.dataset.bar, 10);
				bar.classList.toggle('is-active', idx === step);
				bar.classList.toggle('is-done', idx < step);
			});
			if (progressEl) progressEl.setAttribute('aria-valuenow', String(step));
			if (counterEl) counterEl.textContent = 'Langkah ' + step + ' dari 3';
			if (labelEl) labelEl.textContent = stepLabels[step] || '';
			if (step === 3) updateSummary();
		}

		multiForm.querySelectorAll('[data-next-step]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const activePane = multiForm.querySelector('.fc-step-pane[data-step="' + currentStep + '"]');
				if (activePane && !validateScope(multiForm, activePane)) {
					showToast('Mohon lengkapi kolom wajib pada langkah ini.', 'error');
					return;
				}
				goToStep(parseInt(btn.dataset.nextStep, 10));
			});
		});

		multiForm.querySelectorAll('[data-prev-step]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				goToStep(parseInt(btn.dataset.prevStep, 10));
			});
		});

		multiForm.addEventListener('submit', function (e) {
			e.preventDefault();
			const activePane = multiForm.querySelector('.fc-step-pane[data-step="3"]');
			if (activePane && !validateScope(multiForm, activePane)) {
				showToast('Mohon lengkapi data kontak PIC dengan benar.', 'error');
				return;
			}
			submitRegistrationForm(multiForm, alertEl, function (msg) {
				multiForm.hidden = true;
				if (successMsg) successMsg.textContent = msg;
				if (successBox) successBox.hidden = false;
			});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				multiForm.reset();
				clearFormErrors(multiForm);
				if (alertEl) alertEl.hidden = true;
				if (successBox) successBox.hidden = true;
				multiForm.hidden = false;
				goToStep(1);
			});
		}
	}
})();
