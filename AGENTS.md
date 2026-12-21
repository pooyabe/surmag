# AGENTS.md — SurMag (سورمگ) WordPress Block Theme

این سند مرجع فنی و معماری پروژه **پوسته وردپرسی سورمگ (`surmag`)** است و برای توسعه، نگهداری و افزودن قابلیت‌های آینده توسط توسعه‌دهندگان و ایجنت‌های هوش مصنوعی تهیه شده است.

---

## ۱. معرفی و هدف پروژه

**سورمگ (SurMag)** یک پوسته تمام‌ویرایش (Full Site Editing / Block Theme) برای وردپرس ۶.۴+ است که بر پایه هویت بصری و دارایی‌های وب‌سایت تخصصی نقشه‌برداری و علوم مکانی (ژئوماتیک) طراحی شده است.

- **دامنه کاربرد:** مجله خبری، آموزشی و معرفی تخصصی مهندسی نقشه‌برداری (ژئودزی، هیدروگرافی، فتوگرامتری، سنجش از دور، GIS و سازمان نقشه‌برداری کشور).
- **چیدمان اصلی:** فوکوس بالا روی مطالب منتشرشده، نوار سرخط خبرها، ویترین سردبیری بنتو (Bento) و جریان دوستونه مطالب + سایدبار چسبنده با الهام از ساختار مجلات فناوری (مانند `zoomit.ir`).
- **زبان و تایپوگرافی:** تماماً راست‌به‌چپ (`RTL`) با فونت محلی `Vazir` (`400`, `500`, `700`, `800`) بدون وابستگی به CDN خارجی.
- **قابلیت ویرایش کامل:** تمامی بخش‌های صفحه اصلی، هدر، فوتر مجله‌ای ۴ ستونه، برگه‌ها (سازمان، گرایش‌ها، درباره ما، تماس با ما) و سایدبار از طریق **ویرایشگر سایت (Site Editor)** و **بلوک‌های گوتنبرگ** قابل ویرایش و جابه‌جایی دستی هستند.

---

## ۲. ساختار پوشه‌ها و فایل‌های پروژه

```text
surmag/
├── style.css                       # هدر رسمی پوسته وردپرس (Theme Name: SurMag (سورمگ), Text Domain: surmag)
├── rtl.css                         # اصلاحات تکمیلی RTL برای بلوک‌های هسته وردپرس
├── theme.json                      # تنظیمات طراحی FSE: پالت رنگ، فونت محلی وزیر، سایزها،Template Parts و Custom Templates
├── functions.php                   # نقطه‌ورود PHP؛ بارگذاری ماژول‌های پوشه inc/ و تعریف ثابت‌های SURMAG_VERSION/DIR/URI
├── index.php                       # فال‌بک حداقلی وردپرس (رندر اصلی از طریق templates/*.html)
├── screenshot.png                  # تصویر پیش‌نمایش پوسته در پیشخوان وردپرس (1200x900)
├── AGENTS.md                       # مستندات معماری و راهنمای توسعه آینده (این فایل)
├── README.md                       # راهنمای نصب روی cPanel و معرفی امکانات پوسته
│
├── assets/
│   ├── fonts/                      # فایل‌های محلی فونت وزیر (Vazir.ttf, Vazir-Medium.ttf, Vazir-Bold.ttf)
│   ├── icons/                      # آیکون‌های SVG اختصاصی گرایش‌ها و ارتباطات
│   ├── images/                     # تصاویر پیش‌فرض پوسته (logo/, hero/, fields/, articles/, organization/, general/)
│   ├── css/
│   │   ├── fonts.css               # تعریف @font-face برای فونت وزیر
│   │   ├── main.css                # سیستم طراحی کامل مجله، چیدمان دوستونه، کارت‌ها، فرم‌ها، فوتر و ریسپانسیو
│   │   └── editor.css              # همسان‌سازی ظاهر ویرایشگر گوتنبرگ و Site Editor با فرانت‌اند
│   └── js/
│       ├── main.js                 # اسکریپت فرانت‌اند: انیمیشن اسکرول، فیلتر AJAX دسته‌بندی، فرم تماس، خبرنامه، اسکرول بالا
│       └── blocks-editor.js        # ثبت و کنترل‌های ادیتور برای ۱۹ بلوک اختصاصی گوتنبرگ (Zero-Build ES5)
│
├── inc/
│   ├── helpers.php                 # تبدیل ارقام فارسی، مبدل تاریخ شمسی، زمان مطالعه، اتصال به WP Statistics، و Breadcrumbs
│   ├── setup.php                   # ثبت قابلیت‌های پوسته، فهرست‌ها، متای نوشته‌ها (REST)، متاباکس تحریریه و فال‌بک SVG برای core/site-logo
│   ├── enqueue.php                 # بارگذاری CSS/JS در فرانت‌اند و ادیتور و تزریق آبجکت surmagData برای AJAX
│   ├── blocks.php                  # ثبت دسته‌بندی بلوک «بلوک‌های مجله سورمگ»، اسکریپت ادیتور و اسکن خودکار blocks/*/block.json
│   ├── patterns.php                # ثبت دسته‌بندی الگوهای آماده (surmag-magazine, surmag-pages, surmag-articles)
│   ├── forms-handler.php           # CPTهای خصوصی (surmag_message, surmag_subscriber) و هندلرهای AJAX تماس، خبرنامه و فیلتر مطالب
│   ├── setup-content.php           # ایمپورتر Idempotent در فعال‌سازی پوسته: رسانه پیش‌فرض، نام سایت، دسته‌ها، نوشته‌های نمونه، برگه‌های وردپرس و منو
│   └── admin-page.php              # صفحه «مجله سورمگ» در پیشخوان برای مدیریت تنظیمات، بازیابی برگه‌های پیش‌فرض و مشاهده پیام‌ها/خبرنامه
│
├── blocks/                         # ۱۹ بلوک اختصاصی گوتنبرگ (هرکدام دارای block.json و render.php)
│   ├── news-ticker/                # surmag/news-ticker
│   ├── featured-bento/             # surmag/featured-bento
│   ├── magazine-feed/              # surmag/magazine-feed
│   ├── popular-posts/              # surmag/popular-posts
│   ├── fields-grid/                # surmag/fields-grid
│   ├── fields-sidebar/             # surmag/fields-sidebar
│   ├── page-hero/                  # surmag/page-hero
│   ├── stat-cards/                 # surmag/stat-cards
│   ├── info-cards/                 # surmag/info-cards
│   ├── callout-box/                # surmag/callout-box (پشتیبانی از InnerBlocks)
│   ├── editorial-banner/           # surmag/editorial-banner
│   ├── tutorial-meta/              # surmag/tutorial-meta
│   ├── breadcrumbs/                # surmag/breadcrumbs
│   ├── contact-form/               # surmag/contact-form
│   ├── newsletter-box/             # surmag/newsletter-box
│   ├── single-meta/                # surmag/single-meta
│   ├── post-source/                # surmag/post-source (نمایش عنوان و لینک منبع در انتهای نوشته)
│   ├── nav-menu/                   # surmag/nav-menu (اتصال به فهرست‌های کلاسیک وردپرس در نمایش -> فهرست‌ها)
│   └── related-posts/              # surmag/related-posts
│
├── templates/                      # قالب‌های FSE وردپرس (HTML خالص بلوکی - بدون PHP)
│   ├── front-page.html             # صفحه اصلی مجله (تیکر + بنتو + جریان دوستونه + آموزش‌ها + گرایش‌ها + بنر سازمان)
│   ├── home.html                   # صفحه آرشیو وبلاگ / همه مطالب
│   ├── index.html                  # فال‌بک عمومی
│   ├── single.html                 # مقاله استاندارد
│   ├── single-tutorial.html        # آموزش و راهنمای فنی
│   ├── single-news.html            # خبر و گزارش خبری
│   ├── single-editorial-longform.html # پرونده ویژه و مقاله تحلیلی تمام‌ستون
│   ├── archive.html                # آرشیو عمومی
│   ├── category.html               # آرشیو دسته‌بندی با هدر اختصاصی
│   ├── author.html                 # صفحه پروفایل نویسنده
│   ├── search.html                 # صفحه نتایج جستجو
│   ├── page.html                   # برگه استاندارد
│   ├── page-full-hero.html         # برگه تمام‌عرض با هدر ویژه (پیش‌فرض برگه‌های سازمان، گرایش‌ها، درباره ما، تماس)
│   ├── page-sidebar.html           # برگه دوستونه با سایدبار مجله
│   └── 404.html                    # صفحه ۴۰۴ اختصاصی («مختصات خارج از شبکه»)
│
├── parts/                          # بخش‌های قابل استفاده مجدد FSE
│   ├── header.html                 # ارجاع به الگوی surmag/header-magazine
│   ├── footer.html                 # ارجاع به الگوی surmag/footer-magazine
│   └── sidebar.html                # ستون کناری مجله (جستجو، پربازدیدها، فهرست گرایش‌ها، خبرنامه)
│
└── patterns/                       # الگوهای PHP گوتنبرگ (دارای دسترسی به توابع PHP وردپرس در زمان درج/رندر)
    ├── header-magazine.php
    ├── footer-magazine.php
    ├── home-fields-section.php
    ├── home-tutorials-strip.php
    ├── home-organization-spotlight.php
    └── article-takeaways.php
```

---

## ۳. سیستم طراحی و متغیرهای `theme.json`

### پالت رنگ (`theme.json` و `assets/css/main.css`)
| Slug در `theme.json` | متغیر CSS | مقدار Hex | کاربرد |
| :--- | :--- | :--- | :--- |
| `primary` | `--color-primary` | `#172c35` | رنگ برند، هدر برگه‌ها، فوتر و دکمه‌های اصلی |
| `primary-light` | `--color-primary-light` | `#263f46` | بنرها و گرادیانت‌های ثانویه |
| `primary-dark` | `--color-primary-dark` | `#102129` | نوار تیکر خبر، نوار خبرنامه فوتر |
| `accent` | `--color-accent` | `#c5a46d` | طلایی برند، خطوط تأکید، بج‌ها |
| `accent-light` | `--color-accent-light` | `#dfc79e` | متن‌های برجسته روی پس‌زمینه تیره |
| `accent-dark` | `--color-accent-dark` | `#9c7842` | برچسب دسته‌بندی روی کارت‌های روشن |
| `background` | `--color-background` | `#f3f0e9` | پس‌زمینه اصلی صفحات |
| `surface` | `--color-surface` | `#ffffff` | کارت مقالات، فرم‌ها، باکس‌های سایدبار |
| `surface-alt` | `--color-surface-alt` | `#eae7df` | باکس نکته، برچسب‌ها، خطوط جداکننده ظریف |
| `ink` | `--color-text` | `#263238` | رنگ متن اصلی |
| `muted` | `--color-text-light` | `#66716e` | متادیتا، خلاصه‌ها، تاریخ |
| `border` | `--color-border` | `#dedbd2` | حاشیه کارت‌ها و ورودی‌ها |

### تایپوگرافی و اندازه عرض
- خانواده فونت پیش‌فرض: `Vazir` (`assets/fonts/Vazir*.ttf`)، ثبت‌شده هم در `theme.json` و هم در `assets/css/fonts.css`.
- `contentSize`: `840px`
- `wideSize`: `1260px`

---

## ۴. معماری بلوک‌های اختصاصی گوتنبرگ

تمامی بلوک‌های اختصاصی با پیشوند `surmag/` در پوشه `blocks/<name>/` قرار دارند و **بدون نیاز به ابزارهای بیلد (Node/Webpack)** کار می‌کنند:

1. **ثبت در PHP (`inc/blocks.php`):** هر پوشه داخل `blocks/*` که `block.json` داشته باشد به‌طور خودکار با `register_block_type()` ثبت می‌شود.
2. **رندر سمت سرور (`render.php`):** تمامی بلوک‌های پویا (به جز `surmag/callout-box` که از `InnerBlocks` استفاده می‌کند) خروجی HTML خود را از طریق `render.php` تولید می‌کنند و از `get_block_wrapper_attributes()` پشتیبانی می‌کنند.
3. **رابط کاربری ادیتور (`assets/js/blocks-editor.js`):**
   - از `wp.serverSideRender` برای نمایش زنده دقیق ظاهر فرانت‌اند درون ویرایشگر گوتنبرگ استفاده می‌کند.
   - کنترل‌های `InspectorControls` برای ویرایش متون، انتخاب دسته‌بندی، تعداد ستون‌ها، ترتیب نمایش، تکرارگرها (Repeater) و انتخاب تصویر از کتابخانه رسانه (`MediaUpload`) تعبیه شده است.

### نکته مهم برای توسعه بلوک جدید:
برای افزودن یک بلوک جدید:
1. پوشه `blocks/my-block/` بسازید و `block.json` (`apiVersion: 3`, `"category": "surmag"`, `"editorScript": "surmag-blocks-editor"`, `"render": "file:./render.php"`) و `render.php` را اضافه کنید.
2. بلوک را در `assets/js/blocks-editor.js` با `registerBlockType('surmag/my-block', ...)` ثبت کنید.
3. استایل‌های اختصاصی را در `assets/css/main.css` اضافه کنید.

---

## ۵. مدیریت هویت برند، لوگو و تصاویر پیش‌فرض

- **نام و شعار سایت:** قالب در هدر (`patterns/header-magazine.php`) و فوتر (`patterns/footer-magazine.php`) از بلوک‌های هسته `wp:site-title` و `wp:site-tagline` استفاده می‌کند. هنگام فعال‌سازی پوسته (`inc/setup-content.php`) اگر نام سایت خالی یا پیش‌فرض (`My Blog`, `WordPress`, `نقشه‌نگار`) باشد به «سورمگ» تغییر می‌یابد، اما پس از آن از طریق Site Editor یا `تنظیمات -> عمومی` کاملاً قابل تغییر است.
- **لوگو:** از بلوک `core/site-logo` استفاده می‌شود. فیلتر `surmag_fallback_site_logo` در `inc/setup.php` تضمین می‌کند که در صورت حذف یا نداشتن لوگوی آپلودشده، لوگوی برداری پیش‌فرض (`assets/images/logo/logo.svg`) نمایش داده شود. همچنین هنگام فعال‌سازی، `logo.png` در کتابخانه رسانه ایمپورت و روی `custom_logo` ست می‌شود تا در ویرایشگر مستقیماً قابل جایگزینی باشد.
- **تصاویر پیش‌فرض:** تابع `surmag_import_starter_media()` تمام تصاویر موجود در `assets/images/` را به‌صورت یک‌بارمصرف (Idempotent) وارد Media Library می‌کند. همچنین تابع `surmag_get_post_image_url()` برای نوشته‌های بدون تصویر شاخص، بر اساس دسته‌بندی نوشته تصویر متناسب پیش‌فرض برمی‌گرداند.

---

## ۶. برگه‌های وردپرس، قالب‌ها و راه‌اندازی خودکار

هنگام فعال‌سازی پوسته (`after_switch_theme`) یا کلیک روی دکمه بازیابی در صفحه **پیشخوان -> مجله سورمگ (`inc/admin-page.php`)**، تابع `surmag_run_starter_setup()` موارد زیر را به‌صورت غیرمخرب (بدون بازنویسی موارد موجود) ایجاد می‌کند:

- **دسته‌بندی‌ها:** `news`, `tutorials`, `geodesy`, `hydrography`, `photogrammetry`, `remote-sensing`, `gis`, `special-report`
- **نوشته‌های نمونه:** ۸ نوشته تخصصی شامل خبر، آموزش فنی و گزارش تحلیلی با متادیتای کامل (`_surmag_featured`, `_surmag_reading_time`, `_surmag_difficulty`, `_surmag_tools`) و آمار بازدید متصل به افزونه `WP Statistics` (`wp_statistics_pages`)
- **برگه‌های واقعی وردپرس (`post_type = page`):**
  - `organization` (معرفی سازمان نقشه‌برداری)
  - `fields` (صفحه جامع گرایش‌ها + جدول مقایسه) و ۵ زیربرگه فرزند: `hydrography`, `geodesy`, `photogrammetry`, `remote-sensing`, `gis`
  - `about` (درباره سورمگ)
  - `submit-article` (ارسال مقاله)
  - `contact` (ارتباط با ما)
  - `magazine` (آرشیو کامل مطالب مجله)
- **فهرست‌های ناوبری:** ۴ فهرست کلاسیک وردپرس (`primary`, `footer-sections`, `footer-fields`, `footer-editorial`) قابل ویرایش از «نمایش ← فهرست‌ها» و رندرشده از طریق بلوک `surmag/nav-menu`.

### قانون حیاتی قالب‌های FSE (`templates/*.html` و `parts/*.html`)
در فایل‌های `.html` داخل `templates/` و `parts/` **هرگز کد PHP قرار ندهید**. هر بخش نیازمند منطق PHP یا لینک پویا باید در یک بلوک داینامیک (`blocks/*/render.php`) یا یک الگوی PHP (`patterns/*.php`) پیاده‌سازی و سپس با `<!-- wp:pattern {"slug":"..."} /-->` یا بلوک مربوطه در قالب فراخوانی شود.

---

## ۷. فرم‌ها، AJAX، امنیت و متادیتا

- **Nonce امنیتی:** تمام درخواست‌های AJAX (`surmag_submit_contact`, `surmag_subscribe_newsletter`, `surmag_filter_posts`) از `surmagData.nonce` (ایجادشده با `surmag_ajax_nonce`) استفاده و با `check_ajax_referer()` اعتبارسنجی می‌شوند.
- **ذخیره‌سازی امن روی هاست اشتراکی cPanel:** پیام‌های فرم تماس در CPT غیرعمومی `surmag_message` (به علاوه ارسال ایمیل با `wp_mail()`) و ایمیل‌های خبرنامه در `surmag_subscriber` ذخیره می‌شوند تا حتی در صورت محدودیت سرویس `mail()` هاست، هیچ پیامی از دست نرود.
- **تاریخ شمسی و ارقام فارسی:** توابع `surmag_gregorian_to_jalali()` و `surmag_format_jalali_date()` در `inc/helpers.php` بدون نیاز به افزونه جانبی تاریخ شمسی تولید می‌کنند.

---

## ۸. چک‌لیست تست و استقرار پیش از انتشار

پیش از بسته‌بندی یا ارسال تغییرات روی هاست cPanel:
1. بررسی خطای نحوی PHP روی تمام فایل‌ها:
   ```bash
   find . -name "*.php" -print0 | xargs -0 -n1 php -l
   ```
2. اعتبارسنجی `theme.json` و `blocks/*/block.json` و توازن تگ‌های بلوک در `templates/*.html` و `parts/*.html`.
3. بررسی اسکریپت‌های JS (`node --check assets/js/main.js assets/js/blocks-editor.js`).
4. ساخت فایل زیپ آماده نصب برای وردپرس (بدون `.git` و `dist`):
   ```bash
   mkdir -p dist && cd .. && zip -r surmag/dist/surmag.zip surmag -x "surmag/.git/*" "surmag/dist/*" "surmag/*.zip"
   ```

---

## ۹. قوانین اختصاصی پروژه (محل افزودن قوانین توسط مالک پروژه)

<!-- قوانین و دستورالعمل‌های اختصاصی خود را در این بخش اضافه کنید -->
