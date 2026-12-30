# Bridgewell Digital: handoff for any Claude session

Read this file first. It is the single source of truth. Update the "Status" and "Next" sections at the end of every work session and push.

## Project
Custom WordPress theme (hand-written PHP, no page builder, no jQuery) for bridgewelldigital.com. Hostinger Premium + Cloudflare. Zero budget: free tools only. Owner: Shanur Alam Shifat (Founder, Dhaka). He writes in Banglish (Bangla in Latin letters + English); reply the same way, keep answers short, save tokens.

## Rules the owner set
- No fake stats, fake client logos, fake reviews, or invented client names. All portfolio items are labelled "demo build".
- Design must feel human and unique, not typical AI: no eyebrow labels above headings, no single highlighted word in headlines, no generic card grids, no numbered markers unless it is a real sequence.
- Colours (official): Navy #051336, Royal Blue #1D5CFF, Electric Cyan #00D2FF, White. Fonts: Montserrat (headings), Nunito Sans (body), Caveat (handwriting accents). White background.
- Services (6): website-development, ui-ux-design, business-portfolio, seo, social-media-marketing, branding-design. International market, prices in USD ("starting from"); payments via Wise/Payoneer/PayPal.
- WhatsApp +880 1410 408542. Email hello@bridgewelldigital.com. Socials: instagram.com/bridgewell_digital, facebook.com/bridgewell.digital, x.com/Bridgewelldigi (X handle cannot change).
- Chatbot will be a pre-loaded FAQ (admin-editable), not live AI.
- Staging: staging.bridgewelldigital.com (password protected, noindex). Do not touch the live site until the owner says launch. Target launch: about 22 Dec 2026, but the owner accepts up to one month for quality.

## How we work
1. Owner uploads theme zip to staging (Appearance > Themes > Add New > Upload > Replace current).
2. Owner sends screenshots (desktop + phone) and notes.
3. Claude fixes, tests (render with Playwright at 1440, 768, 390 px; check no horizontal overflow), bumps version in `style.css` and `functions.php`, commits, pushes, and sends the zip.
Never reuse a CSS class name without grepping first (a `.flow` clash broke the mobile layout once).

## Code map (folder `bridgewell/`)
- `inc/config.php` services, contact info, social links. `inc/service-content.php` copy and DRAFT prices for the 6 service pages. `inc/service-art.php` animated drawing per service. `inc/projects.php` portfolio demo builds. `inc/brand-icons.php` hand-made icons. `inc/customizer.php` Customizer > Business details (email, WhatsApp, social URLs, About text and photo).
- `front-page.php` + `template-parts/home/*` homepage (hero video, accordion services, video-in-letters band, tools carousel, process, about, CTA).
- `page.php` shows a service page when the page slug matches a service. `page-services.php`, `page-pricing.php`, `page-portfolio.php` by slug.
- `assets/css/main.css` (single file), `assets/js/main.js` (menu, loader, accordion, carousel, portfolio stack).

## Status (update me)
Theme v0.19.1 (branded HTML thank-you email in inc/email.php with PNG assets in assets/img/email, plain-text twin; images load from the site URL so they do not show while the site is password-protected on staging). Before that v0.19.0 (automatic thank-you email to form senders, toggle + extra line in Site info; needs working mail/SMTP, NOT yet tested on real WP). Before that v0.18.3 (Trustpilot card redesigned to user mockup). Before that v0.18.2 (Trustpilot invitation strip on home, footer pill, sameAs schema, link editable in Site info; no rating shown because the profile has 0 reviews). Before that v0.18.1 (tools strip now logos via inc/tools.php, process line ends at dot 4, footer bridge + wordmark). Before that v0.18.0 (home redesign from user reference: 70/30 hero with vignette video, colourful animated services accordion, ribbon.webp band, dark process track (.trk), new founder photo + Let's build bridge drawing, CTA star; About photo upload in Bridgewell > Site info (bw_site about_photo); NOT yet tested on real WP). Before that v0.17.0 (inc/consent.php + assets/js/consent.js: cookie banner and GA4, inactive until BW_GA4_ID is defined in wp-config.php; GA loads only after Accept; footer Cookie settings link; cookie policy text switches; NOT yet tested on real WP). Before that v0.16.0 (inc/security.php: optional Turnstile via wp-config BW_TURNSTILE_SITE/SECRET, XML-RPC off, user enumeration blocked, safety headers; inc/seo.php: fallback description/canonical/OG/Organization schema, off when Rank Math or Yoast active; og-default.jpg; docs/SEO-AND-SECURITY.md; NOT yet tested on real WP). Before that v0.15.0 (homepage motion: hero word-rise under html.js-motion, portfolio pointer tilt, process lines draw via IntersectionObserver, optional project phone screenshot image_phone; .steps now shares .flow grid; NOT yet tested on real WP). Before that v0.14.0 (panel Portfolio manager: option bw_projects, inc/panel-projects.php; bw_projects() falls back to bw_projects_default(); NOT yet tested on real WP). Before that v0.13.0 (panel Posts: list, write/edit with WP TinyMCE editor via wp_editor on the front end (needs staging test), categories, featured image upload, SEO title/description meta in inc/panel-posts.php; NOT yet tested on real WP). Phase 2 remaining: Portfolio manager, roles. Before that v0.12.0 (Bridgewell panel at /panel/ : inc/panel.php + assets/css/panel.css + panel.js; page slug `panel`; Overview, Leads with status/notes, Pricing, Chatbot answers, Site info; Phase 2 TODO: Posts editor, Portfolio manager, media, roles). Before that v0.11.0 (blog: editorial list index.php, single.php with CTA + keep-reading + Article schema; starter posts in content/ as WXR import file). Before that v0.10.0 (adds "Bridgewell" admin menu: Site info, Pricing, Chatbot answers in inc/admin.php; options bw_site, bw_prices, bw_chat_answers, bw_chat_custom; chatbot reads merged KB from admin-ajax bw_kb; footer availability + live Dhaka time). Done: homepage, portfolio (6 demo builds), 6 service pages, Services overview, Pricing, About (founder photo assets/img/founder.webp), FAQ (inc/faq-content.php), Privacy/Terms/Cookie (inc/legal-content.php), 404, blog index, header/footer, loader, Get a Quote, Contact, Thank-you, Leads (CPT bw_lead; optional SMTP via wp-config BW_SMTP_*), Chatbot (template-parts/chat.php + assets/js/chat.js; answers ONLY from assets/data/chatbot-kb.json; blank answer = hand off to team; lead form posts bw_form=chat). To add an answer, edit the JSON (blank "answer" means "team confirms"). Pages needed in WP (slugs): get-a-quote, contact, thank-you, about, faq, privacy-policy, terms-of-service, cookie-policy.
Pages the owner must create in WP (slug matters): services, pricing, portfolio, and the 6 service slugs with Parent page = Services.

## Next (in this order unless the owner says otherwise)
1. Get a Quote as a step-by-step flow (What do you need > budget > details), with lead storage as a custom post type, email via SMTP, and WhatsApp option. Contact page.
2. About page (needs owner photo), FAQ page, legal pages (Privacy, Terms, Cookies), Thank You.
3. Portfolio: mouse tilt and desktop+phone pair. Homepage motion with GSAP (self-hosted, homepage only). Live Dhaka time and availability line.
4. Pre-loaded FAQ chatbot, SEO (Rank Math), security (Wordfence, Turnstile), speed, backups (UpdraftPlus), QA, launch. GA4 and Search Console only after launch.
Open ideas from references: ThreeUI 3D hero (one only, lazy, off on mobile), objection-handling FAQ, real PageSpeed scores shown only if true.
