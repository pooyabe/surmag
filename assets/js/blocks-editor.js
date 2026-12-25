/**
 * SurMag Custom Gutenberg Blocks Editor Registration (Zero-Build ES5/WP Globals)
 */
(function (wp) {
	if (!wp || !wp.blocks || !wp.element || !wp.blockEditor || !wp.components) {
		return;
	}

	var registerBlockType = wp.blocks.registerBlockType;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;
	var Button = wp.components.Button;
	var ServerSideRender = wp.serverSideRender;

	var editorData = window.surmagEditorData || {
		categories: [{ label: "همه دسته‌بندی‌ها", value: "" }],
		iconChoices: [],
		defaultImages: {},
	};

	function ssrEdit(blockName, controlsRenderer) {
		return function (props) {
			var blockProps = useBlockProps();
			return el(
				Fragment,
				null,
				controlsRenderer
					? el(InspectorControls, null, controlsRenderer(props))
					: null,
				el(
					"div",
					blockProps,
					el(ServerSideRender, {
						block: blockName,
						attributes: props.attributes,
					})
				)
			);
		};
	}

	// 1. surmag/news-ticker
	registerBlockType("surmag/news-ticker", {
		edit: ssrEdit("surmag/news-ticker", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات نوار سرخط خبرها", initialOpen: true },
				el(TextControl, {
					label: "برچسب نوار",
					value: attrs.label,
					onChange: function (val) { props.setAttributes({ label: val }); },
				}),
				el(SelectControl, {
					label: "دسته‌بندی",
					value: attrs.categorySlug,
					options: editorData.categories,
					onChange: function (val) { props.setAttributes({ categorySlug: val }); },
				}),
				el(RangeControl, {
					label: "تعداد خبرها",
					value: attrs.count,
					min: 1,
					max: 10,
					onChange: function (val) { props.setAttributes({ count: val }); },
				})
			);
		}),
	});

	// 2. surmag/featured-bento
	registerBlockType("surmag/featured-bento", {
		edit: ssrEdit("surmag/featured-bento", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات ویترین سردبیری", initialOpen: true },
				el(ToggleControl, {
					label: "فقط مطالب نشان‌شده به‌عنوان ویژه",
					checked: !!attrs.onlyFeatured,
					onChange: function (val) { props.setAttributes({ onlyFeatured: val }); },
				}),
				el(ToggleControl, {
					label: "نمایش خلاصه در کارت اصلی",
					checked: !!attrs.showExcerpt,
					onChange: function (val) { props.setAttributes({ showExcerpt: val }); },
				}),
				el(SelectControl, {
					label: "محدود به دسته‌بندی",
					value: attrs.categorySlug,
					options: editorData.categories,
					onChange: function (val) { props.setAttributes({ categorySlug: val }); },
				})
			);
		}),
	});

	// 3. surmag/magazine-feed
	registerBlockType("surmag/magazine-feed", {
		edit: ssrEdit("surmag/magazine-feed", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات فهرست مطالب مجله", initialOpen: true },
				el(TextControl, {
					label: "عنوان بخش",
					value: attrs.heading,
					onChange: function (val) { props.setAttributes({ heading: val }); },
				}),
				el(SelectControl, {
					label: "چیدمان کارت‌ها",
					value: attrs.layout,
					options: [
						{ label: "لیست مجله‌ای (الهام از زومیت)", value: "list" },
						{ label: "شبکه ۳ ستونه", value: "grid" },
					],
					onChange: function (val) { props.setAttributes({ layout: val }); },
				}),
				el(SelectControl, {
					label: "دسته‌بندی پیش‌فرض",
					value: attrs.categorySlug,
					options: editorData.categories,
					onChange: function (val) { props.setAttributes({ categorySlug: val }); },
				}),
				el(RangeControl, {
					label: "تعداد مطالب",
					value: attrs.perPage,
					min: 2,
					max: 18,
					onChange: function (val) { props.setAttributes({ perPage: val }); },
				}),
				el(ToggleControl, {
					label: "نمایش تب‌های فیلتر دسته‌بندی",
					checked: !!attrs.showFilter,
					onChange: function (val) { props.setAttributes({ showFilter: val }); },
				}),
				el(ToggleControl, {
					label: "نمایش دکمه آرشیو کامل",
					checked: !!attrs.showArchiveButton,
					onChange: function (val) { props.setAttributes({ showArchiveButton: val }); },
				}),
				el(TextControl, {
					label: "متن دکمه آرشیو (اختیاری)",
					value: attrs.archiveButtonText,
					onChange: function (val) { props.setAttributes({ archiveButtonText: val }); },
				}),
				el(TextControl, {
					label: "نشانی آرشیو (اختیاری)",
					value: attrs.archiveUrl,
					onChange: function (val) { props.setAttributes({ archiveUrl: val }); },
				})
			);
		}),
	});

	// 4. surmag/popular-posts
	registerBlockType("surmag/popular-posts", {
		edit: ssrEdit("surmag/popular-posts", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات مطالب پربازدید", initialOpen: true },
				el(TextControl, {
					label: "عنوان باکس",
					value: attrs.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				}),
				el(SelectControl, {
					label: "مرتب‌سازی بر اساس",
					value: attrs.orderBy,
					options: [
						{ label: "بیشترین بازدید", value: "views" },
						{ label: "پربحث‌ترین (دیدگاه)", value: "comments" },
						{ label: "جدیدترین", value: "date" },
					],
					onChange: function (val) { props.setAttributes({ orderBy: val }); },
				}),
				el(RangeControl, {
					label: "تعداد",
					value: attrs.count,
					min: 1,
					max: 10,
					onChange: function (val) { props.setAttributes({ count: val }); },
				})
			);
		}),
	});

	// 5. surmag/fields-grid (supports editing & swapping Media images)
	registerBlockType("surmag/fields-grid", {
		edit: ssrEdit("surmag/fields-grid", function (props) {
			var attrs = props.attributes;
			var items = Array.isArray(attrs.items) ? attrs.items.slice() : [];

			function updateItem(idx, key, value) {
				var next = items.slice();
				next[idx] = Object.assign({}, next[idx], (function () {
					var o = {};
					o[key] = value;
					return o;
				})());
				props.setAttributes({ items: next });
			}

			function seedDefaults() {
				var imgs = editorData.defaultImages || {};
				props.setAttributes({
					items: [
						{ number: "01 / HYDROGRAPHY", title: "هیدروگرافی", description: "شناخت و اندازه‌گیری عوارض زیر آب", imageUrl: imgs.hydrography || "", link: "/fields/hydrography/" },
						{ number: "02 / GEODESY", title: "ژئودزی", description: "مطالعه شکل، ابعاد و میدان گرانش زمین", imageUrl: imgs.geodesy || "", link: "/fields/geodesy/" },
						{ number: "03 / PHOTOGRAMMETRY", title: "فتوگرامتری", description: "استخراج اطلاعات مکانی و سه‌بعدی از تصاویر", imageUrl: imgs.photogrammetry || "", link: "/fields/photogrammetry/" },
						{ number: "04 / REMOTE SENSING", title: "سنجش از دور", description: "مشاهده و تحلیل زمین از فاصله دور", imageUrl: imgs.remoteSensing || "", link: "/fields/remote-sensing/" },
						{ number: "05 / GIS", title: "سیستم اطلاعات مکانی", description: "مدیریت، تحلیل و نمایش داده‌های مکانی", imageUrl: imgs.gis || "", link: "/fields/gis/" },
					],
				});
			}

			return el(
				PanelBody,
				{ title: "مدیریت کارت‌های گرایش‌ها", initialOpen: true },
				el(SelectControl, {
					label: "تعداد ستون",
					value: String(attrs.columns || 3),
					options: [
						{ label: "۳ ستونه", value: "3" },
						{ label: "۲ ستونه", value: "2" },
					],
					onChange: function (val) { props.setAttributes({ columns: parseInt(val, 10) }); },
				}),
				items.length === 0
					? el(
						Fragment,
						null,
						el("p", null, "در حال نمایش ۵ گرایش پیش‌فرض. برای سفارشی‌سازی متن‌ها، تصاویر یا لینک‌ها دکمه زیر را بزنید:"),
						el(Button, { variant: "secondary", onClick: seedDefaults }, "سفارشی‌سازی کارت‌های گرایش")
					)
					: items.map(function (item, idx) {
						return el(
							"div",
							{ key: idx, className: "surmag-editor-repeater-card" },
							el(TextControl, {
								label: "کد / برچسب انگلیسی",
								value: item.number || "",
								onChange: function (v) { updateItem(idx, "number", v); },
							}),
							el(TextControl, {
								label: "عنوان گرایش",
								value: item.title || "",
								onChange: function (v) { updateItem(idx, "title", v); },
							}),
							el(TextControl, {
								label: "توضیح کوتاه",
								value: item.description || "",
								onChange: function (v) { updateItem(idx, "description", v); },
							}),
							el(TextControl, {
								label: "نشانی لینک (URL)",
								value: item.link || "",
								onChange: function (v) { updateItem(idx, "link", v); },
							}),
							el(
								MediaUploadCheck,
								null,
								el(MediaUpload, {
									onSelect: function (media) {
										var next = items.slice();
										next[idx] = Object.assign({}, next[idx], { imageId: media.id, imageUrl: media.url });
										props.setAttributes({ items: next });
									},
									allowedTypes: ["image"],
									value: item.imageId || 0,
									render: function (obj) {
										return el(Button, { variant: "secondary", onClick: obj.open }, item.imageId ? "تغییر تصویر" : "انتخاب تصویر از رسانه");
									},
								})
							),
							el(
								"div",
								{ className: "surmag-editor-repeater-actions" },
								el(Button, {
									isDestructive: true,
									variant: "link",
									onClick: function () {
										var next = items.slice();
										next.splice(idx, 1);
										props.setAttributes({ items: next });
									},
								}, "حذف کارت")
							)
						);
					}),
				items.length > 0
					? el(Button, {
						variant: "primary",
						onClick: function () {
							var next = items.slice();
							next.push({ number: "06 / GEOMATICS", title: "گرایش جدید", description: "توضیح کوتاه", link: "#" });
							props.setAttributes({ items: next });
						},
					}, "+ افزودن کارت جدید")
					: null
			);
		}),
	});

	// 6. surmag/fields-sidebar
	registerBlockType("surmag/fields-sidebar", {
		edit: ssrEdit("surmag/fields-sidebar", function (props) {
			return el(
				PanelBody,
				{ title: "تنظیمات فهرست گرایش‌ها", initialOpen: true },
				el(TextControl, {
					label: "عنوان باکس",
					value: props.attributes.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				})
			);
		}),
	});

	// 7. surmag/page-hero
	registerBlockType("surmag/page-hero", {
		edit: ssrEdit("surmag/page-hero", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات هدر برگه", initialOpen: true },
				el(TextControl, {
					label: "برچسب بج بالا",
					value: attrs.badgeLabel,
					onChange: function (val) { props.setAttributes({ badgeLabel: val }); },
				}),
				el(SelectControl, {
					label: "آیکون بج",
					value: attrs.badgeIcon,
					options: editorData.iconChoices,
					onChange: function (val) { props.setAttributes({ badgeIcon: val }); },
				}),
				el(TextControl, {
					label: "تیتر اصلی (H1)",
					value: attrs.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				}),
				el(TextareaControl, {
					label: "زیرعنوان / توضیح",
					value: attrs.subtitle,
					onChange: function (val) { props.setAttributes({ subtitle: val }); },
				}),
				el(ToggleControl, {
					label: "نمایش مسیر راهنما (Breadcrumb)",
					checked: !!attrs.showBreadcrumbs,
					onChange: function (val) { props.setAttributes({ showBreadcrumbs: val }); },
				})
			);
		}),
	});

	// 8. surmag/stat-cards
	registerBlockType("surmag/stat-cards", {
		edit: ssrEdit("surmag/stat-cards", function (props) {
			var items = Array.isArray(props.attributes.items) ? props.attributes.items.slice() : [];
			function updateItem(idx, key, val) {
				var next = items.slice();
				next[idx] = Object.assign({}, next[idx]);
				next[idx][key] = val;
				props.setAttributes({ items: next });
			}
			return el(
				PanelBody,
				{ title: "مدیریت کارت‌های آمار", initialOpen: true },
				items.map(function (item, idx) {
					return el(
						"div",
						{ key: idx, className: "surmag-editor-repeater-card" },
						el(TextControl, {
							label: "مقدار / عدد",
							value: item.value || "",
							onChange: function (v) { updateItem(idx, "value", v); },
						}),
						el(TextControl, {
							label: "توضیح شاخص",
							value: item.label || "",
							onChange: function (v) { updateItem(idx, "label", v); },
						}),
						el(Button, {
							isDestructive: true,
							variant: "link",
							onClick: function () {
								var next = items.slice();
								next.splice(idx, 1);
								props.setAttributes({ items: next });
							},
						}, "حذف")
					);
				}),
				el(Button, {
					variant: "secondary",
					onClick: function () {
						var next = items.slice();
						next.push({ value: "۱۰۰٪", label: "شاخص جدید" });
						props.setAttributes({ items: next });
					},
				}, "+ افزودن کارت آمار")
			);
		}),
	});

	// 9. surmag/info-cards
	registerBlockType("surmag/info-cards", {
		edit: ssrEdit("surmag/info-cards", function (props) {
			var attrs = props.attributes;
			var items = Array.isArray(attrs.items) ? attrs.items.slice() : [];
			function updateItem(idx, key, val) {
				var next = items.slice();
				next[idx] = Object.assign({}, next[idx]);
				next[idx][key] = val;
				props.setAttributes({ items: next });
			}
			return el(
				PanelBody,
				{ title: "مدیریت کارت‌های آیکون‌دار", initialOpen: true },
				el(SelectControl, {
					label: "تعداد ستون",
					value: String(attrs.columns || 3),
					options: [
						{ label: "۳ ستونه", value: "3" },
						{ label: "۲ ستونه", value: "2" },
						{ label: "۱ ستونه (پشت‌هم)", value: "1" },
					],
					onChange: function (val) { props.setAttributes({ columns: parseInt(val, 10) }); },
				}),
				items.map(function (item, idx) {
					return el(
						"div",
						{ key: idx, className: "surmag-editor-repeater-card" },
						el(SelectControl, {
							label: "آیکون",
							value: item.icon || "organization",
							options: editorData.iconChoices,
							onChange: function (v) { updateItem(idx, "icon", v); },
						}),
						el(TextControl, {
							label: "عنوان",
							value: item.title || "",
							onChange: function (v) { updateItem(idx, "title", v); },
						}),
						el(TextareaControl, {
							label: "توضیح",
							value: item.description || "",
							onChange: function (v) { updateItem(idx, "description", v); },
						}),
						el(Button, {
							isDestructive: true,
							variant: "link",
							onClick: function () {
								var next = items.slice();
								next.splice(idx, 1);
								props.setAttributes({ items: next });
							},
						}, "حذف کارت")
					);
				}),
				el(Button, {
					variant: "secondary",
					onClick: function () {
						var next = items.slice();
						next.push({ icon: "geodesy", title: "کارت جدید", description: "توضیح کوتاه..." });
						props.setAttributes({ items: next });
					},
				}, "+ افزودن کارت")
			);
		}),
	});

	// 10. surmag/callout-box (InnerBlocks support)
	registerBlockType("surmag/callout-box", {
		edit: function (props) {
			var attrs = props.attributes;
			var blockProps = useBlockProps({
				className: "callout-box" + (attrs.tone === "warning" ? " is-warning" : attrs.tone === "primary" ? " is-primary" : ""),
			});
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: "تنظیمات باکس نکته", initialOpen: true },
						el(TextControl, {
							label: "عنوان باکس",
							value: attrs.title,
							onChange: function (val) { props.setAttributes({ title: val }); },
						}),
						el(SelectControl, {
							label: "سبک ظاهری",
							value: attrs.tone,
							options: [
								{ label: "استاندارد (کرم و طلایی)", value: "default" },
								{ label: "هشدار / نکته ویژه طلایی", value: "warning" },
								{ label: "سرمه‌ای تیره", value: "primary" },
							],
							onChange: function (val) { props.setAttributes({ tone: val }); },
						})
					)
				),
				el(
					"div",
					blockProps,
					attrs.title ? el("h3", null, attrs.title) : null,
					el(InnerBlocks, {
						template: [["core/paragraph", { placeholder: "متن نکته فنی یا توضیح را اینجا بنویسید..." }]],
					})
				)
			);
		},
		save: function () {
			return el(InnerBlocks.Content);
		},
	});

	// 11. surmag/editorial-banner
	registerBlockType("surmag/editorial-banner", {
		edit: ssrEdit("surmag/editorial-banner", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات بنر فراخوان", initialOpen: true },
				el(TextControl, {
					label: "برچسب بالا",
					value: attrs.eyebrow,
					onChange: function (val) { props.setAttributes({ eyebrow: val }); },
				}),
				el(TextControl, {
					label: "عنوان بنر",
					value: attrs.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				}),
				el(TextareaControl, {
					label: "توضیح",
					value: attrs.description,
					onChange: function (val) { props.setAttributes({ description: val }); },
				}),
				el(TextControl, {
					label: "متن دکمه",
					value: attrs.buttonText,
					onChange: function (val) { props.setAttributes({ buttonText: val }); },
				}),
				el(TextControl, {
					label: "لینک دکمه (URL)",
					value: attrs.buttonUrl,
					onChange: function (val) { props.setAttributes({ buttonUrl: val }); },
				})
			);
		}),
	});

	// 12. surmag/tutorial-meta
	registerBlockType("surmag/tutorial-meta", {
		edit: ssrEdit("surmag/tutorial-meta", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "مشخصات آموزش فنی", initialOpen: true },
				el(SelectControl, {
					label: "سطح آموزش",
					value: attrs.difficulty,
					options: [
						{ label: "مقدماتی", value: "مقدماتی" },
						{ label: "متوسط", value: "متوسط" },
						{ label: "پیشرفته", value: "پیشرفته" },
					],
					onChange: function (val) { props.setAttributes({ difficulty: val }); },
				}),
				el(TextControl, {
					label: "مدت مطالعه",
					value: attrs.duration,
					onChange: function (val) { props.setAttributes({ duration: val }); },
				}),
				el(TextControl, {
					label: "نرم‌افزارها و ابزارها",
					value: attrs.tools,
					onChange: function (val) { props.setAttributes({ tools: val }); },
				}),
				el(TextControl, {
					label: "پیش‌نیاز",
					value: attrs.prerequisite,
					onChange: function (val) { props.setAttributes({ prerequisite: val }); },
				})
			);
		}),
	});

	// 13. surmag/breadcrumbs
	registerBlockType("surmag/breadcrumbs", {
		edit: ssrEdit("surmag/breadcrumbs", function (props) {
			return el(
				PanelBody,
				{ title: "تنظیمات مسیر راهنما", initialOpen: true },
				el(SelectControl, {
					label: "رنگ متن",
					value: props.attributes.tone,
					options: [
						{ label: "تیره (برای پس‌زمینه روشن)", value: "dark" },
						{ label: "روشن (برای پس‌زمینه سرمه‌ای)", value: "light" },
					],
					onChange: function (val) { props.setAttributes({ tone: val }); },
				})
			);
		}),
	});

	// 14. surmag/contact-form
	registerBlockType("surmag/contact-form", {
		edit: ssrEdit("surmag/contact-form", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات فرم تماس", initialOpen: true },
				el(TextControl, {
					label: "برچسب بالا",
					value: attrs.eyebrow,
					onChange: function (val) { props.setAttributes({ eyebrow: val }); },
				}),
				el(TextControl, {
					label: "عنوان فرم",
					value: attrs.heading,
					onChange: function (val) { props.setAttributes({ heading: val }); },
				}),
				el(TextareaControl, {
					label: "توضیح فرم",
					value: attrs.description,
					onChange: function (val) { props.setAttributes({ description: val }); },
				}),
				el(TextControl, {
					label: "ایمیل دریافت‌کننده (خالی = ایمیل پیش‌فرض سایت)",
					value: attrs.recipientEmail,
					onChange: function (val) { props.setAttributes({ recipientEmail: val }); },
				})
			);
		}),
	});

	// 15. surmag/newsletter-box
	registerBlockType("surmag/newsletter-box", {
		edit: ssrEdit("surmag/newsletter-box", function (props) {
			var attrs = props.attributes;
			return el(
				PanelBody,
				{ title: "تنظیمات خبرنامه", initialOpen: true },
				el(SelectControl, {
					label: "جایگاه نمایش",
					value: attrs.variant,
					options: [
						{ label: "سایدبار مجله", value: "sidebar" },
						{ label: "نوار عریض فوتر", value: "footer" },
					],
					onChange: function (val) { props.setAttributes({ variant: val }); },
				}),
				el(TextControl, {
					label: "عنوان",
					value: attrs.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				}),
				el(TextareaControl, {
					label: "توضیح",
					value: attrs.description,
					onChange: function (val) { props.setAttributes({ description: val }); },
				}),
				el(TextControl, {
					label: "متن دکمه",
					value: attrs.buttonLabel,
					onChange: function (val) { props.setAttributes({ buttonLabel: val }); },
				})
			);
		}),
	});

	// 16. surmag/single-meta, 17. surmag/post-source & 18. surmag/related-posts
	registerBlockType("surmag/single-meta", {
		edit: ssrEdit("surmag/single-meta", null),
	});

	registerBlockType("surmag/post-source", {
		edit: ssrEdit("surmag/post-source", null),
	});

	registerBlockType("surmag/related-posts", {
		edit: ssrEdit("surmag/related-posts", function (props) {
			return el(
				PanelBody,
				{ title: "تنظیمات مطالب مرتبط", initialOpen: true },
				el(TextControl, {
					label: "عنوان بخش",
					value: props.attributes.title,
					onChange: function (val) { props.setAttributes({ title: val }); },
				}),
				el(RangeControl, {
					label: "تعداد مطالب",
					value: props.attributes.count,
					min: 1,
					max: 6,
					onChange: function (val) { props.setAttributes({ count: val }); },
				})
			);
		}),
	});

	// 18. surmag/nav-menu
	registerBlockType("surmag/nav-menu", {
		edit: ssrEdit("surmag/nav-menu", function (props) {
			return el(
				PanelBody,
				{ title: "تنظیمات جایگاه فهرست وردپرس", initialOpen: true },
				el(SelectControl, {
					label: "جایگاه فهرست (نمایش ← فهرست‌ها)",
					value: props.attributes.location || "primary",
					options: [
						{ label: "منوی اصلی بالای صفحه (primary)", value: "primary" },
						{ label: "فوتر: بخش‌های مجله (footer-sections)", value: "footer-sections" },
						{ label: "فوتر: گرایش‌های تخصصی (footer-fields)", value: "footer-fields" },
						{ label: "فوتر: تحریریه و ارتباط (footer-editorial)", value: "footer-editorial" },
					],
					onChange: function (val) { props.setAttributes({ location: val }); },
				})
			);
		}),
	});

	// 19. Gutenberg RichText citation inserter for post editorial references
	if (
		wp.richText &&
		wp.richText.registerFormatType &&
		wp.richText.insert &&
		wp.blockEditor.RichTextToolbarButton &&
		wp.element.useState &&
		wp.components.Popover
	) {
		var RichTextToolbarButton = wp.blockEditor.RichTextToolbarButton;
		var Popover = wp.components.Popover;
		var useState = wp.element.useState;
		var persianDigits = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];

		function toFaDigits(val) {
			return String(val).replace(/\d/g, function (d) {
				return persianDigits[parseInt(d, 10)] || d;
			});
		}

		function readMetaboxReferences() {
			var listEl = document.getElementById("surmag-references-list");
			if (!listEl) {
				return null;
			}
			var cards = listEl.querySelectorAll(".surmag-ref-card");
			var refs = [];
			for (var i = 0; i < cards.length; i++) {
				var card = cards[i];
				var titleInput = card.querySelector(".surmag-ref-title-input");
				var urlInput = card.querySelector(".surmag-ref-url-input");
				var noteInput = card.querySelector(".surmag-ref-note-input");
				var title = titleInput ? titleInput.value.trim() : "";
				var url = urlInput ? urlInput.value.trim() : "";
				var note = noteInput ? noteInput.value.trim() : "";
				refs.push({
					num: i + 1,
					label: title || url || note || "منبع بدون عنوان",
					note: note,
				});
			}
			return refs;
		}

		wp.richText.registerFormatType("surmag/citation-insert", {
			title: "ارجاع به منبع علمی",
			tagName: "span",
			className: "surmag-editor-cite-marker",
			edit: function (props) {
				var state = useState(false);
				var isOpen = state[0];
				var setIsOpen = state[1];

				var refs = readMetaboxReferences();
				if (refs === null) {
					return null;
				}

				return el(
					Fragment,
					null,
					el(RichTextToolbarButton, {
						icon: "book",
						title: "درج ارجاع به منبع علمی",
						onClick: function () {
							setIsOpen(!isOpen);
						},
						isActive: isOpen,
					}),
					isOpen
						? el(
							Popover,
							{
								placement: "bottom-start",
								onClose: function () { setIsOpen(false); },
								className: "surmag-citation-popover",
							},
							el(
								"div",
								{ style: { padding: "10px 12px", minWidth: "250px", maxWidth: "340px", direction: "rtl" } },
								el(
									"div",
									{ style: { fontWeight: 700, fontSize: "12.5px", marginBottom: "8px", color: "#172c35" } },
									"انتخاب منبع برای درج ارجاع:"
								),
								refs.length === 0
									? el(
										"div",
										null,
										el(
											"p",
											{ style: { fontSize: "12px", margin: "0 0 8px", color: "#50575e" } },
											"هنوز منبعی در متاباکس «مشخصات تحریریه سورمگ» ثبت نشده است."
										),
										el(
											Button,
											{
												variant: "secondary",
												isSmall: true,
												onClick: function () {
													setIsOpen(false);
													var sec = document.getElementById("surmag-references-section");
													if (sec && sec.scrollIntoView) {
														sec.scrollIntoView({ behavior: "smooth", block: "center" });
													}
												},
											},
											"رفتن به بخش منابع"
										)
									)
									: el(
										"div",
										{ style: { display: "flex", flexDirection: "column", gap: "5px", maxHeight: "240px", overflowY: "auto" } },
										refs.map(function (ref) {
											var shortLabel = ref.label.length > 52 ? ref.label.slice(0, 49) + "…" : ref.label;
											return el(
												Button,
												{
													key: ref.num,
													variant: "secondary",
													isSmall: true,
													style: { justifyContent: "flex-start", textAlign: "right", height: "auto", padding: "5px 8px", whiteSpace: "normal" },
													onClick: function () {
														props.onChange(wp.richText.insert(props.value, "[ref " + ref.num + "]"));
														setIsOpen(false);
													},
												},
												"[" + toFaDigits(ref.num) + "] " + shortLabel + (ref.note ? " (" + ref.note + ")" : "")
											);
										})
									)
							)
						)
						: null
				);
			},
		});
	}
})(window.wp);
