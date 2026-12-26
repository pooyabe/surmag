# AGENTS.md — راهنمای جامع توسعه و معماری پوسته وردپرسی سورمگ (SurMag)

این سند مرجع کامل فنی، معماری و دستورالعمل‌های اجرایی برای **پوسته وردپرسی سورمگ (`surmag`)** است. هدف این فایل آن است که توسعه‌دهندگان و ایجنت‌های هوش مصنوعی در جلسات و چت‌های آینده بدون نیاز به توضیح مجدد پیش‌زمینه، بلافاصله پس از دریافت هر تسک بتوانند با شناخت کامل ساختار، تصمیم‌های طراحی، محدودیت‌ها و قوانین پروژه کار را دقیق و بدون خطا انجام دهند.

---

## ۱. معرفی، تاریخچه و هدف پروژه

**سورمگ (`SurMag`)** یک پوسته تمام‌ویرایش (**Full Site Editing / Block Theme**) برای وردپرس ۶.۴+ است که بر پایه نسخه استاتیک اولیه (HTML/CSS/JS) طراحی و به یک پوسته مجله‌ای پیشرفته، عملیاتی و آماده میزبانی روی هاست اشتراکی **cPanel** تبدیل شده است.

- **هویت و دامنه موضوعی:** مجله تخصصی خبری، آموزشی و معرفی مهندسی نقشه‌برداری و علوم مکانی (ژئودزی، هیدروگرافی، فتوگرامتری، سنجش از دور، GIS و سازمان نقشه‌برداری کشور).
- **دامنه تولید:** `surmag.ir` — مستقر روی هاست cPanel با استقرار خودکار از شاخه `master` از طریق GitHub Actions ([deploy-theme.yml](.github/workflows/deploy-theme.yml)).
- **جهت و زبان:** تماماً راست‌به‌چپ (`RTL`)، فارسی‌سازی‌شده با مبدل داخلی تاریخ شمسی، ارقام فارسی و فونت محلی `Vazir` (`400`, `500`, `700`, `800`) بدون هیچ‌گونه وابستگی به CDN خارجی.
- **طراحی و چیدمان کلیدی:**
  - تمرکز صفحه اصلی روی مطالب منتشرشده (الهام‌گرفته از `zoomit.ir`): نوار سرخط خبرها + ویترین سردبیری بنتو (۱ مطلب شاخص + ۳ مطلب کناری) + جریان مطالب مجله با فیلتر AJAX دسته‌بندی + ستون کناری چسبنده (Sticky Sidebar).
  - نسبت ستون‌ها در تمام صفحات دوستونه **۷۰٪ محتوای اصلی به ۳۰٪ سایدبار** است.
  - پاورقی مجله‌ای ۴ ستونه شامل خبرنامه، معرفی و شبکه‌های اجتماعی، ۳ منوی مجله، کپی‌رایت پویا و لینک طراح (`طراحی و توسعه : پویا بهروش` با لینک به `https://github.com/pooyabe`).

---

## ۲. خلاصه کارهای انجام‌شده و تصمیم‌های معماری

موارد زیر تا این لحظه طراحی و پیاده‌سازی شده‌اند و باید در تمام تغییرات آینده حفظ شوند:

1. **تبدیل کامل به Block Theme (FSE) بدون نیاز به Build Step:**
   - تمام ۱۹ بلوک اختصاصی (`blocks/*/`) با جاوااسکریپت استاندارد وردپرس بدون Webpack/Vite (`assets/js/blocks-editor.js` به سبک ES5 + `wp.serverSideRender`) پیاده‌سازی شده‌اند تا روی cPanel بدون نیاز به بیلد Node اجرا شوند.
2. **اتصال هم‌زمان به گوتنبرگ و «نمایش ← فهرست‌ها» (Classic Menus):**
   - به دلیل اینکه بلوک هسته `core/navigation` از جایگاه‌های کلاسیک `register_nav_menus` پشتیبانی مستقیم نمی‌کند، بلوک `surmag/nav-menu` ساخته شده است تا ۴ جایگاه `primary`، `footer-sections`، `footer-fields` و `footer-editorial` از پیشخوان وردپرس («نمایش ← فهرست‌ها») کاملاً قابل تغییر و جایگزینی باشند و هم‌زمان در Site Editor قابل جابه‌جایی بمانند.
3. **ایجاد خودکار برگه‌های واقعی وردپرس (`post_type = page`):**
   - برگه‌های `organization`، `fields` (همراه با ۵ زیربرگه تخصصی گرایش‌ها)، `about`، `submit-article`، `contact` و `magazine` به‌صورت واقعی با محتوای بلوکی گوتنبرگ در دیتابیس ساخته می‌شوند تا کاربر بتواند از پیشخوان وردپرس متن و تصاویر آن‌ها را مستقیم ویرایش کند.
4. **مدیریت رسانه، لوگو و برندینگ:**
   - نام سایت با `core/site-title` و لوگو با `core/site-logo` مدیریت می‌شود (با فال‌بک خودکار به `assets/images/logo/logo.svg` در صورت نبود لوگوی آپلودشده). تصاویر پیش‌فرض در `assets/images/` هنگام فعال‌سازی وارد Media Library می‌شوند.
5. **نسبت ستون‌های دوستونه ۷۰/۳۰:**
   - برای جلوگیری از ۵۰/۵۰ شدن ستون‌ها توسط استایل هسته وردپرس (`.wp-block-columns.is-layout-flex`)، در `assets/css/main.css` از سلکتور با اولویت بالا (`.wp-block-columns.surmag-magazine-columns`) با `grid-template-columns: minmax(0, 7fr) minmax(0, 3fr)` و در قالب‌های `templates/*.html` از `width: "70%"` / `"30%"` استفاده شده است.
6. **زمان مطالعه و آمار بازدید واقعی با `WP Statistics`:**
   - تابع `surmag_get_reading_time()` ارقام فارسی/عربی را پیش از `is_numeric()` به لاتین نرمال‌سازی کرده و همیشه خروجی `زمان مطالعه: n دقیقه` تولید می‌کند (در `tutorial-meta` پیشوند تکراری حذف می‌شود).
   - شمارنده‌های مصنوعی حذف شده‌اند؛ `surmag_get_post_views()` فقط در صورت فعال بودن افزونه **WP Statistics** (`function_exists( 'wp_statistics_pages' )`) تعداد بازدید واقعی را برمی‌گرداند و در غیر این صورت `null` داده و بخش بازدید نمایش داده نمی‌شود.
7. **قالب خبر و منبع نوشته بهینه برای سئو:**
   - خلاصه (`post-excerpt`) از زیر عنوان قالب `single-news.html` حذف شده است.
   - باکس تحریریه علاوه بر عنوان منبع (`_surmag_source`) دارای لینک منبع اختیاری (`_surmag_source_url`) است و بلوک `surmag/post-source` آن را به شکل `منبع نوشته : ...` (با `rel="nofollow noopener noreferrer"` در صورت داشتن لینک معتبر) در **انتهای نوشته** نمایش می‌دهد تا لینک خروجی بالای صفحه باعث کاهش زمان ماندگاری کاربر نشود.
8. **صندوق پیام‌ها و پاسخ ایمیلی مستقیم از پیشخوان (`surmag-inbox`):**
   - فرم‌های `surmag/contact-form` در برگه‌های «ارتباط با ما» و «ارسال مقاله» علاوه بر ارسال ایمیل اعلان به مدیریت (`contact_email`)، اطلاعات کامل پیام (نام، ایمیل، موضوع، متن، صفحه مبدأ، وضعیت و تاریخچه پاسخ‌ها) را به‌صورت متادیتای ساختاریافته در `surmag_message` ذخیره می‌کنند (با پشتیبانی کامل و خودکار از پیام‌های قدیمی ثبت‌شده پیش از این قابلیت).
   - صفحه اختصاصی **«صندوق پیام‌ها و ایمیل»** در `inc/admin-inbox.php` امکان فیلتر وضعیت (`new`, `read`, `replied`, `outbound`, `archived`)، جستجو، بایگانی، حذف، ارسال ایمیل جدید و **پاسخ‌گویی مستقیم از طریق `wp_mail()` و افزونه `WP Mail SMTP`** با ایمیل رسمی دامنه (`admin@surmag.ir`) را به‌صورت AJAX و قالب HTML راست‌به‌چپ فراهم می‌کند.
   - فرستنده پاسخ‌ها در `surmag_get_reply_sender_config()` ابتدا از تنظیمات `reply_from_email` / `reply_from_name` در `surmag_options` و در صورت خالی بودن، به‌صورت خودکار از تنظیمات `wp_mail_smtp` خوانده می‌شود.
9. **بخش نظرات تخصصی با هویت بصری نقشه‌برداری (`parts/comments.html`):**
   - بخش نظرات در تمام قالب‌های نوشته (`single.html`، `single-news.html`، `single-tutorial.html` و `single-editorial-longform.html`) از طریق بخش قالب ثبت‌شده `parts/comments.html` (ثبت‌شده در `theme.json`) یکپارچه شده است.
   - طراحی بصری این بخش در `assets/css/main.css` و `assets/css/editor.css` بر پایه هویت سورمگ و مهندسی نقشه‌برداری شامل سرآیند توپوگرافی تیره با خطوط تراز و رتیکل مختصاتی طلایی، کارت‌های مجزای دیدگاه، نشان متمایز برای نظرات نویسنده/تحریریه (`.bypostauthor`)، خطوط تراورس تودرتو برای پاسخ‌ها (`ol.children`) و فرم ثبت دیدگاه با الگوی شبکه مختصاتی است (همراه با سازگاری کامل با بلوک پیش‌فرض `core/comments`).
   - در `inc/setup.php` تاریخ دیدگاه‌ها در بلوک `core/comment-date` به‌صورت خودکار در صورت نبود افزونه شمسی‌ساز به تاریخ شمسی (`surmag_format_jalali_datetime()`) تبدیل شده و اعداد عنوان نظرات و صفحه‌بندی نیز با `surmag_fa_digits()` فارسی‌سازی می‌شوند.

---

## ۳. ساختار کامل پوشه‌ها و فایل‌ها

```text
surmag/
├── .github/workflows/
│   └── deploy-theme.yml            # استقرار خودکار شاخه master روی هاست cPanel با FTPS (حذف .git, dist, AGENTS.md, README.md)
├── .gitignore                      # نادیده‌گرفتن dist/, *.zip, .DS_Store
├── style.css                       # هدر رسمی پوسته (Theme Name: SurMag (سورمگ), Text Domain: surmag)
├── rtl.css                         # اصلاحات RTL برای بلوک‌های هسته وردپرس
├── theme.json                      # تنظیمات FSE: پالت رنگ، فونت محلی وزیر، سایزها، Template Parts و Custom Templates
├── functions.php                   # نقطه‌ورود PHP؛ تعریف SURMAG_VERSION/DIR/URI و بارگذاری inc/*.php
├── index.php                       # فال‌بک حداقلی وردپرس
├── screenshot.png                  # تصویر پیش‌نمایش پوسته در پیشخوان (1200x900)
├── AGENTS.md                       # سند راهنمای پروژه و ایجنت‌ها (این فایل)
├── README.md                       # راهنمای نصب و استفاده روی cPanel
│
├── assets/
│   ├── fonts/                      # Vazir.ttf, Vazir-Medium.ttf, Vazir-Bold.ttf
│   ├── icons/                      # آیکون‌های SVG اختصاصی (geodesy, hydrography, photogrammetry, remote-sensing, gis, organization, clock, email, phone, location)
│   ├── images/                     # تصاویر پیش‌فرض (logo/, hero/, fields/, articles/, organization/, general/)
│   ├── css/
│   │   ├── fonts.css               # تعریف @font-face محلی وزیر
│   │   ├── main.css                # سیستم طراحی کامل فرانت‌اند (متغیرها، بنتو، ۷۰/۳۰، سایدبار، کارت‌ها، فرم‌ها، فوتر، ریسپانسیو)
│   │   ├── editor.css              # استایل‌های محیط ویرایشگر گوتنبرگ و Site Editor
│   │   ├── admin-metabox.css       # استایل‌های متاباکس تحریریه و منابع علمی در ویرایشگر نوشته
│   │   └── admin-inbox.css         # استایل‌های صفحه «صندوق پیام‌ها و پاسخ ایمیلی» در پیشخوان
│   └── js/
│       ├── main.js                 # انیمیشن اسکرول، فیلتر AJAX تب دسته‌بندی‌ها، فرم تماس و خبرنامه AJAX، منوی موبایل، اسکرول بالا
│       ├── blocks-editor.js        # ثبت ادیتور و InspectorControls برای تمام ۱۹ بلوک اختصاصی (Zero-Build ES5)
│       ├── admin-metabox.js        # مدیریت منابع علمی تکرارشونده در متاباکس تحریریه
│       └── admin-inbox.js          # تعاملات AJAX پاسخ ایمیلی، ایمیل جدید، وضعیت پیام و قالب‌های آماده در پیشخوان
│
├── inc/
│   ├── helpers.php                 # ارقام فارسی/لاتین، تاریخ/ساعت شمسی، زمان مطالعه، WP Statistics، پیکربندی فرستنده و نرمال‌سازی پیام‌ها و منابع علمی
│   ├── setup.php                   # پشتیبانی‌های پوسته، ثبت ۴ جایگاه منو، متای REST نوشته‌ها، متاباکس تحریریه، فال‌بک SVG لوگو و فارسی‌سازی/شمسی‌سازی بلوک دیدگاه‌ها
│   ├── enqueue.php                 # بارگذاری CSS/JS فرانت‌اند، ویرایشگر و صفحات اختصاصی پیشخوان (متاباکس و صندوق پیام)
│   ├── blocks.php                  # ثبت دسته «بلوک‌های مجله سورمگ»، اسکریپت blocks-editor و اسکن خودکار blocks/*/block.json
│   ├── patterns.php                # ثبت دسته‌بندی الگوها (surmag-magazine, surmag-pages, surmag-articles)
│   ├── forms-handler.php           # CPTهای خصوصی surmag_message و surmag_subscriber + هندلرهای AJAX تماس، خبرنامه و فیلتر مطالب
│   ├── setup-content.php           # ایمپورتر غیرمخرب نام سایت، رسانه، دسته‌ها، ۸ پست نمونه، برگه‌های وردپرس، منوهای کلاسیک و FSE
│   ├── admin-inbox.php             # صفحه «صندوق پیام‌ها و ایمیل» در پیشخوان، ارسال HTML ایمیل از طریق WP Mail SMTP و هندلرهای AJAX صندوق
│   └── admin-page.php              # صفحه پیشخوان «مجله سورمگ»: تنظیمات ارتباطی/ایمیل، نشانگر پیام‌های جدید، لینک سریع، آمار و بازیابی موارد پیش‌فرض
│
├── blocks/                         # ۱۹ بلوک اختصاصی گوتنبرگ (block.json + render.php)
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
│   ├── post-source/                # surmag/post-source
│   ├── nav-menu/                   # surmag/nav-menu
│   └── related-posts/              # surmag/related-posts
│
├── templates/                      # ۱۵ قالب FSE وردپرس (HTML خالص بلوکی — مطلقاً بدون PHP)
│   ├── front-page.html             # صفحه اصلی مجله (تیکر + بنتو + جریان ۷۰/۳۰ + آموزش‌ها + گرایش‌ها + بنر سازمان)
│   ├── home.html                   # آرشیو وبلاگ / صفحه نوشته‌ها
│   ├── index.html                  # فال‌بک عمومی
│   ├── single.html                 # مقاله استاندارد (۷۰/۳۰ + منبع + نویسنده + مرتبط + دیدگاه)
│   ├── single-tutorial.html        # آموزش و راهنمای فنی (۷۰/۳۰ + هدر تیره + منبع + مرتبط + دیدگاه)
│   ├── single-news.html            # خبر و گزارش خبری (بدون خلاصه زیر تیتر + تیکر + ۷۰/۳۰ + منبع + مرتبط + دیدگاه)
│   ├── single-editorial-longform.html # پرونده ویژه و مقاله تحلیلی تمام‌ستون
│   ├── archive.html                # آرشیو عمومی (۷۰/۳۰)
│   ├── category.html               # آرشیو دسته‌بندی (۷۰/۳۰)
│   ├── author.html                 # پروفایل نویسنده (۷۰/۳۰)
│   ├── search.html                 # نتایج جستجو (۷۰/۳۰)
│   ├── page.html                   # برگه استاندارد
│   ├── page-full-hero.html         # برگه تمام‌عرض ویژه برگه‌های سازمان، گرایش‌ها، درباره ما و تماس
│   ├── page-sidebar.html           # برگه دوستونه (۷۰/۳۰) با سایدبار مجله
│   └── 404.html                    # صفحه ۴۰۴ اختصاصی («مختصات خارج از شبکه»)
│
├── parts/                          # بخش‌های قابل استفاده مجدد FSE (HTML خالص بلوکی)
│   ├── header.html                 # ارجاع به الگوی surmag/header-magazine
│   ├── footer.html                 # ارجاع به الگوی surmag/footer-magazine
│   ├── sidebar.html                # ستون کناری مجله (جستجو، پربازدیدها، فهرست گرایش‌ها، خبرنامه)
│   └── comments.html               # بخش یکپارچه نظرات با سرآیند توپوگرافی، کارت‌های دیدگاه و فرم ثبت نظر
│
└── patterns/                       # ۶ الگوی PHP گوتنبرگ
    ├── header-magazine.php
    ├── footer-magazine.php
    ├── home-fields-section.php
    ├── home-tutorials-strip.php
    ├── home-organization-spotlight.php
    └── article-takeaways.php
```

---

## ۴. سیستم طراحی (`theme.json` و `assets/css/main.css`)

| Slug در `theme.json` | متغیر CSS | مقدار Hex | کاربرد |
| :--- | :--- | :--- | :--- |
| `primary` | `--color-primary` | `#172c35` | رنگ برند، هدر برگه‌ها، فوتر و دکمه‌های اصلی |
| `primary-light` | `--color-primary-light` | `#263f46` | بنرها و گرادیانت‌های ثانویه |
| `primary-dark` | `--color-primary-dark` | `#102129` | نوار تیکر خبر، نوار خبرنامه فوتر |
| `accent` | `--color-accent` | `#c5a46d` | طلایی برند، خطوط تأکید، بج‌ها |
| `accent-light` | `--color-accent-light` | `#dfc79e` | متن‌های برجسته روی پس‌زمینه تیره |
| `accent-dark` | `--color-accent-dark` | `#9c7842` | برچسب دسته‌بندی و لینک‌های روی پس‌زمینه روشن |
| `background` | `--color-background` | `#f3f0e9` | پس‌زمینه اصلی صفحات |
| `surface` | `--color-surface` | `#ffffff` | کارت مقالات، فرم‌ها، باکس‌های سایدبار |
| `surface-alt` | `--color-surface-alt` | `#eae7df` | باکس نکته، برچسب‌ها، خطوط جداکننده ظریف |
| `ink` | `--color-text` | `#263238` | رنگ متن اصلی |
| `muted` | `--color-text-light` | `#66716e` | متادیتا، خلاصه‌ها، تاریخ |
| `border` | `--color-border` | `#dedbd2` | حاشیه کارت‌ها و ورودی‌ها |

- عرض محتوا: `contentSize: 840px`، عرض عریض (`wideSize` / `.container`): `1260px`.
- فونت: `Vazir` ثبت‌شده هم در `theme.json` و هم در `assets/css/fonts.css`.

---

## ۵. راهنمای توسعه آینده برای ایجنت‌ها و توسعه‌دهندگان

### الف) افزودن بلوک اختصاصی جدید (`surmag/<slug>`)
1. پوشه `blocks/<slug>/` بسازید و دو فایل ایجاد کنید:
   - `block.json` با `"apiVersion": 3`، `"name": "surmag/<slug>"`، `"category": "surmag"`، `"editorScript": "surmag-blocks-editor"` و `"render": "file:./render.php"`.
   - `render.php` با استفاده از `get_block_wrapper_attributes()` و ایمن‌سازی کامل خروجی (`esc_html`, `esc_url`, `esc_attr`). اگر بلوک در لوپ نوشته یا قالب `single` استفاده می‌شود، `"usesContext": [ "postId", "postType" ]` را در `block.json` اضافه کنید.
2. ثبت ادیتور را در انتهای `assets/js/blocks-editor.js` (با `ssrEdit(...)` یا کنترل‌های `InspectorControls`) اضافه کنید. **هیچ ابزار بیلدی اضافه نکنید**؛ کد JS باید ES5 سازگار با مرورگر و globals وردپرس (`window.wp`) باشد.
3. در `inc/blocks.php` نیازی به تغییر نیست چون تمام `blocks/*/block.json` خودکار اسکن می‌شوند.

### ب) تغییر قالب‌ها (`templates/*.html`) یا الگوها (`patterns/*.php`)
- **قانون اکید:** در `templates/*.html` و `parts/*.html` **مطلقاً کد PHP ننویسید**. اگر بخشی به لینک پویا یا توابع PHP نیاز دارد، آن را در یک بلوک پویا یا یک الگوی PHP در `patterns/*.php` قرار دهید و با `<!-- wp:pattern {"slug":"surmag/..."} /-->` فراخوانی کنید.
- **برچسب‌های بلوک متوازن:** در `templates/*.html` هر بلوک غیرخودبسته باید تگ باز و بسته متناظر و دقیق داشته باشد.
- **حفظ نسبت ۷۰/۳۰ در قالب‌های دوستونه:** هر قالب دوستونه جدید باید از `<!-- wp:columns {"className":"surmag-magazine-columns"} -->` به همراه ستون‌های `"width":"70%"` (`.surmag-main-column`) و `"width":"30%"` (`.surmag-sidebar-column`) استفاده کند.

### پ) افزودن متادیتای جدید به نوشته‌ها
1. متا را در `surmag_register_post_meta()` داخل `inc/setup.php` ثبت کنید (با `show_in_rest => true` و `sanitize_callback` مناسب).
2. فیلد متاباکس آن را در `surmag_render_editorial_metabox()` و ذخیره‌سازی‌اش را در `surmag_save_editorial_metabox()` در `inc/setup.php` اضافه کنید.

### ت) افزودن محتوای پیش‌فرض جدید برای سایت‌های از پیش فعال‌شده
- سایت تولیدی از طریق GitHub Actions آپدیت می‌شود و ممکن است `after_switch_theme` دوباره اجرا نشود.
- اگر برگه، منو یا تنظیم اولیه‌ای اضافه می‌کنید که باید روی سایت‌های فعلی هم ایجاد شود، در `inc/setup-content.php` یک بررسی یک‌بارمصرف با `get_option( 'surmag_<feature>_v1' )` روی هوک `init` اضافه کنید (مشابه `surmag_maybe_seed_classic_menus()`). **هرگز** داده‌های ویرایش‌شده کاربر را بازنویسی نکنید.

### ث) نکات فنی حساس و تله‌های شناخته‌شده در این کدبیس
1. **`get_permalink( 0 )`:** وقتی در وردپرس `show_on_front === 'posts'` باشد، `get_option('page_for_posts')` برابر `0` است و `get_permalink( 0 )` لینک اولین نوشته حلقه را برمی‌گرداند! همیشه پیش از `get_permalink()` از بزرگ‌تر بودن از صفر و وجود برگه مطمئن شوید (یا از `surmag_get_page_url()` استفاده کنید).
2. **`is_numeric()` روی اعداد فارسی:** `is_numeric( '۶' )` در PHP مقدار `false` برمی‌گرداند. برای پردازش اعداد ورودی کاربر یا متا حتماً ابتدا با `surmag_en_digits()` به ارقام لاتین تبدیل کنید و برای نمایش با `surmag_fa_digits()` فارسی کنید.
3. **اولویت CSS بر بلوک‌های هسته وردپرس:** استایل‌های `.is-layout-flex` وردپرس اولویت بالاتری نسبت به یک کلاس تکی دارند. برای غلبه بر آن از ترکیب کلاس هسته + کلاس سفارشی (مثل `.wp-block-columns.surmag-magazine-columns`) استفاده کنید.
4. **امنیت AJAX، فرم‌ها و ایمیل:** تمام هندلرهای AJAX فرانت‌اند در `inc/forms-handler.php` باید از `check_ajax_referer( 'surmag_ajax_nonce', 'nonce' )` و توابع `sanitize_*` استفاده کنند؛ هندلرهای پیشخوان در `inc/admin-inbox.php` نیز باید هم‌زمان `current_user_can( 'manage_options' )` و `check_ajax_referer( 'surmag_inbox_nonce', 'nonce' )` را بررسی کنند و مقادیر هدر ایمیل را با `surmag_sanitize_mail_header_value()` از کاراکترهای `\r` و `\n` پاک‌سازی کنند.
5. **نام‌گذاری `$hook` در صفحات زیرمنوی پیشخوان فارسی:** به دلیل فارسی بودن عنوان منوی والد («مجله سورمگ»)، پیشوند `$hook` در `admin_enqueue_scripts` به‌صورت URL-encoded ساخته می‌شود؛ بنابراین برای تشخیص صفحه صندوق پیام در `inc/enqueue.php` از `false !== strpos( (string) $hook, 'surmag-inbox' )` استفاده کنید.

---

## ۶. دستورالعمل گیت، تست پیش از کامیت و استقرار (بسیار مهم برای ایجنت‌ها)

1. **بررسی اجباری پیش از هر کامیت:**
   ```bash
   find . -name "*.php" -print0 | xargs -0 -n1 php -l
   python3 -c '
   import glob, json, re
   for p in ["theme.json"] + sorted(glob.glob("blocks/*/block.json")):
       json.load(open(p))
   for p in sorted(glob.glob("templates/*.html") + glob.glob("parts/*.html")):
       txt = open(p).read()
       assert "<?php" not in txt
       assert len(re.findall(r"<!-- wp:([a-z0-9/-]+)(?:\s+\{.*?\})?\s+-->", txt)) == len(re.findall(r"<!-- /wp:([a-z0-9/-]+)\s+-->", txt))
   '
   node --check assets/js/main.js && node --check assets/js/blocks-editor.js
   ```
2. **ساخت بسته‌ی نصبی (در صورت نیاز به تست یا ارائه فایل زیپ):**
   ```bash
   rm -f dist/surmag.zip && mkdir -p dist && (cd .. && zip -rq surmag/dist/surmag.zip surmag -x "surmag/.git/*" "surmag/.git" "surmag/dist/*" "surmag/dist" "surmag/*.zip")
   ```
3. **قانون کامیت گیت (`git commit -S`):**
   - پس از انجام و تست هر بخش یا تغییر، تغییرات را با **امضای GPG** کامیت کنید:
     ```bash
     git add -A && git commit -S -m "توضیح کوتاه و دقیق تغییر به انگلیسی یا فارسی"
     ```
   - **ممنوعیت مطلق در پیام کامیت:** در متن بعد از `-m` یا بدنه کامیت **به‌هیچ‌وجه** عباراتی مانند `AI generated`، `Generated by ...`، `Co-authored-by` مربوط به هوش مصنوعی یا مشابه آن قرار ندهید؛ پیام کامیت فقط باید شامل عنوان یا توضیح فنی تغییرات انجام‌شده باشد.
4. **توجه به CI/CD:** پوش کردن روی `master` تغییرات را مستقیماً توسط `.github/workflows/deploy-theme.yml` روی سرور اصلی `surmag.ir` منتشر می‌کند (فایل‌های `AGENTS.md`، `README.md` و `dist/` روی سرور آپلود نمی‌شوند).

---

## ۷. قوانین اختصاصی پروژه (محل افزودن قوانین توسط مالک پروژه)

<!-- قوانین و دستورالعمل‌های اختصاصی خود را در این بخش اضافه کنید -->
