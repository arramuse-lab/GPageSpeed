/**
 * GPageSpeed Admin Vanilla JavaScript
 * Zero jQuery, zero React, zero REST API. Communicates via nonce-verified admin-ajax.php.
 */
(function () {
	'use strict';

	if (typeof window.gpagespeedAdmin === 'undefined') {
		return;
	}

	var cfg = window.gpagespeedAdmin;

	/**
	 * Display an accessible status toast in the top toast region.
	 *
	 * @param {string} message Text message.
	 * @param {string} type    'success' | 'error' | 'info'
	 */
	function showToast(message, type) {
		var region = document.getElementById('gps-toast-region');
		if (!region) {
			return;
		}
		var el = document.createElement('div');
		el.className = 'gps-toast gps-toast--' + (type || 'info');
		el.textContent = message;
		region.innerHTML = '';
		region.appendChild(el);
	}

	/**
	 * Escape HTML entities safely before inserting dynamic text.
	 *
	 * @param {string} str Raw string.
	 * @returns {string}
	 */
	function escapeHtml(str) {
		var div = document.createElement('div');
		div.textContent = String(str == null ? '' : str);
		return div.innerHTML;
	}

	/**
	 * Helper for POSTing FormData to admin-ajax.php with CSRF nonce.
	 *
	 * @param {string} action WordPress ajax action name.
	 * @param {FormData} [extraData] Optional additional form fields.
	 * @returns {Promise<Object>}
	 */
	function postAjax(action, extraData) {
		var fd = extraData instanceof FormData ? extraData : new FormData();
		fd.append('action', action);
		fd.append('nonce', cfg.nonce);

		return fetch(cfg.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: fd
		}).then(function (res) {
			return res.json();
		});
	}

	// 1. Live WebP quality slider readout.
	var webpRange = document.getElementById('gps_webp_quality');
	var webpOut = document.getElementById('gps_webp_quality_out');
	if (webpRange && webpOut) {
		webpRange.addEventListener('input', function () {
			webpOut.textContent = webpRange.value + '%';
		});
	}

	// 2. Clear generated minified/combined CSS & JS assets button.
	var clearAssetsBtn = document.getElementById('gps-clear-assets-top');
	if (clearAssetsBtn) {
		clearAssetsBtn.addEventListener('click', function () {
			var originalHtml = clearAssetsBtn.innerHTML;
			clearAssetsBtn.disabled = true;
			clearAssetsBtn.textContent = cfg.i18n.clearing;

			postAjax('gpagespeed_clear_assets')
				.then(function (resp) {
					if (resp && resp.success) {
						showToast(resp.data.message, 'success');
						clearAssetsBtn.innerHTML = originalHtml;
						var chip = document.getElementById('gps-assets-size-chip');
						if (chip && resp.data.stats) {
							chip.textContent = resp.data.stats.formatted;
						}
						var dashStat = document.getElementById('gps-dashboard-assets-stat');
						if (dashStat && resp.data.stats) {
							dashStat.textContent = resp.data.stats.files + ' files (' + resp.data.stats.formatted + ')';
						}
					} else {
						clearAssetsBtn.innerHTML = originalHtml;
						showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
					}
				})
				.catch(function () {
					clearAssetsBtn.innerHTML = originalHtml;
					showToast(cfg.i18n.errorGeneric, 'error');
				})
				.finally(function () {
					clearAssetsBtn.disabled = false;
				});
		});
	}

	// 3. On-demand Database Maintenance runner.
	var runDbBtn = document.getElementById('gps-run-db-cleanup');
	if (runDbBtn) {
		runDbBtn.addEventListener('click', function () {
			var checks = document.querySelectorAll('.gps-db-task-checkbox:checked');
			var fd = new FormData();
			checks.forEach(function (box) {
				fd.append('tasks[]', box.getAttribute('data-task') || '');
			});

			var label = runDbBtn.textContent;
			runDbBtn.disabled = true;
			runDbBtn.textContent = cfg.i18n.cleaning;

			postAjax('gpagespeed_run_db_cleanup', fd)
				.then(function (resp) {
					if (resp && resp.success) {
						showToast(resp.data.message, 'success');
						if (resp.data.counts) {
							Object.keys(resp.data.counts).forEach(function (key) {
								var pill = document.querySelector('[data-db-count="' + key + '"]');
								if (pill) {
									pill.textContent = String(resp.data.counts[key]);
								}
							});
						}
						var lastRun = document.getElementById('gps-db-last-run');
						if (lastRun && resp.data.last_cleanup) {
							lastRun.textContent = 'Last run: ' + resp.data.last_cleanup;
						}
					} else {
						showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
					}
				})
				.catch(function () {
					showToast(cfg.i18n.errorGeneric, 'error');
				})
				.finally(function () {
					runDbBtn.disabled = false;
					runDbBtn.textContent = label;
				});
		});
	}

	// 4. Batch Media Optimizer (Compression / WebP) chunked runner.
	var batchButtons = document.querySelectorAll('.gps-batch-trigger');
	batchButtons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var mode = btn.getAttribute('data-mode') || 'webp';
			var progressWrap = document.getElementById('gps-progress-' + mode);
			var fill = progressWrap ? progressWrap.querySelector('.gps-progress-fill') : null;
			var pctLabel = progressWrap ? progressWrap.querySelector('.gps-progress-label') : null;
			var origText = btn.textContent;

			btn.disabled = true;
			btn.textContent = cfg.i18n.processing;
			if (progressWrap) {
				progressWrap.hidden = false;
			}

			function step() {
				var fd = new FormData();
				fd.append('mode', mode);

				postAjax('gpagespeed_batch_media', fd)
					.then(function (resp) {
						if (!resp || !resp.success) {
							showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
							btn.disabled = false;
							btn.textContent = origText;
							return;
						}

						var stats = resp.data.stats || {};
						var total = stats.total || 0;
						var doneCount = mode === 'webp' ? (stats.webp || 0) : (stats.compressed || 0);
						var pct = total > 0 ? Math.min(100, Math.round((doneCount / total) * 100)) : 100;

						if (fill) {
							fill.style.width = pct + '%';
						}
						if (pctLabel) {
							pctLabel.textContent = pct + '%';
						}

						var counterEl = document.getElementById(mode === 'webp' ? 'gps-webp-counter' : 'gps-compress-counter');
						if (counterEl && total >= 0) {
							counterEl.textContent = doneCount + ' / ' + total + (mode === 'webp' ? ' WebP ready' : ' optimized');
						}

						if (resp.data.batch && !resp.data.batch.done && resp.data.batch.processed > 0) {
							step();
						} else {
							showToast(cfg.i18n.done + ' (' + doneCount + '/' + total + ')', 'success');
							btn.disabled = false;
							btn.textContent = origText;
						}
					})
					.catch(function () {
						showToast(cfg.i18n.errorGeneric, 'error');
						btn.disabled = false;
						btn.textContent = origText;
					});
			}

			step();
		});
	});

	// 5. On-demand Google PageSpeed Insights v5 analyzer.
	var psiBtn = document.getElementById('gps-run-psi');
	if (psiBtn) {
		psiBtn.addEventListener('click', function () {
			var urlInput = document.getElementById('gps-psi-url');
			var stratInput = document.getElementById('gps-psi-strategy');
			var resultsEl = document.getElementById('gps-psi-results');
			var origText = psiBtn.textContent;

			var fd = new FormData();
			fd.append('url', urlInput ? urlInput.value : '');
			fd.append('strategy', stratInput ? stratInput.value : 'mobile');

			psiBtn.disabled = true;
			psiBtn.textContent = cfg.i18n.running;
			showToast(cfg.i18n.testing, 'info');

			postAjax('gpagespeed_run_pagespeed', fd)
				.then(function (resp) {
					if (!resp || !resp.success) {
						showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
						return;
					}

					showToast(resp.data.message, 'success');
					if (resultsEl && resp.data.result) {
						renderPsiResult(resultsEl, resp.data.result);
					}
				})
				.catch(function () {
					showToast(cfg.i18n.errorGeneric, 'error');
				})
				.finally(function () {
					psiBtn.disabled = false;
					psiBtn.textContent = origText;
				});
		});
	}

	/**
	 * Render returned PageSpeed Insights result into the container.
	 *
	 * @param {HTMLElement} container Target DOM element.
	 * @param {Object} r Parsed PSI result object.
	 */
	function renderPsiResult(container, r) {
		var score = Number(r.score || 0);
		var band = score >= 90 ? 'good' : (score >= 50 ? 'warn' : 'poor');
		var metrics = r.metrics || {};
		var order = [
			['lcp', 'LCP'],
			['fcp', 'FCP'],
			['cls', 'CLS'],
			['tbt', 'TBT'],
			['si', 'Speed Index'],
			['ttfb', 'TTFB']
		];

		var cwvHtml = order.map(function (pair) {
			var m = metrics[pair[0]] || { display: '-', status: 'neutral' };
			return '<div class="gps-cwv-tile gps-cwv-tile--' + escapeHtml(m.status) + '">' +
				'<span class="gps-cwv-label">' + escapeHtml(pair[1]) + '</span>' +
				'<strong class="gps-cwv-val">' + escapeHtml(m.display) + '</strong>' +
				'</div>';
		}).join('');

		var oppsHtml = '';
		if (Array.isArray(r.opportunities) && r.opportunities.length > 0) {
			oppsHtml = '<div class="gps-opps"><h4>Top Optimization Opportunities</h4><ul class="gps-opps-list">' +
				r.opportunities.map(function (o) {
					return '<li><span>' + escapeHtml(o.title) + '</span><span class="gps-muted">' + escapeHtml(o.display) + '</span></li>';
				}).join('') +
				'</ul></div>';
		}

		container.classList.remove('is-empty');
		container.innerHTML =
			'<div class="gps-psi-summary">' +
				'<div class="gps-score-circle gps-score-circle--' + band + '">' +
					'<strong>' + escapeHtml(score) + '</strong>' +
					'<span>' + escapeHtml(String(r.strategy || 'mobile').toUpperCase()) + '</span>' +
				'</div>' +
				'<div class="gps-psi-meta">' +
					'<p class="gps-psi-url-display">' + escapeHtml(r.url) + '</p>' +
					'<p class="gps-muted">Tested on ' + escapeHtml(r.tested_at) + '</p>' +
				'</div>' +
			'</div>' +
			'<div class="gps-cwv-grid">' + cwvHtml + '</div>' +
			oppsHtml;
	}

	// 6. Confirm before full settings reset.
	var resetForm = document.getElementById('gps-reset-form');
	if (resetForm) {
		resetForm.addEventListener('submit', function (e) {
			if (!window.confirm(cfg.i18n.confirmReset)) {
				e.preventDefault();
			}
		});
	}

	// 7. Copy-to-clipboard buttons (Redirect URI & Sitemap URL).
	document.querySelectorAll('.gps-copy-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var targetId = btn.getAttribute('data-copy-target');
			var input = targetId ? document.getElementById(targetId) : null;
			if (!input) {
				return;
			}
			var val = input.value || '';
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(val).then(function () {
					showToast('Copied to clipboard.', 'success');
				});
			} else {
				input.select();
				document.execCommand('copy');
				showToast('Copied to clipboard.', 'success');
			}
		});
	});

	// 8. Google Search Console: 1-Click Submit Sitemap via OAuth API.
	var gscSubmitBtn = document.getElementById('gps-gsc-submit-sitemap');
	if (gscSubmitBtn) {
		gscSubmitBtn.addEventListener('click', function () {
			var orig = gscSubmitBtn.textContent;
			gscSubmitBtn.disabled = true;
			gscSubmitBtn.textContent = cfg.i18n.running;

			postAjax('gpagespeed_gsc_submit_sitemap')
				.then(function (resp) {
					if (resp && resp.success) {
						showToast(resp.data.message, 'success');
					} else {
						showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
					}
				})
				.catch(function () {
					showToast(cfg.i18n.errorGeneric, 'error');
				})
				.finally(function () {
					gscSubmitBtn.disabled = false;
					gscSubmitBtn.textContent = orig;
				});
		});
	}

	// 9. Google Search Console: On-demand 28-day Search Performance fetch.
	var gscStatsBtn = document.getElementById('gps-gsc-fetch-stats');
	if (gscStatsBtn) {
		gscStatsBtn.addEventListener('click', function () {
			var orig = gscStatsBtn.textContent;
			var panel = document.getElementById('gps-gsc-stats-panel');
			gscStatsBtn.disabled = true;
			gscStatsBtn.textContent = cfg.i18n.running;

			postAjax('gpagespeed_gsc_fetch_stats')
				.then(function (resp) {
					if (!resp || !resp.success) {
						showToast((resp && resp.data && resp.data.message) || cfg.i18n.errorGeneric, 'error');
						return;
					}
					showToast(resp.data.message, 'success');
					if (panel && resp.data.stats) {
						var s = resp.data.stats;
						var rowsHtml = '';
						if (Array.isArray(s.queries) && s.queries.length > 0) {
							rowsHtml = '<div class="gps-table-wrap gps-mt-16"><table class="gps-table"><thead><tr><th>Top Query</th><th>Clicks</th><th>Impressions</th><th>CTR</th><th>Position</th></tr></thead><tbody>' +
								s.queries.map(function (q) {
									return '<tr><td>' + escapeHtml(q.query) + '</td><td>' + escapeHtml(q.clicks) + '</td><td>' + escapeHtml(q.impressions) + '</td><td>' + escapeHtml(q.ctr) + '</td><td>' + escapeHtml(q.position) + '</td></tr>';
								}).join('') +
								'</tbody></table></div>';
						}
						panel.innerHTML =
							'<p class="gps-muted gps-mb-12">Period: ' + escapeHtml(s.period) + ' (updated ' + escapeHtml(s.fetched_at) + ')</p>' +
							'<div class="gps-cwv-grid" style="grid-template-columns:repeat(4,minmax(0,1fr));">' +
								'<div class="gps-cwv-tile gps-cwv-tile--good"><span class="gps-cwv-label">Total Clicks</span><strong class="gps-cwv-val">' + escapeHtml(s.clicks) + '</strong></div>' +
								'<div class="gps-cwv-tile gps-cwv-tile--good"><span class="gps-cwv-label">Impressions</span><strong class="gps-cwv-val">' + escapeHtml(s.impressions) + '</strong></div>' +
								'<div class="gps-cwv-tile"><span class="gps-cwv-label">Average CTR</span><strong class="gps-cwv-val">' + escapeHtml(s.ctr) + '</strong></div>' +
								'<div class="gps-cwv-tile"><span class="gps-cwv-label">Avg. Position</span><strong class="gps-cwv-val">' + escapeHtml(s.position) + '</strong></div>' +
							'</div>' +
							rowsHtml;
					}
				})
				.catch(function () {
					showToast(cfg.i18n.errorGeneric, 'error');
				})
				.finally(function () {
					gscStatsBtn.disabled = false;
					gscStatsBtn.textContent = orig;
				});
		});
	}

	// 10. Search Appearance: Live Homepage Google Search Snippet Preview.
	var serpPreview = document.getElementById('gps-home-serp-preview');
	if (serpPreview) {
		var serpTitleEl = document.getElementById('gps-home-serp-title');
		var serpDescEl = document.getElementById('gps-home-serp-desc');
		var homeTitleInput = document.getElementById('gps_seo_home_title');
		var homeDescInput = document.getElementById('gps_seo_home_description');
		var sepRadios = document.querySelectorAll('input[name="gpagespeed_options[seo_separator]"]');
		var siteName = serpPreview.getAttribute('data-site-name') || '';
		var tagline = serpPreview.getAttribute('data-tagline') || '';
		var fallbackDesc = serpDescEl ? serpDescEl.textContent : '';

		var getSelectedSeparator = function () {
			var checked = document.querySelector('input[name="gpagespeed_options[seo_separator]"]:checked');
			return checked ? checked.value : '-';
		};

		var renderTemplate = function (tpl) {
			var sep = getSelectedSeparator();
			return String(tpl || '')
				.replace(/\{site_title\}/g, siteName)
				.replace(/\{tagline\}/g, tagline)
				.replace(/\{separator\}/g, sep)
				.replace(/\s+/g, ' ')
				.trim();
		};

		var updateHomeSerpPreview = function () {
			if (serpTitleEl && homeTitleInput) {
				serpTitleEl.textContent = renderTemplate(homeTitleInput.value) || siteName;
			}
			if (serpDescEl && homeDescInput) {
				serpDescEl.textContent = renderTemplate(homeDescInput.value) || fallbackDesc;
			}
		};

		if (homeTitleInput) {
			homeTitleInput.addEventListener('input', updateHomeSerpPreview);
		}
		if (homeDescInput) {
			homeDescInput.addEventListener('input', updateHomeSerpPreview);
		}
		sepRadios.forEach(function (radio) {
			radio.addEventListener('change', updateHomeSerpPreview);
		});
	}
})();
