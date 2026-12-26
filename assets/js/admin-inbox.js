/**
 * SurMag Admin Email Inbox & Direct Reply Interactivity
 */
(function () {
	"use strict";

	var persianDigits = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];

	function toPersianDigits(value) {
		return String(value).replace(/\d/g, function (d) {
			return persianDigits[parseInt(d, 10)] || d;
		});
	}

	function showFeedback(el, type, message) {
		if (!el) return;
		el.textContent = message;
		el.className = "surmag-admin-feedback " + (type === "success" ? "is-success" : "is-error");
	}

	function updateTabCounts(counts) {
		if (!counts) return;
		Object.keys(counts).forEach(function (key) {
			var badge = document.querySelector('.surmag-tab-count[data-count-key="' + key + '"]');
			if (badge) {
				badge.textContent = toPersianDigits(counts[key]);
				if (key === "new") {
					badge.classList.toggle("has-unread", counts[key] > 0);
				}
			}
		});
	}

	function copyText(text, btn) {
		function done() {
			var original = btn.textContent;
			btn.textContent = "کپی شد ✓";
			setTimeout(function () {
				btn.textContent = original;
			}, 1400);
		}

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(done, function () {
				fallbackCopy(text, done);
			});
			return;
		}
		fallbackCopy(text, done);
	}

	function fallbackCopy(text, done) {
		var ta = document.createElement("textarea");
		ta.value = text;
		ta.setAttribute("readonly", "");
		ta.style.position = "fixed";
		ta.style.top = "-9999px";
		document.body.appendChild(ta);
		ta.select();
		try {
			document.execCommand("copy");
			done();
		} catch (err) {
			// Ignore clipboard failure
		}
		document.body.removeChild(ta);
	}

	function initInbox() {
		if (typeof window.surmagInboxData === "undefined") {
			return;
		}

		// 1. Copy email button
		document.querySelectorAll(".surmag-copy-email-btn").forEach(function (btn) {
			btn.addEventListener("click", function () {
				var email = btn.getAttribute("data-copy-email") || "";
				if (email) {
					copyText(email, btn);
				}
			});
		});

		// 2. Quick reply templates
		var replyBody = document.getElementById("surmag-reply-body");
		document.querySelectorAll(".surmag-quick-tpl-btn").forEach(function (btn) {
			btn.addEventListener("click", function () {
				if (!replyBody) return;
				var tpl = btn.getAttribute("data-tpl-text") || "";
				if (replyBody.value.trim() !== "" && !window.confirm("متن فعلی کادر پاسخ با قالب آماده جایگزین شود؟")) {
					return;
				}
				replyBody.value = tpl;
				replyBody.focus();
			});
		});

		// 3. Direct Reply AJAX Form
		var replyForm = document.getElementById("surmag-reply-form");
		if (replyForm) {
			var replyBtn = document.getElementById("surmag-reply-submit-btn");
			var replySpinner = document.getElementById("surmag-reply-spinner");
			var replyFeedback = document.getElementById("surmag-reply-feedback");
			var repliesThread = document.getElementById("surmag-replies-thread");
			var repliesList = document.getElementById("surmag-replies-list");
			var threadCount = document.getElementById("surmag-thread-count");
			var detailStatusPill = document.getElementById("surmag-detail-status-pill");

			replyForm.addEventListener("submit", function (event) {
				event.preventDefault();

				var formData = new FormData(replyForm);
				formData.append("action", "surmag_inbox_send_reply");
				formData.append("nonce", window.surmagInboxData.nonce);

				if (replyBtn) replyBtn.disabled = true;
				if (replySpinner) replySpinner.classList.add("is-active");
				if (replyFeedback) replyFeedback.className = "surmag-admin-feedback";

				fetch(window.surmagInboxData.ajaxUrl, {
					method: "POST",
					body: formData,
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (json) {
						if (json && json.success && json.data) {
							if (repliesList && json.data.replyHtml) {
								repliesList.insertAdjacentHTML("beforeend", json.data.replyHtml);
							}
							if (repliesThread) {
								repliesThread.style.display = "";
							}
							if (threadCount && typeof json.data.replyCount !== "undefined") {
								threadCount.textContent = toPersianDigits(json.data.replyCount);
							}
							if (detailStatusPill && json.data.statusLabel) {
								detailStatusPill.className = "surmag-status-pill is-replied";
								detailStatusPill.textContent = json.data.statusLabel;
							}

							var msgIdInput = replyForm.querySelector('input[name="message_id"]');
							var msgId = msgIdInput ? msgIdInput.value : "";
							var activeRow = msgId ? document.querySelector('.surmag-message-row[data-message-id="' + msgId + '"]') : null;
							if (activeRow) {
								activeRow.classList.remove("is-unread");
								var rowDot = activeRow.querySelector(".surmag-unread-dot");
								if (rowDot) rowDot.parentNode.removeChild(rowDot);
								var rowPill = activeRow.querySelector(".surmag-status-pill");
								if (rowPill && json.data.statusLabel) {
									rowPill.className = "surmag-status-pill is-replied";
									rowPill.textContent = json.data.statusLabel;
								}
								var rowBottom = activeRow.querySelector(".surmag-row-bottom");
								if (rowBottom && typeof json.data.replyCount !== "undefined") {
									var countChip = rowBottom.querySelector(".surmag-reply-count-chip");
									if (!countChip) {
										countChip = document.createElement("span");
										countChip.className = "surmag-reply-count-chip";
										rowBottom.appendChild(countChip);
									}
									countChip.textContent = toPersianDigits(json.data.replyCount) + " پاسخ";
								}
							}

							updateTabCounts(json.data.counts);
							if (replyBody) replyBody.value = "";
							showFeedback(replyFeedback, "success", json.data.message);
						} else {
							var errMsg = json && json.data && json.data.message ? json.data.message : "خطا در ارسال ایمیل.";
							showFeedback(replyFeedback, "error", errMsg);
						}
					})
					.catch(function () {
						showFeedback(replyFeedback, "error", "خطا در برقراری ارتباط با سرور وردپرس.");
					})
					.finally(function () {
						if (replyBtn) replyBtn.disabled = false;
						if (replySpinner) replySpinner.classList.remove("is-active");
					});
			});
		}

		// 4. Status Action Buttons (Unread / Archive / Unarchive / Delete)
		document.querySelectorAll(".surmag-status-action-btn").forEach(function (btn) {
			btn.addEventListener("click", function () {
				var actionType = btn.getAttribute("data-action-type") || "";
				var messageId = btn.getAttribute("data-message-id") || "";
				if (!actionType || !messageId) return;

				if (actionType === "delete" && !window.confirm("آیا از انتقال این پیام به زباله‌دان مطمئن هستید؟")) {
					return;
				}

				btn.disabled = true;

				var body = new URLSearchParams({
					action: "surmag_inbox_update_status",
					nonce: window.surmagInboxData.nonce,
					message_id: messageId,
					action_type: actionType,
				});

				fetch(window.surmagInboxData.ajaxUrl, {
					method: "POST",
					headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
					body: body.toString(),
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (json) {
						if (!json || !json.success) {
							btn.disabled = false;
							return;
						}

						if (actionType === "mark_unread") {
							btn.disabled = false;
							var detailPill = document.getElementById("surmag-detail-status-pill");
							if (detailPill && json.data && json.data.statusLabel) {
								detailPill.className = "surmag-status-pill is-new";
								detailPill.textContent = json.data.statusLabel;
							}
							var row = document.querySelector('.surmag-message-row[data-message-id="' + messageId + '"]');
							if (row) {
								row.classList.add("is-unread");
								var senderEl = row.querySelector(".surmag-row-sender");
								if (senderEl && !senderEl.querySelector(".surmag-unread-dot")) {
									var dot = document.createElement("span");
									dot.className = "surmag-unread-dot";
									dot.setAttribute("aria-label", "خوانده‌نشده");
									senderEl.insertBefore(dot, senderEl.firstChild);
								}
								var rowPill = row.querySelector(".surmag-status-pill");
								if (rowPill && json.data && json.data.statusLabel) {
									rowPill.className = "surmag-status-pill is-new";
									rowPill.textContent = json.data.statusLabel;
								}
							}
							if (json.data) {
								updateTabCounts(json.data.counts);
							}
							return;
						}

						var url = new URL(window.location.href);
						if (actionType === "delete" || actionType === "archive" || actionType === "unarchive") {
							url.searchParams.delete("message_id");
						}
						window.location.href = url.toString();
					})
					.catch(function () {
						btn.disabled = false;
					});
			});
		});

		// 5. Compose New Standalone Email Modal
		var composeModal = document.getElementById("surmag-compose-modal");
		var openComposeBtn = document.getElementById("surmag-open-compose");
		var composeForm = document.getElementById("surmag-compose-form");
		var composeBtn = document.getElementById("surmag-compose-submit-btn");
		var composeSpinner = document.getElementById("surmag-compose-spinner");
		var composeFeedback = document.getElementById("surmag-compose-feedback");

		function openCompose() {
			if (!composeModal) return;
			composeModal.hidden = false;
			composeModal.setAttribute("aria-hidden", "false");
			var toInput = document.getElementById("surmag-compose-to-email");
			if (toInput) toInput.focus();
		}

		function closeCompose() {
			if (!composeModal) return;
			composeModal.hidden = true;
			composeModal.setAttribute("aria-hidden", "true");
		}

		if (openComposeBtn) {
			openComposeBtn.addEventListener("click", openCompose);
		}

		document.querySelectorAll("[data-close-compose]").forEach(function (el) {
			el.addEventListener("click", closeCompose);
		});

		document.addEventListener("keydown", function (event) {
			if (event.key === "Escape" && composeModal && !composeModal.hidden) {
				closeCompose();
			}
		});

		if (composeForm) {
			composeForm.addEventListener("submit", function (event) {
				event.preventDefault();

				var formData = new FormData(composeForm);
				formData.append("action", "surmag_inbox_compose_email");
				formData.append("nonce", window.surmagInboxData.nonce);

				if (composeBtn) composeBtn.disabled = true;
				if (composeSpinner) composeSpinner.classList.add("is-active");
				if (composeFeedback) composeFeedback.className = "surmag-admin-feedback";

				fetch(window.surmagInboxData.ajaxUrl, {
					method: "POST",
					body: formData,
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (json) {
						if (json && json.success && json.data) {
							showFeedback(composeFeedback, "success", json.data.message);
							setTimeout(function () {
								window.location.href = json.data.redirectUrl || window.surmagInboxData.inboxUrl;
							}, 700);
						} else {
							var errMsg = json && json.data && json.data.message ? json.data.message : "خطا در ارسال ایمیل.";
							showFeedback(composeFeedback, "error", errMsg);
							if (composeBtn) composeBtn.disabled = false;
						}
					})
					.catch(function () {
						showFeedback(composeFeedback, "error", "خطا در برقراری ارتباط با سرور.");
						if (composeBtn) composeBtn.disabled = false;
					})
					.finally(function () {
						if (composeSpinner) composeSpinner.classList.remove("is-active");
					});
			});
		}
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initInbox);
	} else {
		initInbox();
	}
})();
