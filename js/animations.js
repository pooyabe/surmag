/* ========================================
   SCROLL ANIMATIONS
======================================== */

(function () {
    let revealObserver = null;

    function getObserver() {
        if (revealObserver || !("IntersectionObserver" in window)) {
            return revealObserver;
        }

        revealObserver = new IntersectionObserver(
            (entries, observerInstance) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observerInstance.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: "0px 0px -40px 0px"
            }
        );

        return revealObserver;
    }

    function observeReveals(root = document) {
        const revealElements = root.querySelectorAll(".reveal:not(.is-visible)");
        const observer = getObserver();

        if (!observer) {
            revealElements.forEach(element => {
                element.classList.add("is-visible");
            });
            return;
        }

        revealElements.forEach(element => {
            observer.observe(element);
        });
    }

    window.observeReveals = observeReveals;

    document.addEventListener("DOMContentLoaded", () => {
        observeReveals(document);
    });
})();
