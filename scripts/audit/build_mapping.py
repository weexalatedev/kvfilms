#!/usr/bin/env python3
"""Build the Phase 0 Section-to-Field Mapping Table (Markdown + CSV) from one row list.

Usage: python3 scripts/audit/build_mapping.py
Writes docs/mapping-table.md and docs/mapping-table.csv. Defaults quote the clone;
full repeater content lives in docs/seed-content.json (see the "seed:" notes).
"""
import csv
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
COLS = ["Section ID", "Element", "Source", "Field name", "Field type", "Rendered by", "Default value from clone", "Notes"]

O, P, C, M, CORE, TAX = "Option", "SCF field (page)", "CPT", "Menu", "Core", "Taxonomy"
R = []


def row(*a):
    R.append(a)


# ---------------- GLOBAL ----------------
s = "GL-01 Header"
row(s, "Logo (desktop and mobile)", CORE, "custom_logo", "Core logo", "template-parts/header/nav.php", "/site/kv/kv-wordmark.svg (KV wordmark SVG)", "Needs Safe SVG; alt from site title. Fallback when unset: theme assets/images/brand/kv-monogram.svg (the clone's horse mark is another company's logo and is not shipped)")
row(s, "Primary menu (Work, Who We Are, News)", M, "menu location: primary", "WP menu", "template-parts/header/nav.php (custom walker)", "Work → /work, Who We Are → /why, News → /news", "Walker outputs nav_menu_item / nav_menu_link_label markup")
row(s, "Mobile menu (adds Contact Us)", M, "menu location: mobile", "WP menu", "template-parts/header/nav.php", "Work, Who We Are, News, Contact Us", "Item stagger 0.05s per item (JS)")
row(s, "Header CTA button", O, "opt_header_cta", "Link", "template-parts/header/nav.php", "Contact Us → /contact", "kvf_button(); character stagger added by main.js")
row(s, "Marquee text in mobile menu", O, "opt_header_marquee_text", "Text", "template-parts/header/nav.php", "ALWAYS IN PURSUIT //", "Desktop bar; repeated 4x by PHP for the loop")
row(s, "Social links in mobile menu", O, "opt_social (repeater: network, url)", "Repeater (Select, URL)", "template-parts/components/social-links.php", "Vimeo, Instagram, LinkedIn", "Shared with footer and contact; aria-label from network name")
row(s, "Skip link text", O, "opt_label_skip_link", "Text", "template-parts/header/nav.php", "Skip to main content", "Labels tab")
row(s, "Menu button labels (screen readers)", O, "opt_label_menu_open / opt_label_menu_close", "Text", "template-parts/header/nav.php", "Open Nav (clone) → Open menu / Close menu", "Labels tab; new in WordPress (the clone never changed the label)")

s = "GL-02 Page transition"
row(s, "Transition overlay", "Theme (no content)", "—", "—", "template-parts/global/transition.php", "Panel fades to #f3f4f6", "Decorative; colour from Global Color 'background-light'")

s = "GL-03 Loading screen (front page only)"
row(s, "Loader logos (15 animated marks)", O, "opt_loader_logos", "Gallery (SVG)", "template-parts/global/loader.php", "15 inline SVG logo variants", "Paragon-era artwork, see Risk R1: not shipped. Fallback when empty: KV wordmark, monogram and mark from the theme. Toggle opt_loader_enabled (True/False)")

s = "GL-04 Custom cursor"
row(s, "Floating cursor", "Theme (no content)", "—", "—", "template-parts/global/cursor.php", "Cursor follows mouse (lerp 0.15)", "Home, News, Contact; on by page setting kvf_page_cursor")
row(s, "Cursor label: read", O, "opt_label_cursor_read", "Text", "template-parts/global/cursor.php", "Read Me", "Labels tab")
row(s, "Cursor label: drag", O, "opt_label_cursor_drag", "Text", "template-parts/global/cursor.php", "Move Me", "Labels tab")

s = "GL-05 Footer"
row(s, "Footer menu (Work, Why KV, News)", M, "menu location: footer", "WP menu", "template-parts/footer/footer.php", "Work, Why KV, News", "Label 'Why KV' differs from header 'Who We Are' (Q12)")
row(s, "Footer social links", O, "opt_social", "Repeater", "template-parts/components/social-links.php", "Vimeo, Instagram, LinkedIn", "LinkedIn URL in clone is an authwall link (D4)")
row(s, "Footer heading", O, "opt_footer_heading", "Text", "template-parts/footer/footer.php", "Always in pursuit.", "")
row(s, "Footer subheading (2 lines)", O, "opt_footer_subheading", "Textarea (new lines → <br>)", "template-parts/footer/footer.php", "Built with care, / backed with craft", "")
row(s, "Footer CTA button", O, "opt_footer_cta", "Link", "template-parts/footer/footer.php", "Get In Touch → /contact", "")
row(s, "Newsletter heading", O, "opt_newsletter_heading", "Text", "template-parts/footer/newsletter.php", "Subscribe to our NEWSLETTER", "")
row(s, "Newsletter form", O, "opt_newsletter_form", "Post Object (wpcf7_contact_form)", "template-parts/footer/newsletter.php", "1 field: EMAIL (placeholder 'Subscribe'), label 'Email'", "Clone posts to a broken Mailchimp URL (D5); provider is Q6")
row(s, "Newsletter success / error", "CF7 form messages", "mail_sent_ok / validation_error", "CF7 setting", "CF7", "Thank you! Your submission has been received! / Oops! Something went wrong while submitting the form.", "")
row(s, "Copyright line", O, "opt_footer_copyright", "Text with {year} token", "template-parts/footer/footer.php", "{year} KV Films", "Clone hardcodes 2025")
row(s, "Rights line", O, "opt_footer_rights", "Text", "template-parts/footer/footer.php", "All Rights Reserved", "")
row(s, "Footer wordmark", O, "opt_wordmark", "Image (SVG)", "template-parts/footer/footer.php", "Paragon wordmark SVG (1344×484)", "Not shipped (another company's mark). Fallback: theme assets/images/brand/kv-wordmark.svg")
row(s, "Legal menu", M, "menu location: legal", "WP menu", "template-parts/footer/footer.php", "(none in clone)", "Privacy and terms links, Phase 11")

s = "GL-06 Illustration band"
row(s, "Decorative SVG band", "Theme (no content)", "—", "—", "Widget kvf-illustration-band", "Inline SVG 1329×247", "Reused on Home and Who We Are; theme variant control (invert/light)")

s = "GL-07 Page settings"
row(s, "Page colour theme", P, "kvf_page_theme", "Select (invert, light)", "body_class filter", "Home/Work/Why: invert; News/Contact: light", "All page field groups include this")
row(s, "Main variant", P, "kvf_page_main_variant", "Select (default, secondary)", "kvf_main_class()", "Who We Are: secondary (main.page_main.is-secondary)", "")
row(s, "Custom cursor on/off", P, "kvf_page_cursor", "True/False", "header.php, enqueue.php", "Home, News, Contact: on", "")
row(s, "Other UI labels (WordPress-only screens)", O, "opt_label_all_news / _404_heading / _404_text / _back_home / _no_posts / _no_results / _search_placeholder / _search_submit", "Text", "single.php, 404.php, searchform.php, content/none.php", "All News / Page not found / … / Search", "No clone equivalent; translatable defaults in the theme, override in Labels tab")

# ---------------- HOME ----------------
s = "HOME-01 Hero"
row(s, "Heading", P, "home_hero_heading", "Text", "kvf-home-hero", "Always In PURSUIT", "Page H1")
row(s, "Button", P, "home_hero_button", "Link", "kvf-home-hero", "SEE OUR WORK → /work", "")
row(s, "Background video", P, "home_hero_video", "File (mp4) + URL fallback", "kvf-home-hero", "Vimeo progressive mp4 1122238458 (1080p)", "Signed Vimeo URL (R2). Poster: home_hero_poster (Image)")
row(s, "Wordmark", O, "opt_wordmark", "Image (SVG)", "kvf-home-hero", "/site/kv/kv-wordmark.svg", "Also used on Who We Are panel 01")

s = "HOME-02 Services"
row(s, "Heading", P, "home_services_heading", "Text", "kvf-services-accordion", "What We Do", "")
row(s, "Intro lead (bold)", P, "home_services_lead", "Text", "kvf-services-accordion", "KV Films is a production partner driven by pursuit.", "")
row(s, "Intro text", P, "home_services_text", "Textarea", "kvf-services-accordion", "To us, that’s simple: grow every day, put people first…", "seed: HOME-02 Services.intro_text")
row(s, "Service cards", P, "home_services_cards", "Repeater (max 3)", "kvf-services-accordion", "Creative / Production / Post", "First card opens at 'top 60%' scroll")
row(s, "  ↳ title", P, "title", "Text", "kvf-services-accordion", "Creative", "Repeated 11x in markup for the marquee; PHP repeats it")
row(s, "  ↳ text", P, "text", "Textarea", "kvf-services-accordion", "Ideas worth chasing start here…", "")
row(s, "  ↳ items", P, "items (repeater: label)", "Repeater", "kvf-services-accordion", "Campaign Development, Content Strategy, Story Ideation", "Production: 3 items; Post: 4 items")
row(s, "  ↳ image", P, "image", "Image (ID)", "kvf-services-accordion", "Creative.webp / Production.webp / Post.webp", "Alt from Media Library")

s = "HOME-03 Featured work"
row(s, "Heading", P, "home_featured_heading", "Text", "kvf-featured-work", "BUILT FOR THE CHASE", "")
row(s, "Subheading", P, "home_featured_subheading", "Text", "kvf-featured-work", "A few projects that make us proud.", "")
row(s, "Eyebrow", P, "home_featured_eyebrow", "Text", "kvf-featured-work", "FEATURED WORK", "")
row(s, "Project cards (5)", C, "project (query: project_featured = true, menu_order)", "WP_Query", "kvf-featured-work → template-parts/cards/project-card.php", "Always in Pursuit, Cable Mayhem, DP & AC, Goats, Hole 9", "Widget controls: count (5), order. Card fields below in PROJECT rows")
row(s, "Button", P, "home_featured_button", "Link", "kvf-featured-work", "View All Works → /work", "")

s = "HOME-04 Illustration"
row(s, "Decorative band", "Theme (no content)", "—", "—", "kvf-illustration-band", "see GL-06", "")

s = "HOME-05 Pillars"
row(s, "Heading", P, "home_pillars_heading", "Text", "kvf-pillars", "ALWAYS IN PURSUIT", "")
row(s, "Subheading", P, "home_pillars_subheading", "Text", "kvf-pillars", "Pursuit isn’t a mantra, it’s a practice", "")
row(s, "Pillar cards", P, "home_pillars_cards (repeater: title, text)", "Repeater (max 3)", "kvf-pillars → template-parts/cards/pillar-card.php", "People First / BUILD TO ENDURE / DRIVE FORWARD", "seed: HOME-05 Pillars.cards")
row(s, "Button", P, "home_pillars_button", "Link", "kvf-pillars", "Hear Our Heart → /why", "")

s = "HOME-06 Gallery"
row(s, "Heading", P, "home_gallery_heading", "Text", "kvf-gallery-parallax", "Fuel For Tomorrow's Brands", "")
row(s, "Images (15)", P, "home_gallery_images", "Gallery (IDs)", "kvf-gallery-parallax", "15 portrait stills 1008×1251 (Always-in-Pursuit … Work-Worth-Doing)", "Parallax -30/-50/-70% by column. Alt texts are long boilerplate; propose short alts (Q13)")

s = "HOME-07 News"
row(s, "Heading", P, "home_news_heading", "Text", "kvf-news-latest", "STUDIO UPDATES", "")
row(s, "Button", P, "home_news_button", "Link", "kvf-news-latest", "View All → /news", "")
row(s, "News cards (3)", C, "post (latest 3)", "WP_Query", "kvf-news-latest → template-parts/cards/news-card.php", "Work Worth Doing; Merch Drop: Pursuit; On Set: Hole 9", "Date, title, 'Written by', byline, featured image")

s = "HOME-08 Testimonials"
row(s, "Heading", P, "home_testimonials_heading", "Text", "kvf-testimonials-slider", "Testimonials", "")
row(s, "Testimonial cards (7)", C, "testimonial (menu_order)", "WP_Query", "kvf-testimonials-slider", "7 quotes (Brand Partner … Creative Partner)", "Real third-party names quoted about another studio (R1). Slider: Draggable + autoplay")

s = "HOME-09 CTA"
row(s, "Heading", P, "home_cta_heading", "Text", "kvf-sticker-cta", "Got Something Worth Chasing?", "")
row(s, "Button", P, "home_cta_button", "Link", "kvf-sticker-cta", "Drop Us A Line → /contact", "")
row(s, "Draggable stickers (5)", P, "home_cta_stickers", "Gallery (IDs)", "kvf-sticker-cta", "home-cta_sticky-card-01 … 05", "Sticker art is Paragon-era (R1)")

# ---------------- WORK ----------------
s = "WORK-01 Hero"
row(s, "Featured project tabs (3)", C, "project (query: project_work_hero = true)", "WP_Query", "kvf-work-hero", "Always in Pursuit [1], Cable Mayhem [2], DP & AC [3]", "Title is H1 in clone (3 H1s, see 0.10); number from loop index")
row(s, "Background video per tab", C, "project_preview_video (1080p)", "File / URL", "kvf-work-hero", "Vimeo progressive mp4 1116435923, 1116435988, 1122248725", "Playbar duration = video length")

s = "WORK-02 List"
row(s, "Heading", P, "work_list_heading", "Text", "kvf-work-list", "Work BUILT ON trust", "")
row(s, "View toggle labels", O, "opt_label_index / opt_label_grid", "Text", "kvf-work-list", "Index / Grid", "Labels tab")
row(s, "Project rows / cards (8)", C, "project (all, menu_order)", "WP_Query", "kvf-work-list → project-row.php + project-card.php", "8 projects (seed: WORK-02 List)", "Index and grid in the clone disagree on formats (D7)")
row(s, "'View Project' label", O, "opt_label_view_project", "Text", "kvf-work-list", "View Project", "")
row(s, "'Format:' / 'Director:' labels", O, "opt_label_format / opt_label_director", "Text", "project-card.php", "Format: / Director:", "")

s = "WORK-03 CTA"
row(s, "Heading", P, "work_cta_heading", "Text", "kvf-cta-banner", "Looking for something specific?", "")
row(s, "Text", P, "work_cta_text", "Textarea", "kvf-cta-banner", "Tell us what you’re chasing. We’ll send you a relevant reel.", "")
row(s, "Button", P, "work_cta_button", "Link", "kvf-cta-banner", "Drop Us A Line → /contact", "")
row(s, "Image", P, "work_cta_image", "Image (ID)", "kvf-cta-banner", "work-cta-image.avif", "")

# ---------------- PROJECT CPT ----------------
s = "PROJECT (CPT fields)"
row(s, "Title", C, "post_title", "Core", "all project cards, single-project.php", "Always in Pursuit …", "")
row(s, "Slug", C, "post_name", "Core", "/work/{slug}", "always-in-pursuit …", "Matches current Next.js routes")
row(s, "Category (Format)", TAX, "project_category", "Taxonomy", "cards, filter, single", "Commercial, Branded Film, Branded Content, Campaign, Documentary, Behind the Scenes", "From kvfilms/lib/data.ts CATEGORIES")
row(s, "Card format label", C, "project_format_label", "Text (optional)", "project-card.php", "Formula 4 x KartChaser", "Overrides the category on cards when set")
row(s, "Director", C, "project_director", "Text", "cards, single", "Jack Linderman / KV Films", "")
row(s, "Client", C, "project_client", "Text", "single", "(empty)", "")
row(s, "Year", C, "project_year", "Text", "single", "(empty)", "")
row(s, "Synopsis", C, "post_excerpt", "Core excerpt", "work index row, single", "A brand film built on the pursuit of craft…", "")
row(s, "Card still (landscape)", C, "_thumbnail_id", "Featured image", "project-card.php, single hero", "kart-to-car_1.3.10.webp …", "")
row(s, "Portrait still", C, "project_portrait", "Image (ID)", "optional", "Always-in-Pursuit.avif (1008×1251)", "Only if the gallery should come from projects (Q14)")
row(s, "Preview video (hover / hero)", C, "project_preview_video", "File (mp4) or URL", "cards, kvf-work-hero", "Vimeo progressive mp4 (720p / 1080p)", "")
row(s, "Film embed", C, "project_film", "oEmbed", "single-project.php", "(empty)", "Vimeo / YouTube")
row(s, "Credits", C, "project_credits (label, value)", "Repeater", "single-project.php", "(empty) → falls back to Format/Director/Client/Year", "Same rule as current Next.js page")
row(s, "Gallery", C, "project_gallery", "Gallery (IDs)", "single-project.php", "(empty)", "")
row(s, "Featured on Home", C, "project_featured", "True/False", "kvf-featured-work", "true for 5", "")
row(s, "In Work hero", C, "project_work_hero", "True/False", "kvf-work-hero", "true for 3", "")
row(s, "Single labels", O, "opt_label_all_work / _synopsis / _credits / _next_project", "Text", "single-project.php", "← All Work / Synopsis / Credits / Next Project", "Labels tab")
row(s, "Detail labels", O, "opt_label_format / _director / _client / _year", "Text", "single-project.php", "Format / Director / Client / Year", "Labels tab")

# ---------------- WHO WE ARE ----------------
s = "WHY-01 Hero"
row(s, "Heading", P, "why_hero_heading", "Text", "kvf-about-hero", "Always In Pursuit.", "Page H1")
row(s, "Paragraph", P, "why_hero_text", "Textarea", "kvf-about-hero", "KV Films brings together talent, ideas, and opportunity…", "")
row(s, "Cursor-trail images (8)", P, "why_hero_trail_images", "Gallery (IDs)", "kvf-about-hero", "about-hero-image-01…04, DSC05689, kv-sticker.svg, kv-mark.svg, _MG_0708-copy", "Image trail on mouse move")

s = "WHY-02 Statement"
row(s, "Statement lines (5)", P, "why_statement_lines (repeater: line)", "Repeater", "kvf-statement", "Always chase better. / Say it straight. / Own the process. / Invest in relationships. / Check the ego at the door.", "Scroll-scrubbed highlight (SplitText lines 0.4 → 1)")
row(s, "Image", P, "why_statement_image", "Image (ID)", "kvf-statement", "contact-marquee-image-03.avif", "")

s = "WHY-03 Gallery"
row(s, "Two images", P, "why_gallery_images", "Gallery (max 2)", "kvf-image-pair", "5Q2A9740-Keri-Meal.avif, DSCF1708.avif", "")

s = "WHY-04 Reasons"
row(s, "Heading", P, "why_reasons_heading", "Text", "kvf-reasons", "Our Mommas Raised Us Right.", "H1 in clone → H2 proposed (0.10)")
row(s, "Subheading", P, "why_reasons_subheading", "Text", "kvf-reasons", "We were taught the work matters, but how you show up matters more.", "")
row(s, "Reason cards (4)", P, "why_reasons_cards (repeater: title, text)", "Repeater", "kvf-reasons → pillar-card.php", "Do the job with care. / Treat people with respect. / Protect the creative. / Leave ego at the door.", "Numbers 01–04 from row index")

s = "WHY-05 Illustration"
row(s, "Decorative band", "Theme (no content)", "—", "—", "kvf-illustration-band", "see GL-06", "")

s = "WHY-06 Philosophy (horizontal scroll)"
row(s, "Progress label", "Theme (no content)", "—", "—", "kvf-philosophy-scroll", "00 %", "Number driven by scroll progress")
row(s, "Panel 01 heading / subheading / image", P, "why_p1_heading, why_p1_subheading, why_p1_image", "Text, Text, Image", "kvf-philosophy-scroll", "The KV Films Philosophy / We’re built around one idea: the right partnership creates better work. / philosophy-image.avif", "Wordmark from opt_wordmark")
row(s, "Panel 02 heading (3 parts) / images", P, "why_p2_heading_before, why_p2_heading_highlight, why_p2_heading_after, why_p2_images", "Text ×3, Gallery (max 3)", "kvf-philosophy-scroll", "We exist at the intersection of / brands, agencies, and directors / building partnerships where trust and creative clarity drive everything forward. / creative-drive-image-01…03", "")
row(s, "Panel 03 two statements / image", P, "why_p3_line_1, why_p3_line_2, why_p3_image", "Text, Textarea, Image", "kvf-philosophy-scroll", "We believe in doing the work with integrity, not ego. / We believe creativity has weight… / about-sequence-img-02", "")
row(s, "Panel 04 title (2 words) / image", P, "why_p4_title_1, why_p4_title_2, why_p4_image", "Text, Text, Image", "kvf-philosophy-scroll", "How We / Work / about-sequence-img-01", "Words fade in one after the other")
row(s, "Panel 05 card / images", P, "why_p5_title, why_p5_text, why_p5_extra (Textarea), why_p5_images", "Text, Textarea, Textarea, Gallery (max 2)", "kvf-philosophy-scroll", "Creative Partnership / We help define and develop ideas… / Sometimes we originate the concept. Sometimes we elevate it. Always, we protect it. / about-sequence-img-03, -04", "")
row(s, "Panel 06 card / image", P, "why_p6_title, why_p6_text, why_p6_image", "Text, Textarea, Image", "kvf-philosophy-scroll", "Production Excellence / We bring clarity and control… / about-sequence-img-05", "")
row(s, "Panel 07 card / images", P, "why_p7_title, why_p7_text, why_p7_images", "Text, Textarea, Gallery (max 2)", "kvf-philosophy-scroll", "Post Integrity / We finish with care… / about-sequence-img-06, -07", "")
row(s, "Panel 08 heading / video", P, "why_p8_heading, why_p8_video", "Text, File/URL", "kvf-philosophy-scroll", "Our Point Of View / Vimeo progressive mp4 1116435830", "")
row(s, "Panel 09 lines / images", P, "why_p9_lines (repeater: line), why_p9_images", "Repeater (max 3), Gallery (max 3)", "kvf-philosophy-scroll", "We don’t see creative, production, and post as separate phases… (3 lines) / vision-image-01, Crew-Teddy, a.avif", "")
row(s, "Panel 10 CTA heading / button / video", P, "why_p10_heading, why_p10_button, why_p10_video", "Text, Link, File/URL", "kvf-philosophy-scroll", "Always in pursuit / Contact Us → /contact / Vimeo 1122238458", "")

# ---------------- NEWS ----------------
s = "NEWS-01 Hero"
row(s, "Heading", P, "news_hero_heading (on the Posts page)", "Text", "home.php → template-parts/news/hero.php", "Latest", "Count '( n )' computed in PHP from found_posts (no JS)")

s = "NEWS-02 List"
row(s, "News cards (4)", CORE, "post", "Main query", "home.php → news-card.php", "Work Worth Doing; Merch Drop: Pursuit; KV Films Steps Into Its Future; On Set: Hole 9", "Clone links every card to /news (no single page) → Q9")
row(s, "  ↳ date", CORE, "post_date", "Core", "news-card.php", "Jan 29, 2026 …", "Format 'M j, Y'")
row(s, "  ↳ byline", C, "news_byline", "Text (default 'KV FILMS')", "news-card.php", "Jack Linderman / KV FILMS", "Not a WP user, so a field")
row(s, "  ↳ image", CORE, "_thumbnail_id", "Featured image", "news-card.php", "_MG_0708-copy.jpg, banner-2_1.2.1.jpg, image4.avif, DSC08143-Cade-Chudy.avif", "")
row(s, "  ↳ author logo", O, "opt_news_author_logo", "Image (ID)", "news-card.php", "home-cta_sticky-card-03-(1).avif", "Same badge on every card")
row(s, "'Written by' label", O, "opt_label_written_by", "Text", "news-card.php", "Written by", "")

# ---------------- CONTACT ----------------
s = "CON-01 Hero"
row(s, "Heading", P, "contact_hero_heading", "Text", "kvf-contact-hero", "In pursuit together", "Page H1")
row(s, "Eyebrow", P, "contact_hero_eyebrow", "Text", "kvf-contact-hero", "Contact us", "")
row(s, "Intro", P, "contact_hero_text", "Textarea", "kvf-contact-hero", "Got something on the starting line? Let’s move it to the finish.", "")
row(s, "General inquiries label", P, "contact_general_label", "Text", "kvf-contact-hero", "General inquiries:", "")
row(s, "General email", O, "opt_email", "Email", "kvf-contact-hero", "hello@kvfilms.in", "")

s = "CON-02 Directory"
row(s, "People (4)", C, "team_member (menu_order)", "WP_Query", "kvf-team-directory", "EP | Founder – Jack Linderman; Head of Production | Partner – Jacob Nobbe; CFO | Partner – Brian Vaughan; PR – Public Relations", "Names are Paragon Productions staff (R1)")
row(s, "  ↳ role", C, "team_role", "Text", "kvf-team-directory", "EP | Founder", "")
row(s, "  ↳ email", C, "team_email", "Email", "kvf-team-directory", "kv@kvfilms.in, production@kvfilms.in, (none), pr@kvfilms.in", "Clone has '#' for Brian Vaughan (D6)")
row(s, "  ↳ photo (cursor follower)", C, "_thumbnail_id", "Featured image", "kvf-team-directory", "Jack-Linderman.webp, Jacob-Nobbe.avif, Jack-Linderman.webp ×2", "Two entries reuse Jack's photo (D6)")
row(s, "Social links", O, "opt_social", "Repeater", "social-links.php", "Vimeo, Instagram, LinkedIn", "")

s = "CON-03 Marquee"
row(s, "Marquee images", P, "contact_marquee_images", "Gallery (IDs)", "kvf-marquee-gallery", "contact-marquee-image-04, -02, why-kv-image-(2), Set-Vibes", "Clone repeats the set 3× for the loop; PHP repeats it")

# ---------------- OPTIONS (not tied to a section) ----------------
s = "OPT Site Settings"
row(s, "Location", O, "opt_location", "Text", "schema, footer (if added)", "Vapi, Gujarat, India", "From kvfilms/lib/data.ts")
row(s, "Phone / WhatsApp", O, "opt_phone, opt_whatsapp", "Text", "—", "(none in clone)", "Kept for schema; Q7")
row(s, "Site title / tagline", CORE, "blogname / blogdescription", "Core", "<title>, schema", "KV Films / Cinematic production studio based in Vapi, Gujarat.", "")
row(s, "Site icon", CORE, "site_icon", "Core", "wp_head", "/site/kv/kv-logo.svg (+ kv-logo-white.png apple-touch)", "Needs a 512px PNG")
row(s, "Analytics IDs", O, "opt_ga4_id, opt_meta_pixel_id, opt_gsc_verification", "Text", "inc/seo.php", "(none)", "Integrations tab")
row(s, "Per-page SEO title / description", "SEO plugin", "rank_math_title / rank_math_description", "SEO plugin meta", "SEO plugin", "From app/*/layout.tsx metadata", "e.g. 'KV FILMS | Creative Production Studio'")


def main():
    with (ROOT / "docs/mapping-table.csv").open("w", newline="", encoding="utf-8") as f:
        w = csv.writer(f)
        w.writerow(COLS)
        w.writerows(R)
    esc = lambda v: str(v).replace("|", "\\|")
    lines = [
        "# KV Films: Section-to-Field Mapping Table (Phase 0)",
        "",
        "Generated by `scripts/audit/build_mapping.py`; a CSV copy sits next to this file.",
        "Full repeater content (every quote, card and image) is in `docs/seed-content.json`, extracted from the clone by `scripts/audit/extract_clone.py`.",
        "",
        "Prefixes: page fields by area (`home_`, `work_`, `why_`, `news_`, `contact_`), options `opt_`, CPT fields `project_`, `team_`, `testimonial_`. Widgets are `kvf-*` (prefix `kvf` is a proposal, see Q1).",
        "",
        f"Rows: {len(R)}",
        "",
        "| " + " | ".join(COLS) + " |",
        "|" + "---|" * len(COLS),
    ]
    lines += ["| " + " | ".join(esc(c) for c in r) + " |" for r in R]
    (ROOT / "docs/mapping-table.md").write_text("\n".join(lines) + "\n", encoding="utf-8")
    print(f"{len(R)} rows written")


if __name__ == "__main__":
    main()
