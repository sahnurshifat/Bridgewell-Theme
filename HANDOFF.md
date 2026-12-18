# Bridgewell Digital – project handoff

Custom WordPress theme (no page builder, no jQuery) for bridgewelldigital.com. Hostinger Premium + Cloudflare, zero budget (free tools only).

## Decisions
- International market, USD pricing ("starting from"). Founder: Shanur Alam Shifat. WhatsApp +880 1410 408542. Email hello@bridgewelldigital.com.
- 6 services: Custom Website Development, UI/UX and Web Design, Business Portfolio and Link-in-Bio Pages, SEO, Social Media Marketing, Branding and Graphic Design.
- Mood: Human, Crafted, Clear. Headline: "Websites that work as hard as you do."
- No fake stats, no fake client logos or reviews. Social accounts, Trustpilot, GA4, Search Console only after launch.
- Palette: navy #011140, blue #0542D3, cyan #00D2FF, marigold #FFB020. Fonts: Montserrat, Nunito Sans, Caveat.
- FAQ chatbot is pre-loaded Q&A (admin-editable), not live AI.

## Status
- Theme v0.6.0 (brand palette #051336 / #1D5CFF / #00D2FF, animated per-service drawings in inc/service-art.php; Portfolio, 6 service pages via page.php + inc/service-content.php, Services overview, Pricing) in `bridgewell/` (homepage only: hero video, services, process, about, CTA, header/footer, 404, blog index).
- Staging: staging.bridgewelldigital.com (password protected, noindex).
- Next: inner pages (services x6, About, Pricing, Portfolio, FAQ, Contact, Get a Quote, legal, Thank You), CPTs, forms + lead storage + SMTP, chatbot, SEO/security, QA, launch (target Tue 22 Dec 2026).

## Install
Zip the `bridgewell` folder, then WP Admin > Appearance > Themes > Add New > Upload. Business details (email, WhatsApp, social URLs, About text and photo) are in Customizer > Business details.
