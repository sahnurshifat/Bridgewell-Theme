<?php
/**
 * Content for the six service pages. Prices are drafts: edit them here.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_service_content_raw( $slug ) {
	$all = array(
		'website-development'    => array(
			'headline' => 'A website built for your business, not borrowed from a template.',
			'intro'    => 'We write every page by hand, so it loads fast, works on every phone and is easy for you to edit later. You get a site that fits how you sell, with nothing extra slowing it down.',
			'price'    => '$450',
			'unit'     => '',
			'price_note' => 'for a five-page business site. Bigger sites and special features are quoted after a free chat.',
			'gets'     => array( 'Custom design for your brand, not a pre-made theme', 'Mobile-first pages that load quickly', 'A dashboard where you can edit text and images yourself', 'Contact form that sends leads straight to your inbox', 'Basic SEO setup: titles, descriptions and a sitemap', 'Security basics and a backup set up before launch', 'A short walkthrough so you know how to use it' ),
			'steps'    => array(
				array( 'Talk', 'A free call or WhatsApp chat about your business, your customers and what the site must do.' ),
				array( 'Plan', 'We send a clear page list, timeline and fixed price. Nothing starts until you agree.' ),
				array( 'Build', 'You see a working preview early and tell us what to change.' ),
				array( 'Launch', 'We test on real phones, go live and stay on hand for the first weeks.' ),
			),
			'faqs'     => array(
				array( 'How long does a website take?', 'Most five-page sites take two to three weeks once we have your text and images. We give you a firm date in the plan.' ),
				array( 'Will I be able to edit it myself?', 'Yes. We build it on WordPress, so you can change text, images and posts without writing code.' ),
				array( 'Do you write the text and find the photos?', 'We can help with both. Tell us in the quote form and we will price it separately.' ),
				array( 'Who owns the website?', 'You do. When the project is paid for, the files, the design and the content are yours.' ),
			),
		),
		'ui-ux-design'           => array(
			'headline' => 'Designs people understand in five seconds.',
			'intro'    => 'We shape how your website or app looks and how it works, so visitors find what they need and know what to do next. Good design is clear first and pretty second.',
			'price'    => '$300',
			'unit'     => '',
			'price_note' => 'for a landing page or a small set of screens. Larger products are quoted after a chat.',
			'gets'     => array( 'A simple map of pages and how people move between them', 'Wireframes you can react to before any colour is chosen', 'Finished designs for desktop and mobile', 'A small style guide with colours, fonts and buttons', 'Files handed over in Figma, ready for a developer', 'Two rounds of changes included' ),
			'steps'    => array(
				array( 'Understand', 'We learn who uses it and what they are trying to get done.' ),
				array( 'Sketch', 'Quick layouts so you can pick a direction cheaply.' ),
				array( 'Design', 'We turn the chosen direction into polished screens.' ),
				array( 'Hand over', 'You get the files and a short guide. We can also build it for you.' ),
			),
			'faqs'     => array(
				array( 'Do you only design, or build too?', 'Both. You can take the designs to your own developer, or we can turn them into a working website.' ),
				array( 'Can you redesign my existing site?', 'Yes. Send us the link and tell us what is not working, and we will suggest what to change first.' ),
				array( 'What do I get at the end?', 'Design files in Figma, exported images and a small style guide.' ),
			),
		),
		'business-portfolio'     => array(
			'headline' => 'One link that shows who you are and how to reach you.',
			'intro'    => 'A neat single page for your links, your best work and your contact details. It is perfect for an Instagram or WhatsApp bio, a business card or a freelancer profile, and it opens fast on any phone.',
			'price'    => '$120',
			'unit'     => '',
			'price_note' => 'for a one-page profile with your own domain setup help.',
			'gets'     => array( 'A clean one-page design in your brand colours', 'Buttons for WhatsApp, calls, email and social links', 'A section for your work, services or prices', 'Works well on phones and loads quickly', 'A QR code you can print on cards and posters', 'Help connecting your own web address' ),
			'steps'    => array(
				array( 'Send details', 'Your name, links, photos and a few lines about what you do.' ),
				array( 'Preview', 'We send a live preview within a few days.' ),
				array( 'Go live', 'After your changes we publish it and give you the QR code.' ),
			),
			'faqs'     => array(
				array( 'How is this different from a free link-in-bio tool?', 'It has your own web address and your own design, and it is not covered in someone else\'s ads or branding.' ),
				array( 'Can I update the links later?', 'Yes. We can set it up so you change them yourself, or send us the change and we do it.' ),
				array( 'Is this enough for a small business?', 'For many it is. If you later need more pages, we can grow it into a full website.' ),
			),
		),
		'seo'                    => array(
			'headline' => 'Be the business people find when they search.',
			'intro'    => 'We fix what stops Google from understanding your site and then help it show up for the searches your customers actually make. SEO takes time, so we tell you plainly what to expect and never promise a number one spot.',
			'price'    => '$150',
			'unit'     => '/month',
			'price_note' => 'for ongoing work on a small site. A one-time audit is also available.',
			'gets'     => array( 'A check of your site for technical problems', 'Research on what your customers search for', 'Better page titles, descriptions and headings', 'Google Search Console and Analytics set up', 'A plan for new pages and articles that fit those searches', 'A short plain-English report every month' ),
			'steps'    => array(
				array( 'Audit', 'We find what is holding the site back and list it by importance.' ),
				array( 'Fix', 'We start with the changes that matter most.' ),
				array( 'Grow', 'We add pages and content around real searches.' ),
				array( 'Report', 'Each month you see what changed and what comes next.' ),
			),
			'faqs'     => array(
				array( 'How long until I see results?', 'Usually a few months. It depends on your market and how new the site is. We will not promise a ranking.' ),
				array( 'Do you guarantee page one?', 'No honest SEO can. We promise careful work and clear reports.' ),
				array( 'Do I need a new website for SEO?', 'Not always. We check what you have first and tell you if it can be fixed.' ),
			),
		),
		'social-media-marketing' => array(
			'headline' => 'Posts that sound like you and keep showing up.',
			'intro'    => 'We plan, design and schedule your posts so your pages stay active without taking your time. The writing is simple and honest, made for real people and not for algorithms.',
			'price'    => '$200',
			'unit'     => '/month',
			'price_note' => 'for one platform with a regular posting plan. More platforms are quoted together.',
			'gets'     => array( 'A monthly content plan agreed with you', 'Designed posts in your brand colours', 'Captions written in your voice', 'Scheduling so posts go out on time', 'Page set-up and profile clean-up', 'A short monthly summary of what worked' ),
			'steps'    => array(
				array( 'Listen', 'We learn your business, your customers and your tone.' ),
				array( 'Plan', 'You approve a month of ideas before we make anything.' ),
				array( 'Post', 'We design, write and schedule the content.' ),
				array( 'Review', 'We look at what people liked and adjust the plan.' ),
			),
			'faqs'     => array(
				array( 'Which platforms do you work on?', 'Mainly Instagram, Facebook and LinkedIn. Tell us where your customers are.' ),
				array( 'Do you run paid ads?', 'We can set them up for you. The ad budget is paid separately to the platform.' ),
				array( 'Do I have to approve every post?', 'You approve the monthly plan. After that you can review posts or let us publish them.' ),
			),
		),
		'branding-design'        => array(
			'headline' => 'A look that makes you feel like one brand everywhere.',
			'intro'    => 'We design your logo, colours and fonts, then the everyday pieces that carry them: social graphics, cards and documents. The result is a brand that looks the same on a website, a phone screen and a piece of paper.',
			'price'    => '$180',
			'unit'     => '',
			'price_note' => 'for a logo with colours and fonts. Full brand kits are quoted after a chat.',
			'gets'     => array( 'A logo made for you, with a main and a compact version', 'Colour palette and font choices', 'Logo files for web and print', 'Social media profile and cover graphics', 'A one-page brand guide so everyone uses it the same way', 'Two rounds of changes included' ),
			'steps'    => array(
				array( 'Brief', 'We ask about your business, your customers and the feeling you want.' ),
				array( 'Concepts', 'You see a few directions and pick one.' ),
				array( 'Refine', 'We polish the chosen one with your feedback.' ),
				array( 'Deliver', 'You get every file and the brand guide.' ),
			),
			'faqs'     => array(
				array( 'Is the logo original?', 'Yes. Every logo is drawn for you from scratch. We never reuse existing logos or artwork.' ),
				array( 'What files will I receive?', 'Vector files, PNG and a version with a transparent background, plus the guide.' ),
				array( 'Can you update my existing logo?', 'Yes. Send it over and we will tell you whether to tidy it up or start again.' ),
			),
		),
	);
	return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
}

/**
 * Service copy with any price saved on Bridgewell > Pricing applied.
 */
function bw_service_content( $slug ) {
	$item = bw_service_content_raw( $slug );
	if ( ! $item ) {
		return null;
	}
	$prices = get_option( 'bw_prices', array() );
	if ( is_array( $prices ) && isset( $prices[ $slug ] ) && is_numeric( $prices[ $slug ] ) && $prices[ $slug ] > 0 ) {
		$item['price'] = '$' . (int) $prices[ $slug ];
	}
	return $item;
}
