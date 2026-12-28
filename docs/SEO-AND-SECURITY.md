# SEO and security setup (do on staging, repeat on live at launch)

## A. Cloudflare Turnstile (free, stops spam bots on quote, contact and login)
1. Cloudflare dashboard > Turnstile > Add widget. Name: Bridgewell. Domains: `bridgewelldigital.com` and `staging.bridgewelldigital.com`. Mode: Managed. Save.
2. Copy the Site key and Secret key.
3. Hostinger > File Manager > `public_html/wp-config.php` (staging: its own folder). Above the line `/* That's all, stop editing! */` add:
   ```php
   define( 'BW_TURNSTILE_SITE', 'PASTE_SITE_KEY' );
   define( 'BW_TURNSTILE_SECRET', 'PASTE_SECRET_KEY' );
   ```
4. Test: send the quote form (should still work), then wp-login (should still work). Keys stay only in wp-config.php. Never paste the secret in chat or in the theme.
Without keys nothing breaks: forms still use the honeypot, time trap and rate limit.

## B. Rank Math (plugins > add new > "Rank Math SEO" > Activate > setup wizard)
- Mode: Advanced. Skip the Content AI upsell. Business type: Small business/Agency. Name: Bridgewell Digital. Logo: logo-light. Social profile URLs: Instagram, Facebook, X.
- Sitemap: ON. Include Pages and Posts. Turn OFF: media attachments, authors, tags if unused.
- Titles & Meta > Global: separator `|`. Home title `Bridgewell Digital | Websites, SEO and Branding from Dhaka`.
- Titles & Meta > Posts: `%title% | Bridgewell Digital`. Turn OFF the Author archive and Date archives (set robots noindex).
- General Settings > Misc: remove category base off, 404 monitor off, redirections off (keeps the site light). Turn off "Link counter" if shown.
- Do NOT enable anything that adds heavy front-end scripts. The theme prints no duplicate tags once Rank Math is active (the theme's built-in fallback switches itself off).
- Per page, Rank Math > Edit snippet. Titles under 60 characters, descriptions 120 to 155:

| Page | Title | Description |
|---|---|---|
| Home | Bridgewell Digital: Websites, SEO and Branding | A Dhaka studio building fast, custom websites, brands and online growth for businesses worldwide. Plain English, fair prices. |
| Website Development | Custom Website Development | Bridgewell Digital | Fast, mobile-friendly websites built from scratch for your business. Clear scope and price before we start. |
| UI/UX Design | UI/UX and Web Design | Bridgewell Digital | Clear, good-looking designs that make it easy for visitors to get in touch or buy. |
| Business Portfolio | Business Portfolio and Link-in-Bio Pages | One neat page for your links, your work and your contact details. Quick to launch, easy to update. |
| SEO | SEO Services | Bridgewell Digital | Practical SEO: fix the basics, publish useful content, track what works. No ranking promises, just honest work. |
| Social Media | Social Media Marketing | Bridgewell Digital | Steady, on-brand posting and simple reporting to grow your audience. |
| Branding | Branding and Logo Design | Bridgewell Digital | A logo and brand kit you can use everywhere, from your website to your invoices. |
| Pricing | Pricing | Bridgewell Digital | Starting prices for every service. Final price confirmed in writing. |
| About | About Bridgewell Digital | A small Dhaka studio. You talk to the people doing the work. |
| Contact | Contact Bridgewell Digital | WhatsApp, email or the form. We reply in plain English. |

- Mark these pages **noindex**: Thank you, Panel (the theme already adds noindex for both; Rank Math will respect it).
- Do not use Rank Math "Schema" on the Panel. The home page gets Organization data from Rank Math. Do not add fake ratings or reviews anywhere.
- Submit the sitemap (`/sitemap_index.xml`) in Search Console only AFTER launch.

## C. Wordfence (free) and login safety
- Install Wordfence. Enter email for alerts. Firewall: Learning Mode for 7 days, then Enabled and Protecting.
- Login Security: enable 2FA for your admin user (authenticator app). Limit login attempts: lock out after 5 failures, 20 minutes. Do not tick "immediately block username admin" off; do rename the admin username to something not guessable.
- Scan once now, then weekly (default).
- Settings > All options > Brute force: "Prevent the use of passwords leaked in data breaches" ON. Disable "Check if the site is being Spamvertised" (not needed).
- Keep one admin account only. The theme already disables XML-RPC, user listing (`?author=1`, REST users, user sitemap), and shows the same message for wrong user or wrong password.

## D. Cloudflare settings (free plan)
- SSL/TLS: Full (strict). Always Use HTTPS ON. Min TLS 1.2. HSTS only after the site is stable.
- Security > Bots: Bot Fight Mode ON.
- Rules > Cache: bypass cache for `/panel/*`, `/wp-admin/*`, `/wp-login.php`, `/thank-you/*`, `/get-a-quote/*`, `/contact/*`, and for any request with the cookie `wordpress_logged_in`.
- Add a WAF rate rule (free): `/wp-login.php` and `/panel/` max 10 requests per minute per IP, action Block.

## E. Hostinger
- hPanel > Security: enable "Block unwanted bots" if available. Keep PHP 8.2 or newer. Turn on automatic backups (free weekly) in addition to UpdraftPlus.
