/* ========================================
   SURMAG FRONT-END INTERACTIVITY
   ======================================== */

document.documentElement.classList.add("js-enabled");

document.addEventListener("DOMContentLoaded", () => {
	// 1. Scroll Reveal Observer
	const revealEls = document.querySelectorAll(".reveal");
	if ("IntersectionObserver" in window && revealEls.length) {
		const observer = new IntersectionObserver(
			(entries, obs) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add("is-visible");
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08, rootMargin: "0px 0px -30px 0px" }
		);
		revealEls.forEach((el) => observer.observe(el));
	} else {
		revealEls.forEach((el) => el.classList.add("is-visible"));
	}

	// 2. Magazine Feed AJAX Category Filter Tabs
	document.querySelectorAll(".surmag-feed-block").forEach((feedBlock) => {
		const tabs = feedBlock.querySelectorAll(".surmag-filter-tab");
		const listEl = feedBlock.querySelector(".surmag-feed-list");
		if (!tabs.length || !listEl || typeof window.surmagData === "undefined") {
			return;
		}

		tabs.forEach((tab) => {
			tab.addEventListener("click", async () => {
				if (tab.classList.contains("is-active")) return;

				tabs.forEach((t) => {
					t.classList.remove("is-active");
					t.setAttribute("aria-selected", "false");
				});
				tab.classList.add("is-active");
				tab.setAttribute("aria-selected", "true");

				const category = tab.dataset.category || "all";
				const perPage = feedBlock.dataset.perPage || "6";
				const layout = feedBlock.dataset.layout || "list";

				listEl.classList.add("is-loading");

				try {
					const body = new URLSearchParams({
						action: "surmag_filter_posts",
						nonce: window.surmagData.nonce,
						category,
						perPage,
						layout,
					});

					const res = await fetch(window.surmagData.ajaxUrl, {
						method: "POST",
						headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
						body: body.toString(),
					});

					const json = await res.json();
					if (json && json.success && json.data && typeof json.data.html === "string") {
						listEl.innerHTML = json.data.html;
					}
				} catch (err) {
					// Graceful no-op; category archive links remain accessible
				} finally {
					listEl.classList.remove("is-loading");
				}
			});
		});
	});

	// 3. AJAX Contact Form Handler
	document.querySelectorAll(".surmag-contact-form").forEach((form) => {
		const feedback = form.querySelector(".form-feedback");
		if (!feedback || typeof window.surmagData === "undefined") return;

		form.addEventListener("submit", async (event) => {
			event.preventDefault();

			const submitBtn = form.querySelector("button[type='submit']");
			const formData = new FormData(form);
			formData.append("action", "surmag_submit_contact");
			formData.append("nonce", window.surmagData.nonce);

			if (submitBtn) {
				submitBtn.disabled = true;
			}

			try {
				const res = await fetch(window.surmagData.ajaxUrl, {
					method: "POST",
					body: formData,
				});
				const json = await res.json();

				if (json && json.success) {
					feedback.textContent = json.data.message;
					feedback.className = "form-feedback is-success";
					form.reset();
				} else {
					const msg = (json && json.data && json.data.message) ? json.data.message : "خطا در ارسال پیام. لطفاً مجدداً تلاش کنید.";
					feedback.textContent = msg;
					feedback.className = "form-feedback is-error";
				}
			} catch (err) {
				feedback.textContent = "خطا در برقراری ارتباط با سرور. لطفاً دوباره امتحان کنید.";
				feedback.className = "form-feedback is-error";
			} finally {
				if (submitBtn) {
					submitBtn.disabled = false;
				}
			}
		});
	});

	// 4. AJAX Newsletter Subscription Handler
	document.querySelectorAll(".surmag-newsletter-form").forEach((form) => {
		const feedback = form.parentElement?.querySelector(".form-feedback");
		if (!feedback || typeof window.surmagData === "undefined") return;

		form.addEventListener("submit", async (event) => {
			event.preventDefault();

			const formData = new FormData(form);
			formData.append("action", "surmag_subscribe_newsletter");
			formData.append("nonce", window.surmagData.nonce);

			try {
				const res = await fetch(window.surmagData.ajaxUrl, {
					method: "POST",
					body: formData,
				});
				const json = await res.json();

				if (json && json.success) {
					feedback.textContent = json.data.message;
					feedback.className = "form-feedback is-success";
					form.reset();
				} else {
					const msg = (json && json.data && json.data.message) ? json.data.message : "نشانی ایمیل معتبر نیست.";
					feedback.textContent = msg;
					feedback.className = "form-feedback is-error";
				}
			} catch (err) {
				feedback.textContent = "خطا در ثبت عضویت. لطفاً دوباره تلاش کنید.";
				feedback.className = "form-feedback is-error";
			}
		});
	});

	// 5. Back to Top Smooth Scroll
	document.querySelectorAll(".surmag-back-to-top").forEach((btn) => {
		btn.addEventListener("click", (e) => {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: "smooth" });
		});
	});

	// 6. Classic WordPress Header Menu & Search Mobile Toggles
	document.querySelectorAll(".surmag-classic-nav").forEach((nav) => {
		const toggle = nav.querySelector(".menu-toggle");
		const drawer = nav.querySelector(".surmag-nav-drawer");
		const searchToggle = nav.querySelector(".surmag-mobile-search-toggle");
		const searchBar = nav.querySelector(".surmag-mobile-search-bar");
		const searchInput = searchBar ? searchBar.querySelector(".surmag-mobile-search-input") : null;

		function closeDrawer() {
			if (!toggle || !drawer) return;
			drawer.classList.remove("is-open");
			toggle.setAttribute("aria-expanded", "false");
		}

		function closeSearchBar() {
			if (!searchToggle || !searchBar) return;
			searchBar.classList.remove("is-open");
			searchToggle.setAttribute("aria-expanded", "false");
		}

		if (toggle && drawer) {
			toggle.addEventListener("click", () => {
				const isOpen = toggle.getAttribute("aria-expanded") === "true";
				if (!isOpen) {
					closeSearchBar();
				}
				toggle.setAttribute("aria-expanded", String(!isOpen));
				drawer.classList.toggle("is-open", !isOpen);
			});
		}

		if (searchToggle && searchBar) {
			searchToggle.addEventListener("click", () => {
				const isOpen = searchToggle.getAttribute("aria-expanded") === "true";
				if (!isOpen) {
					closeDrawer();
				}
				searchToggle.setAttribute("aria-expanded", String(!isOpen));
				searchBar.classList.toggle("is-open", !isOpen);
				if (!isOpen && searchInput) {
					setTimeout(() => searchInput.focus(), 50);
				}
			});
		}

		document.addEventListener("click", (event) => {
			if (!nav.contains(event.target)) {
				closeSearchBar();
			}
		});

		document.addEventListener("keydown", (event) => {
			if (event.key === "Escape") {
				closeDrawer();
				closeSearchBar();
			}
		});

		window.addEventListener("resize", () => {
			if (window.innerWidth > 900) {
				closeDrawer();
			}
			if (window.innerWidth > 1080) {
				closeSearchBar();
			}
		});
	});
});
