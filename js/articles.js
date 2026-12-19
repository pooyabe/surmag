/* ========================================
   ARTICLES DATA
======================================== */

const articles = [
    {
        id: 1,
        title: "آشنایی با علم ژئودزی و کاربردهای آن",
        category: "ژئودزی",
        date: "۱۴۰۵/۰۹/۱۰",
        image: "assets/images/articles/geodesy.jpg",
        excerpt: "نگاهی به مبانی ژئودزی، شبکه‌های GNSS و نقش آن در تعیین موقعیت دقیق روی زمین.",
        link: "geodesy.html"
    },
    {
        id: 2,
        title: "هیدروگرافی و نقش آن در ایمنی دریانوردی",
        category: "هیدروگرافی",
        date: "۱۴۰۵/۰۹/۰۵",
        image: "assets/images/articles/hydrography.jpg",
        excerpt: "بررسی اهمیت نقشه‌برداری دریایی، عمق‌سنجی صوتی و شناخت عوارض بستر آب‌ها.",
        link: "hydrography.html"
    },
    {
        id: 3,
        title: "فتوگرامتری؛ استخراج اطلاعات سه‌بعدی از تصاویر",
        category: "فتوگرامتری",
        date: "۱۴۰۵/۰۸/۲۸",
        image: "assets/images/articles/photogrammetry.jpg",
        excerpt: "چگونه تصاویر هوایی و پهپادی به مدل‌های ارتفاعی و نقشه‌های دقیق تبدیل می‌شوند؟",
        link: "photogrammetry.html"
    },
    {
        id: 4,
        title: "سنجش از دور و تحلیل تغییرات زمین",
        category: "سنجش از دور",
        date: "۱۴۰۵/۰۸/۲۰",
        image: "assets/images/articles/remote-sensing.jpg",
        excerpt: "کاربرد تصاویر ماهواره‌ای چندطیفی و راداری در پایش منابع طبیعی و محیط زیست.",
        link: "remote-sensing.html"
    },
    {
        id: 5,
        title: "سیستم اطلاعات مکانی (GIS) و تصمیم‌گیری هوشمند",
        category: "GIS",
        date: "۱۴۰۵/۰۸/۱۲",
        image: "assets/images/articles/gis.jpg",
        excerpt: "چگونه لایه‌های اطلاعات مکانی به مدیریت شهری، بحران و برنامه‌ریزی زیرساخت کمک می‌کنند؟",
        link: "gis.html"
    },
    {
        id: 6,
        title: "نقش مرجع ملی اطلاعات مکانی در توسعه کشور",
        category: "سازمان نقشه‌برداری",
        date: "۱۴۰۵/۰۸/۰۴",
        image: "assets/images/articles/organization.jpg",
        excerpt: "آشنایی با استانداردسازی داده‌های مکانی، زیرساخت داده مکانی (SDI) و نقشه‌های پایه ملی.",
        link: "organization.html"
    }
];

/* Resolve relative paths for both root index.html and pages/*.html */

function resolveSitePath(relativePath, isPageLink = false) {
    const inPagesDir = /\/pages\//i.test(window.location.pathname);

    if (isPageLink) {
        return inPagesDir ? relativePath : `pages/${relativePath}`;
    }

    return inPagesDir ? `../${relativePath}` : relativePath;
}

/* Render articles */

function renderArticles(containerSelector, items = articles) {
    const container = document.querySelector(containerSelector);

    if (!container) return;

    container.innerHTML = items.map(article => `
        <article class="article-card reveal">
            <a href="${resolveSitePath(article.link, true)}">
                <img
                    src="${resolveSitePath(article.image, false)}"
                    alt="${article.title}"
                    class="article-image"
                    loading="lazy"
                >
                <div class="article-content">
                    <span class="article-category">
                        ${article.category}
                    </span>
                    <h3 class="article-title">
                        ${article.title}
                    </h3>
                    <p class="article-excerpt">
                        ${article.excerpt}
                    </p>
                    <div class="article-meta">
                        <span>${article.date}</span>
                        <span>مطالعه مطلب ←</span>
                    </div>
                </div>
            </a>
        </article>
    `).join("");

    if (typeof window.observeReveals === "function") {
        window.observeReveals(container);
    } else {
        container.querySelectorAll(".reveal").forEach(el => {
            el.classList.add("is-visible");
        });
    }
}

/* Initialize */

document.addEventListener("DOMContentLoaded", () => {
    renderArticles("#articles-container");
});
