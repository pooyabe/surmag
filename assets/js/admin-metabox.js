/**
 * SurMag Editorial References Repeater (Post Edit Metabox)
 */
(function () {
	"use strict";

	var persianDigits = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];

	function toPersianDigits(value) {
		return String(value).replace(/\d/g, function (d) {
			return persianDigits[parseInt(d, 10)] || d;
		});
	}

	function copyToClipboard(text, onSuccess) {
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text).then(onSuccess, function () {
				fallbackCopy(text, onSuccess);
			});
			return;
		}
		fallbackCopy(text, onSuccess);
	}

	function fallbackCopy(text, onSuccess) {
		var ta = document.createElement("textarea");
		ta.value = text;
		ta.setAttribute("readonly", "");
		ta.style.position = "fixed";
		ta.style.top = "-9999px";
		document.body.appendChild(ta);
		ta.select();
		try {
			document.execCommand("copy");
			onSuccess();
		} catch (err) {
			// Ignore clipboard failure in restricted contexts
		}
		document.body.removeChild(ta);
	}

	function initReferencesMetabox() {
		var section = document.getElementById("surmag-references-section");
		var list = document.getElementById("surmag-references-list");
		var addBtn = document.getElementById("surmag-add-reference");
		var template = document.getElementById("surmag-reference-template");
		var countBadge = document.getElementById("surmag-references-count");

		if (!section || !list || !addBtn || !template) {
			return;
		}

		function notifyMetaboxChanged() {
			var evt;
			if (typeof Event === "function") {
				evt = new Event("change", { bubbles: true });
			} else {
				evt = document.createEvent("Event");
				evt.initEvent("change", true, true);
			}
			list.dispatchEvent(evt);

			if (window.wp && window.wp.data && window.wp.data.dispatch) {
				try {
					var editorDispatch = window.wp.data.dispatch("core/editor");
					if (editorDispatch && editorDispatch.editPost) {
						editorDispatch.editPost({});
					}
				} catch (err) {
					// Not in block editor context
				}
			}
		}

		function renumberCards() {
			var cards = list.querySelectorAll(".surmag-ref-card");
			var total = cards.length;

			if (countBadge) {
				countBadge.textContent = toPersianDigits(total) + " مورد";
			}

			for (var i = 0; i < total; i++) {
				var card = cards[i];
				var num = i + 1;
				var code = "[ref " + num + "]";

				card.setAttribute("data-ref-index", String(num));

				var badge = card.querySelector(".surmag-ref-number-badge");
				if (badge) {
					badge.textContent = "منبع [" + toPersianDigits(num) + "]";
				}

				var copyBtn = card.querySelector(".surmag-copy-ref-btn");
				if (copyBtn) {
					copyBtn.setAttribute("data-ref-code", code);
					if (!copyBtn.classList.contains("is-copied")) {
						copyBtn.innerHTML = 'کپی <code dir="ltr">' + code + "</code>";
					}
				}

				var titleEl = card.querySelector(".surmag-ref-title-input");
				var urlEl = card.querySelector(".surmag-ref-url-input");
				var noteEl = card.querySelector(".surmag-ref-note-input");
				if (titleEl) titleEl.name = "surmag_references[" + i + "][title]";
				if (urlEl) urlEl.name = "surmag_references[" + i + "][url]";
				if (noteEl) noteEl.name = "surmag_references[" + i + "][note]";

				var upBtn = card.querySelector(".surmag-ref-move-up");
				var downBtn = card.querySelector(".surmag-ref-move-down");
				if (upBtn) upBtn.disabled = i === 0;
				if (downBtn) downBtn.disabled = i === total - 1;
			}
		}

		addBtn.addEventListener("click", function () {
			var clone = document.importNode(template.content, true);
			list.appendChild(clone);
			renumberCards();
			notifyMetaboxChanged();

			var cards = list.querySelectorAll(".surmag-ref-card");
			var lastCard = cards[cards.length - 1];
			var titleInput = lastCard ? lastCard.querySelector(".surmag-ref-title-input") : null;
			if (titleInput) {
				titleInput.focus();
			}
		});

		list.addEventListener("click", function (event) {
			var target = event.target;
			var copyBtn = target.closest(".surmag-copy-ref-btn");
			if (copyBtn) {
				var code = copyBtn.getAttribute("data-ref-code") || "";
				if (!code) return;
				copyToClipboard(code, function () {
					copyBtn.classList.add("is-copied");
					copyBtn.textContent = "کپی شد ✓";
					setTimeout(function () {
						copyBtn.classList.remove("is-copied");
						var currentCode = copyBtn.getAttribute("data-ref-code") || code;
						copyBtn.innerHTML = 'کپی <code dir="ltr">' + currentCode + "</code>";
					}, 1400);
				});
				return;
			}

			var card = target.closest(".surmag-ref-card");
			if (!card) return;

			if (target.closest(".surmag-ref-remove")) {
				card.parentNode.removeChild(card);
				renumberCards();
				notifyMetaboxChanged();
				return;
			}

			if (target.closest(".surmag-ref-move-up")) {
				var prev = card.previousElementSibling;
				if (prev) {
					list.insertBefore(card, prev);
					renumberCards();
					notifyMetaboxChanged();
				}
				return;
			}

			if (target.closest(".surmag-ref-move-down")) {
				var next = card.nextElementSibling;
				if (next) {
					list.insertBefore(next, card);
					renumberCards();
					notifyMetaboxChanged();
				}
			}
		});

		renumberCards();
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initReferencesMetabox);
	} else {
		initReferencesMetabox();
	}
})();
