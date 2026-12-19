/* ========================================
   MAIN JAVASCRIPT
======================================== */

document.addEventListener("DOMContentLoaded", () => {

    // Current year in footer
    const yearElements = document.querySelectorAll("[data-year]");

    yearElements.forEach(element => {
        element.textContent = new Date().toLocaleDateString(
            "fa-IR",
            { year: "numeric" }
        );
    });

    // Highlight current page in navigation
    const fieldSubpages = [
        "hydrography.html",
        "geodesy.html",
        "photogrammetry.html",
        "remote-sensing.html",
        "gis.html"
    ];

    const currentFile = window.location.pathname.split("/").pop() || "index.html";

    document.querySelectorAll(".nav-link").forEach(link => {
        const linkFile = new URL(link.href, window.location.href).pathname.split("/").pop() || "index.html";

        const isDirectMatch = linkFile === currentFile;
        const isFieldSubpage = linkFile === "fields.html" && fieldSubpages.includes(currentFile);

        if (isDirectMatch || isFieldSubpage) {
            link.classList.add("active");
        }
    });

    // Front-end contact form handling
    const contactForm = document.querySelector("#contact-form");
    const formFeedback = document.querySelector("#form-feedback");

    if (contactForm && formFeedback) {
        contactForm.addEventListener("submit", event => {
            event.preventDefault();

            const name = contactForm.querySelector("[name='fullname']")?.value.trim() || "";
            const email = contactForm.querySelector("[name='email']")?.value.trim() || "";
            const subject = contactForm.querySelector("[name='subject']")?.value.trim() || "";
            const message = contactForm.querySelector("[name='message']")?.value.trim() || "";

            if (!name || !email || !subject || !message) {
                formFeedback.textContent = "لطفاً تمامی فیلدهای ضروری فرم را تکمیل کنید.";
                formFeedback.className = "form-feedback is-error";
                return;
            }

            formFeedback.textContent = `سپاسگزاریم ${name} عزیز؛ پیام شما با موضوع «${subject}» با موفقیت ثبت شد و توسط تحریریه نقشه‌نگار بررسی می‌شود.`;
            formFeedback.className = "form-feedback is-success";
            contactForm.reset();
        });
    }

});
