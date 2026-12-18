(function ($) {
	'use strict';

	var SEOPUL_NEXT_STEPS_SAVED_TAB_KEY = 'seopulLastSavedTab';

	function getSeopulActiveTabHref() {
		var h = window.location.hash || '';
		if (h && h.charAt(0) === '#') {
			return h;
		}
		try {
			h = window.localStorage.getItem('seopulActiveTab') || '';
		} catch (e) {
			h = '';
		}
		if (h && h.charAt(0) === '#') {
			return h;
		}
		return '#seopul-tab-dashboard';
	}

	function hasSettingsJustSaved() {
		if (typeof seopulAdmin !== 'undefined' && seopulAdmin.showNextStepsAfterSave) {
			return true;
		}
		try {
			return new URLSearchParams(window.location.search).has('settings-updated');
		} catch (e) {
			return /[?&]settings-updated(=|&|$)/.test(window.location.search || '');
		}
	}

	function setBannerHidden($el, hide) {
		if (hide) {
			$el.attr('hidden', 'hidden');
		} else {
			$el.removeAttr('hidden');
		}
	}

	function syncNextStepsBannerVisibility(activeTabHref) {
		if (!activeTabHref || activeTabHref.charAt(0) !== '#') {
			activeTabHref = '#seopul-tab-general';
		}
		if (!hasSettingsJustSaved()) {
			$('.seopul-next-steps-banner').each(function () {
				setBannerHidden($(this), true);
			});
			return;
		}
		var savedTab = '';
		try {
			savedTab = window.sessionStorage.getItem(SEOPUL_NEXT_STEPS_SAVED_TAB_KEY) || '';
		} catch (e) {
			savedTab = '';
		}
		if (!savedTab) {
			try {
				savedTab = window.localStorage.getItem(SEOPUL_NEXT_STEPS_SAVED_TAB_KEY) || '';
			} catch (e2) {
				savedTab = '';
			}
		}
		if (!savedTab) {
			savedTab = activeTabHref;
		}
		var map = {
			'#seopul-tab-general': 'seopul-next-steps-banner-general',
			'#seopul-tab-placement': 'seopul-next-steps-banner-placement',
			'#seopul-tab-auto-guestpost': 'seopul-next-steps-banner-guestpost'
		};
		var targetBannerId = map[savedTab];
		if (!targetBannerId) {
			$('.seopul-next-steps-banner').each(function () {
				setBannerHidden($(this), true);
			});
			return;
		}
		var viewingSavedTab = activeTabHref === savedTab;
		$('.seopul-next-steps-banner').each(function () {
			var $b = $(this);
			var isThisBanner = this.id === targetBannerId;
			var dismissed = !!$b.data('seopulNextStepsDismissed');
			var show = isThisBanner && viewingSavedTab && !dismissed;
			setBannerHidden($b, !show);
		});
	}

	function activateTab(hash) {
		var $tabs = $('.seopul-nav-tabs .nav-tab');
		var $panels = $('.seopul-tab-panel');
		if (!hash) {
			hash = '#seopul-tab-dashboard';
		}
		var $activeTab = $tabs.filter('[href="' + hash + '"]');
		var $activePanel = $(hash);
		if (!$activeTab.length || !$activePanel.length) {
			$activeTab = $tabs.first();
			$activePanel = $($activeTab.attr('href'));
		}

		$tabs.removeClass('nav-tab-active');
		$activeTab.addClass('nav-tab-active');

		$panels.removeClass('is-active').attr('aria-hidden', 'true');
		$activePanel.addClass('is-active').attr('aria-hidden', 'false');

		try {
			window.localStorage.setItem('seopulActiveTab', $activeTab.attr('href'));
		} catch (e) {}

		var tabHref = $activeTab.attr('href') || hash || '#seopul-tab-dashboard';
		syncNextStepsBannerVisibility(tabHref);

		if (hash === '#seopul-tab-dashboard' || tabHref === '#seopul-tab-dashboard') {
			loadDashboardStats();
		}
	}

	function showInlineNotice($target, message, type) {
		var cls = type === 'error' ? 'notice-error' : 'notice-success';
		var $n = $('<div class="notice ' + cls + ' inline"><p></p></div>');
		$n.find('p').text(message || '');
		$target.empty().append($n);
		setTimeout(function () {
			$n.fadeOut(200, function () {
				$n.remove();
			});
		}, 3500);
	}

	function renderLinks(placements) {
		if (!placements || typeof placements !== 'object') {
			return '<p>No links returned.</p>';
		}

		var labels = {
			top: 'Header',
			body: 'Body',
			footer: 'Footer',
			breadcrumb: 'Breadcrumb',
			sidebar: 'Sidebar'
		};

		var html = '';
		var hasAny = false;

		Object.keys(labels).forEach(function (slug) {
			var label = labels[slug];
			var content = placements[slug];
			if (!content) {
				return;
			}
			hasAny = true;
			html += '<strong>' + escapeHtml(label) + '</strong>';
			html += '<div class="seopul-preview-placement seopul-preview-' + slug + '"><ul class="seopul-preview-link-list"><li>' + content + '</li></ul></div>';
		});

		if (!hasAny) {
			return '<p>No links returned.</p>';
		}

		return html;
	}

	function escapeHtml(text) {
		var div = document.createElement('div');
		div.textContent = text;
		return div.innerHTML;
	}

	function getAllDomainKeys() {
		var keys = [];
		$('.seopul-domain-key-input').each(function () {
			var v = ($(this).val() || '').trim();
			if (v && keys.indexOf(v) === -1) keys.push(v);
		});
		return keys.join(',');
	}

	function setDomainKeyStatus(status, message, $el) {
		$el = ($el && $el.length) ? $el : $('.seopul-domain-key-status').first();
		$el.removeClass('is-checking is-valid is-invalid').empty();
		var dot = '<span class="seopul-status-dot" aria-hidden="true"></span>';
		if (status === 'checking') {
			$el.addClass('is-checking').html(dot + '<span class="seopul-status-text">' + (seopulAdmin.i18n.validatingKey || 'Checking…') + '</span>');
		} else if (status === 'valid') {
			$el.addClass('is-valid').html(dot + '<span class="seopul-status-text">' + escapeHtml(message || (seopulAdmin.i18n.keyValid || 'Valid')) + '</span>');
		} else if (status === 'invalid') {
			$el.addClass('is-invalid').html(dot + '<span class="seopul-status-text">' + escapeHtml(message || (seopulAdmin.i18n.keyInvalid || 'Invalid or waiting for approval')) + '</span>');
		}
	}

	function validateDomainKey(key, done, $el) {
		if (!seopulAdmin || !seopulAdmin.ajaxUrl || !seopulAdmin.validateDomainKeyNonce) {
			if (done) done(false, '');
			return;
		}
		setDomainKeyStatus('checking', '', $el);
		$.ajax({
			url: seopulAdmin.ajaxUrl,
			type: 'POST',
			data: {
				action: 'seopul_validate_domain_key',
				nonce: seopulAdmin.validateDomainKeyNonce,
				domain_key: key || ''
			},
			success: function (res) {
				var valid = res && res.data && res.data.valid;
				var msg = (res && res.data && res.data.message) ? res.data.message : '';
				setDomainKeyStatus(valid ? 'valid' : 'invalid', msg, $el);
				if (done) done(valid, msg);
			},
			error: function () {
				setDomainKeyStatus('invalid', seopulAdmin.i18n.requestFailed || 'Error', $el);
				if (done) done(false, '');
			}
		});
	}

	$(function () {
		$('#seopul-settings-form').on('submit', function (e) {
			var $keyField = $('#seopul_domain_key');
			if ($keyField.length) {
				var key = getAllDomainKeys();
				if (!key) {
					e.preventDefault();
					var reqMsg = (typeof seopulAdmin !== 'undefined' && seopulAdmin.i18n && seopulAdmin.i18n.keyRequired)
						? seopulAdmin.i18n.keyRequired
						: 'Domain key is required';
					setDomainKeyStatus('invalid', reqMsg);
					window.location.hash = '#seopul-tab-general';
					activateTab('#seopul-tab-general');
					var $domainGroup = $keyField.closest('[data-seopul-collapsible]');
					if ($domainGroup.length) {
						expandSeopulCollapsible($domainGroup);
					}
					$keyField.trigger('focus');
					return false;
				}
				setDomainKeyStatus('checking');
			}

			var $prefixFields = $('.seopul-guestpost-prefix-input');
			if ($prefixFields.length) {
				var invalidField = null;
				$prefixFields.each(function() {
					var prefixVal = ($(this).val() || '').trim();
					if (prefixVal !== '' && !validateGuestpostPrefix(prefixVal)) {
						invalidField = $(this);
						return false;
					}
				});
				if (invalidField) {
					e.preventDefault();
					var prefixErrMsg = (typeof seopulAdmin !== 'undefined' && seopulAdmin.i18n && seopulAdmin.i18n.invalidGpPrefix)
						? seopulAdmin.i18n.invalidGpPrefix
						: 'Guest post prefix must start with a letter or digit and contain only lowercase letters, digits, and hyphens.';
					setGuestpostPrefixError(invalidField, prefixErrMsg);
					window.location.hash = '#seopul-tab-auto-guestpost';
					activateTab('#seopul-tab-auto-guestpost');
					invalidField.trigger('focus');
					return false;
				}
			}

			var callbackFields = [
				{ inputId: 'seopul-webhook-gp-callback', errorId: 'seopul-webhook-gp-callback-error' },
				{ inputId: 'seopul-webhook-textlink-callback', errorId: 'seopul-webhook-textlink-callback-error' }
			];
			for (var ci = 0; ci < callbackFields.length; ci++) {
				var $cbField = $('#' + callbackFields[ci].inputId);
				if ($cbField.length) {
					var cbVal = ($cbField.val() || '').trim();
					if (!validateCallbackHook(cbVal)) {
						e.preventDefault();
						setFieldError(callbackFields[ci].inputId, callbackFields[ci].errorId, getCallbackErrMsg());
						window.location.hash = '#seopul-tab-webhook';
						activateTab('#seopul-tab-webhook');
						$cbField.trigger('focus');
						return false;
					}
				}
			}
			var tabHref = getSeopulActiveTabHref();
			try {
				window.sessionStorage.setItem(SEOPUL_NEXT_STEPS_SAVED_TAB_KEY, tabHref);
			} catch (e) {}
			try {
				window.localStorage.setItem(SEOPUL_NEXT_STEPS_SAVED_TAB_KEY, tabHref);
			} catch (e2) {}
			$('.seopul-next-steps-banner').removeData('seopulNextStepsDismissed');
		});

		var initial = window.location.hash;
		if (!initial) {
			try {
				initial = window.localStorage.getItem('seopulActiveTab') || '';
			} catch (e) {}
		}
		activateTab(initial);

		$('.seopul-placement-group').each(function () {
			updatePlacementGroup($(this));
		});

		function syncDisableCacheWarning(checkboxSelector, warningSelector) {
			var $cb = $(checkboxSelector);
			var $warn = $(warningSelector);
			if (!$cb.length || !$warn.length) {
				return;
			}
			function update() {
				$warn.prop('hidden', !$cb.is(':checked'));
			}
			update();
			$cb.on('change', update);
		}
		syncDisableCacheWarning('#seopul_disable_cache', '#seopul-plugin-disable-cache-warning');
		syncDisableCacheWarning('#seopul_guestpost_disable_cache', '#seopul-guestpost-disable-cache-warning');
	});

	$(document).on('click', '.seopul-next-steps-dismiss', function () {
		var $b = $(this).closest('.seopul-next-steps-banner');
		$b.data('seopulNextStepsDismissed', true);
		setBannerHidden($b, true);
	});

	$('.seopul-nav-tabs').on('click', '.nav-tab', function (e) {
		var hash = $(this).attr('href');
		if (hash && hash.charAt(0) === '#') {
			e.preventDefault();
			window.location.hash = hash;
			activateTab(hash);
		}
	});

	$(window).on('hashchange', function () {
		activateTab(window.location.hash);
	});

	$(document).on('click', 'a.seopul-next-step-tab', function (e) {
		var hash = $(this).attr('href');
		if (!hash || hash.charAt(0) !== '#') {
			return;
		}
		e.preventDefault();
		window.location.hash = hash;
		activateTab(hash);
		var $navTab = $('.seopul-nav-tabs .nav-tab[href="' + hash + '"]');
		if ($navTab.length) {
			$navTab.trigger('focus');
		}
		var $tabsBar = $('.seopul-nav-tabs');
		if ($tabsBar.length && $tabsBar[0].scrollIntoView) {
			$tabsBar[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
		}
	});

	function updatePlacementGroup($group) {
		var $toggle = $group.find('.seopul-placement-toggle-input').first();
		if (!$toggle.length) return;
		var enabled = $toggle.is(':checked');
		$group.toggleClass('is-disabled', !enabled);
		var $options = $group.find('.seopul-placement-options :input');
		if ($options.length) {
			$options.prop('disabled', !enabled);
		}
	}

	$(document).on('change', '.seopul-placement-toggle-input', function () {
		var $group = $(this).closest('.seopul-placement-group');
		updatePlacementGroup($group);
	});

	var $domainKeyList = $('#seopul-domain-key-list');
	if ($domainKeyList.length) {
		var requiredMsg = (seopulAdmin && seopulAdmin.i18n && seopulAdmin.i18n.keyRequired) ? seopulAdmin.i18n.keyRequired : 'Domain Key is required';

		var syncRemoveButtons = function () {
			var $rows = $domainKeyList.find('.seopul-domain-key-row');
			$rows.find('.seopul-domain-key-remove').prop('hidden', $rows.length < 2);
		};

		var isDuplicate = function ($input) {
			var v = ($input.val() || '').trim();
			var dup = false;
			$domainKeyList.find('.seopul-domain-key-input').not($input).each(function () {
				if (($(this).val() || '').trim() === v) dup = true;
			});
			return dup;
		};

		var checkRow = function ($input) {
			var $status = $input.siblings('.seopul-domain-key-status');
			var key = ($input.val() || '').trim();
			if (!key) {

				if ($domainKeyList.find('.seopul-domain-key-row').length < 2) {
					setDomainKeyStatus('invalid', requiredMsg, $status);
				} else {
					$status.removeClass('is-checking is-valid is-invalid').empty();
				}
				return;
			}
			if (isDuplicate($input)) {
				setDomainKeyStatus('invalid', (seopulAdmin.i18n && seopulAdmin.i18n.keyDuplicate) || 'Duplicate domain key', $status);
				return;
			}
			validateDomainKey(key, null, $status);
		};

		$domainKeyList.find('.seopul-domain-key-input').each(function () {
			if (($(this).val() || '').trim()) checkRow($(this));
		});

		$domainKeyList.on('input', '.seopul-domain-key-input', function () {
			$(this).siblings('.seopul-domain-key-status').removeClass('is-checking is-valid is-invalid').empty();
		});

		$domainKeyList.on('blur', '.seopul-domain-key-input', function () {
			checkRow($(this));
		});

		$domainKeyList.on('click', '.seopul-domain-key-remove', function () {
			if ($domainKeyList.find('.seopul-domain-key-row').length < 2) return;
			$(this).closest('.seopul-domain-key-row').remove();

			$domainKeyList.find('.seopul-domain-key-input').removeAttr('id').first().attr('id', 'seopul_domain_key');
			syncRemoveButtons();
		});

		$('#seopul-add-domain-key').on('click', function () {
			var $first = $domainKeyList.find('.seopul-domain-key-row').first();
			var $row = $first.clone();
			$row.find('.seopul-domain-key-input').val('').removeAttr('id');
			$row.find('.seopul-domain-key-status').removeClass('is-checking is-valid is-invalid').empty();
			$domainKeyList.append($row);
			syncRemoveButtons();
			$row.find('.seopul-domain-key-input').trigger('focus');
		});
	}

	function expandSeopulCollapsible($wrap) {
		if (!$wrap || !$wrap.length) {
			return;
		}
		var $body = $wrap.children('.seopul-settings-group-collapsible-body').first();
		var $toggle = $wrap.find('[data-seopul-collapsible-toggle]').first();
		$wrap.addClass('seopul-settings-group--expanded');
		if ($body.length) {
			$body.prop('hidden', false);
		}
		if ($toggle.length) {
			$toggle.attr('aria-expanded', 'true');
		}
	}

	$('#seopul-fetch-preview').on('click', function () {
		var $btn = $(this);
		var $box = $('#seopul-preview-box');
		var $content = $('#seopul-preview-content');

		$content.addClass('seopul-loading').html('<p>' + (seopulAdmin.i18n.fetching || 'Fetching…') + '</p>');
		$box.show();
		expandSeopulCollapsible($box.find('[data-seopul-collapsible]').first());
		$btn.prop('disabled', true);

		$.ajax({
			url: seopulAdmin.ajaxUrl,
			type: 'POST',
			data: {
				action: 'seopul_fetch_links',
				nonce: seopulAdmin.nonce,
				domain_key: getAllDomainKeys()
			},
			success: function (res) {
				if (res.success && res.data && res.data.placements) {
					$content.html(renderLinks(res.data.placements));
				} else {
					$content.html('<p class="notice notice-error">' + (res.data && res.data.message ? escapeHtml(res.data.message) : (seopulAdmin.i18n.fetchNoLinks || 'Error')) + '</p>');
				}
			},
			error: function (xhr, status, err) {
				$content.html('<p class="notice notice-error">' + (seopulAdmin.i18n.requestFailed || 'Error') + '</p>');
			},
			complete: function () {
				$content.removeClass('seopul-loading');
				$btn.prop('disabled', false);
			}
		});
	});

	function bindCacheClearButton(buttonSelector, ajaxAction, nonceKey, successMessage) {
		$(buttonSelector).on('click', function () {
			var $btn = $(this);
			if (!seopulAdmin || !seopulAdmin.ajaxUrl) {
				return;
			}
			var nonce = (nonceKey && seopulAdmin[nonceKey]) ? seopulAdmin[nonceKey] : '';
			var $slot = $btn.closest('td').find('.seopul-cache-clear-feedback').first();
			var $noticeTarget = $slot.length ? $slot : $btn.parent();

			$btn.prop('disabled', true);
			if ($slot.length) {
				$slot.empty().append(
					$('<p class="description seopul-cache-clear-status"></p>').text(
						(seopulAdmin.i18n && seopulAdmin.i18n.clearingCache) ? seopulAdmin.i18n.clearingCache : 'Clearing cache…'
					)
				);
			}

			var payload = { action: ajaxAction, nonce: nonce };

			$.ajax({
				url: seopulAdmin.ajaxUrl,
				type: 'POST',
				data: payload,
				success: function (res) {
					if (res && res.success) {
						showInlineNotice($noticeTarget, successMessage, 'success');
					} else {
						showInlineNotice(
							$noticeTarget,
							(res && res.data && res.data.message) ? res.data.message : (seopulAdmin.i18n.requestFailed || 'Error'),
							'error'
						);
					}
				},
				error: function () {
					showInlineNotice($noticeTarget, (seopulAdmin.i18n && seopulAdmin.i18n.requestFailed) ? seopulAdmin.i18n.requestFailed : 'Error', 'error');
				},
				complete: function () {
					$btn.prop('disabled', false);
				}
			});
		});
	}

	bindCacheClearButton(
		'#seopul-clear-cache',
		'seopul_clear_cache',
		'clearCacheNonce',
		(seopulAdmin.i18n && seopulAdmin.i18n.textlinkCacheCleared) ? seopulAdmin.i18n.textlinkCacheCleared : 'Textlink cache cleared.'
	);

	bindCacheClearButton(
		'#seopul-clear-guestpost-cache',
		'seopul_clear_guestpost_cache',
		'clearGuestpostCacheNonce',
		(seopulAdmin.i18n && seopulAdmin.i18n.guestPostCacheCleared) ? seopulAdmin.i18n.guestPostCacheCleared : 'Guest post cache cleared.'
	);

	$(document).on('click', '.seopul-copy-webhook-url', function () {
		var $btn = $(this);
		var targetId = $btn.data('target');
		var $el = $('#' + targetId);
		var text = $el.length ? $el.val() : '';
		if (!text) return;

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(function () {
				showCopyFeedback($btn);
			});
		} else {
			var $tmp = $('<textarea>').val(text).appendTo('body').select();
			document.execCommand('copy');
			$tmp.remove();
			showCopyFeedback($btn);
		}
	});

	$(document).on('click', '.seopul-copy-shortcode', function () {
		var $btn = $(this);
		var text = $btn.data('shortcode') || '';
		if (!text) return;

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(function () {
				showCopyFeedback($btn);
			});
		} else {
			var $tmp = $('<textarea>').val(text).appendTo('body').select();
			document.execCommand('copy');
			$tmp.remove();
			showCopyFeedback($btn);
		}
	});

	function showCopyFeedback($btn) {
		var original = $btn.text();
		$btn.text($btn.data('copied-label') || 'Copied!');
		setTimeout(function () {
			$btn.text(original);
		}, 1500);
	}

	function syncGuestPostNextStepFromListPage() {
		var $sel = $('#seopul-guestpost-list-page');
		var $edit = $('#seopul-gp-edit-page');
		var $view = $('#seopul-gp-view-page');
		if (!$sel.length || !$edit.length || !$view.length) {
			return;
		}
		var urls = seopulAdmin && seopulAdmin.guestPostUrls ? seopulAdmin.guestPostUrls : {};
		var ph = urls.pageIdPlaceholder || '___SEOPUL_PG___';
		var id = parseInt($sel.val(), 10) || 0;
		var i18n = seopulAdmin && seopulAdmin.i18n ? seopulAdmin.i18n : {};
		var srText = i18n.opensInNewTabSr || '(opens in a new tab)';

		if (id > 0 && urls.editTpl && urls.viewTpl) {
			var editU = urls.editTpl.split(ph).join(String(id));
			var viewU = urls.viewTpl.split(ph).join(String(id));
			$edit
				.attr('href', editU)
				.removeClass('disabled')
				.removeAttr('aria-disabled')
				.removeAttr('tabindex');
			$view
				.attr('href', viewU)
				.removeClass('disabled')
				.removeAttr('aria-disabled')
				.removeAttr('tabindex')
				.attr('target', '_blank')
				.attr('rel', 'noopener noreferrer');
			if (!$view.find('.screen-reader-text').length) {
				$view.append($('<span class="screen-reader-text"></span>').text(srText));
			}
		} else {
			$edit
				.attr('href', '#')
				.addClass('disabled')
				.attr('aria-disabled', 'true')
				.attr('tabindex', '-1');
			$view
				.attr('href', '#')
				.addClass('disabled')
				.attr('aria-disabled', 'true')
				.attr('tabindex', '-1')
				.removeAttr('target')
				.removeAttr('rel');
			$view.find('.screen-reader-text').remove();
		}
	}

	$(document).on('change', '#seopul-guestpost-list-page', syncGuestPostNextStepFromListPage);
	$(syncGuestPostNextStepFromListPage);

	$(document).on('click', '[data-seopul-collapsible-toggle]', function (e) {
		e.preventDefault();
		var $btn = $(this);
		var $wrap = $btn.closest('[data-seopul-collapsible]');
		var $body = $wrap.children('.seopul-settings-group-collapsible-body').first();
		if (!$wrap.length || !$body.length) {
			return;
		}
		var expanded = $wrap.hasClass('seopul-settings-group--expanded');
		if (expanded) {
			$wrap.removeClass('seopul-settings-group--expanded');
			$body.prop('hidden', true);
			$btn.attr('aria-expanded', 'false');
		} else {
			$wrap.addClass('seopul-settings-group--expanded');
			$body.prop('hidden', false);
			$btn.attr('aria-expanded', 'true');
		}
	});

	var GP_PREFIX_RE = /^[a-z0-9][a-z0-9\-]*$/;
	var CALLBACK_HOOK_RE = /^seopul_custom_[a-z0-9_]{1,80}$/i;

	function validateGuestpostPrefix(val) {
		if (val === '') {
			return true;
		}
		return GP_PREFIX_RE.test(val);
	}

	function validateCallbackHook(val) {
		if (val === '') {
			return true;
		}
		return CALLBACK_HOOK_RE.test(val);
	}

	function setFieldError(inputId, errorId, msg) {
		var $input = $('#' + inputId);
		var $error = $('#' + errorId);
		if (msg) {
			$input.addClass('seopul-input-error').attr('aria-invalid', 'true');
			$error.text(msg).prop('hidden', false);
		} else {
			$input.removeClass('seopul-input-error').removeAttr('aria-invalid');
			$error.text('').prop('hidden', true);
		}
	}

	function setGuestpostPrefixError($input, msg) {
		var $error = $input.siblings('.seopul-gp-prefix-error');
		if (msg) {
			$input.addClass('seopul-input-error').attr('aria-invalid', 'true');
			$error.text(msg).prop('hidden', false);
		} else {
			$input.removeClass('seopul-input-error').removeAttr('aria-invalid');
			$error.text('').prop('hidden', true);
		}
	}

	function syncGuestpostPrefixUrlPreview($input) {
		var $box = $input.siblings('.seopul-gp-url-preview');
		var $slug = $box.find('.seopul-gp-url-preview-slug');
		if (!$box.length || !$slug.length) {
			return;
		}
		var slug = ($input.val() || '').trim();
		var fallback = String($box.data('fallback-slug') || 'gposts');
		if (slug === '') {
			slug = fallback;
		}
		$slug.text(slug);
	}

	function onGuestpostPrefixFieldInput() {
		var $input = $(this);
		var val = ($input.val() || '').trim();
		var errMsg = (typeof seopulAdmin !== 'undefined' && seopulAdmin.i18n && seopulAdmin.i18n.invalidGpPrefix)
			? seopulAdmin.i18n.invalidGpPrefix
			: 'Guest post prefix must start with a letter or digit and contain only lowercase letters, digits, and hyphens.';
		setGuestpostPrefixError($input, validateGuestpostPrefix(val) ? '' : errMsg);
		syncGuestpostPrefixUrlPreview($input);
	}

	$(document).on('input change', '.seopul-guestpost-prefix-input', onGuestpostPrefixFieldInput);

	function updateGpPrefixRemoveButtons() {
		var $container = $('#seopul-gp-prefix-cards-container');
		var $cards = $container.find('.seopul-gp-prefix-card');
		if ($cards.length <= 1) {
			$cards.find('.seopul-gp-prefix-remove').prop('hidden', true);
		} else {
			$cards.find('.seopul-gp-prefix-remove').prop('hidden', false);
		}
	}

	$(document).on('click', '#seopul-add-gp-prefix-card', function (e) {
		e.preventDefault();
		var $container = $('#seopul-gp-prefix-cards-container');
		var $cards = $container.find('.seopul-gp-prefix-card');
		if (!$cards.length) {
			return;
		}
		var $clone = $cards.first().clone();

		$clone.find('select.seopul-gp-domain-key-select').val('');
		var $input = $clone.find('input.seopul-guestpost-prefix-input');
		$input.val('').removeClass('seopul-input-error').removeAttr('aria-invalid');
		$clone.find('.seopul-gp-prefix-error').text('').prop('hidden', true);

		var fallback = $clone.find('.seopul-gp-url-preview').data('fallback-slug') || 'gposts';
		$clone.find('.seopul-gp-url-preview-slug').text(fallback);

		$container.append($clone);
		updateGpPrefixRemoveButtons();

		$clone.find('input.seopul-guestpost-prefix-input').trigger('focus');
	});

	$(document).on('click', '.seopul-gp-prefix-remove', function (e) {
		e.preventDefault();
		var $card = $(this).closest('.seopul-gp-prefix-card');
		var $container = $('#seopul-gp-prefix-cards-container');
		if ($container.find('.seopul-gp-prefix-card').length > 1) {
			$card.remove();
		}
		updateGpPrefixRemoveButtons();
	});

	$(function() {
		$('.seopul-guestpost-prefix-input').each(onGuestpostPrefixFieldInput);
		updateGpPrefixRemoveButtons();
	});

	function getCallbackErrMsg() {
		return (typeof seopulAdmin !== 'undefined' && seopulAdmin.i18n && seopulAdmin.i18n.invalidCallbackHook)
			? seopulAdmin.i18n.invalidCallbackHook
			: 'Callback hook name must start with seopul_custom_ followed by lowercase letters, digits, or underscores.';
	}

	$(document).on('input change', '#seopul-webhook-gp-callback', function () {
		var val = ($(this).val() || '').trim();
		setFieldError('seopul-webhook-gp-callback', 'seopul-webhook-gp-callback-error', validateCallbackHook(val) ? '' : getCallbackErrMsg());
	});

	$(document).on('input change', '#seopul-webhook-textlink-callback', function () {
		var val = ($(this).val() || '').trim();
		setFieldError('seopul-webhook-textlink-callback', 'seopul-webhook-textlink-callback-error', validateCallbackHook(val) ? '' : getCallbackErrMsg());
	});

	$(document).on('click', '#seopul-gp-edit-page, #seopul-gp-view-page', function (e) {
		if ($(this).attr('href') === '#') {
			e.preventDefault();
		}
	});

	$('#seopul-clear-logs').on('click', function () {
		var $btn = $(this);
		if (!seopulAdmin || !seopulAdmin.ajaxUrl) {
			return;
		}
		$btn.prop('disabled', true);
		$.ajax({
			url: seopulAdmin.ajaxUrl,
			type: 'POST',
			data: {
				action: 'seopul_clear_logs',
				nonce: seopulAdmin.clearLogsNonce
			},
			success: function (res) {
				if (res && res.success) {
					showInlineNotice($btn.parent(), (seopulAdmin.i18n.logsCleared || 'Logs cleared.'), 'success');
				} else {
					showInlineNotice($btn.parent(), (res && res.data && res.data.message) ? res.data.message : (seopulAdmin.i18n.requestFailed || 'Error'), 'error');
				}
			},
			error: function () {
				showInlineNotice($btn.parent(), (seopulAdmin.i18n.requestFailed || 'Error'), 'error');
			},
			complete: function () {
				$btn.prop('disabled', false);
			}
		});
	});
})(jQuery);

		var dashboardStatsLoaded = true;
		function loadDashboardStats() {

			return;
		}

		function updateDashboardCards(stats) {

		}

		$('#seopul-dashboard-clear-cache').on('click', function () {
			var $btn = $(this);
			if (!seopulAdmin || !seopulAdmin.ajaxUrl) {
				return;
			}
			$btn.prop('disabled', true);
			var $feedback = $('#seopul-dashboard-feedback');

			$.when(
				$.ajax({
					url: seopulAdmin.ajaxUrl,
					type: 'POST',
					data: {
						action: 'seopul_clear_cache',
						nonce: seopulAdmin.clearCacheNonce
					}
				}),
				$.ajax({
					url: seopulAdmin.ajaxUrl,
					type: 'POST',
					data: {
						action: 'seopul_clear_guestpost_cache',
						nonce: seopulAdmin.clearGuestpostCacheNonce
					}
				})
			).done(function () {
				showInlineNotice($feedback, 'All cache cleared successfully.', 'success');

				dashboardStatsLoaded = false;
				setTimeout(loadDashboardStats, 500);
			}).fail(function () {
				showInlineNotice($feedback, 'Failed to clear cache.', 'error');
			}).always(function () {
				$btn.prop('disabled', false);
			});
		});

		$('#seopul-dashboard-fetch-links').on('click', function () {
			var $btn = $(this);
			if (!seopulAdmin || !seopulAdmin.ajaxUrl) {
				return;
			}
			$btn.prop('disabled', true);
			var $feedback = $('#seopul-dashboard-feedback');

			$.ajax({
				url: seopulAdmin.ajaxUrl,
				type: 'POST',
				data: {
					action: 'seopul_fetch_links',
					nonce: seopulAdmin.nonce,
					domain_key: getAllDomainKeys()
				},
				success: function (res) {
					if (res.success && res.data && res.data.placements) {
						var count = 0;
						$.each(res.data.placements, function (key, content) {
							if (content) {
								count++;
							}
						});
						showInlineNotice($feedback, count + ' placement(s) refreshed.', 'success');

						dashboardStatsLoaded = false;
						setTimeout(loadDashboardStats, 500);
					} else {
						showInlineNotice($feedback, (res.data && res.data.message) ? res.data.message : 'No links found.', 'error');
					}
				},
				error: function () {
					showInlineNotice($feedback, 'Failed to fetch links.', 'error');
				},
				complete: function () {
					$btn.prop('disabled', false);
				}
			});
		});

		$(function () {
			if (window.location.hash === '#seopul-tab-dashboard' || !window.location.hash) {
				loadDashboardStats();
			}
		});
