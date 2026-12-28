<?php
/**
 * Legal page text. Each section is array( heading, array of paragraphs or list items ).
 * A string is a paragraph, an array of strings is a bullet list.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_legal_updated() {
	return '21 December 2026';
}

function bw_legal_content( $slug ) {
	$email = bw_contact()['email'];
	$docs  = array(
		'privacy-policy'   => array(
			'title'    => 'Privacy Policy',
			'sections' => array(
				array( 'Who we are', array( 'Bridgewell Digital ("we", "us") is a digital studio based in Dhaka, Bangladesh. This policy explains what we collect through bridgewelldigital.com and what we do with it. You can reach us at ' . $email . '.' ) ),
				array( 'What we collect', array( 'When you use the quote form or contact form, you give us:', array( 'Your name and email address.', 'Your WhatsApp number, if you choose to add it.', 'The service and budget you pick, and the message you write.' ), 'We also save the page the form was sent from and the time it was sent. To stop spam we keep a temporary count of submissions per IP address. This is not stored with your message.' ) ),
				array( 'Why we use it', array( 'We use your details only to reply to you, prepare a quote and, if you hire us, deliver the work. We do not sell your information and we do not send marketing email unless you ask for it.' ) ),
				array( 'Where it is stored', array( 'Messages are saved in our website admin and sent to our business mailbox. The site is hosted by Hostinger and delivered through Cloudflare, which both process data on our behalf to run the site securely. Your details may therefore be handled on servers outside Bangladesh.' ) ),
				array( 'How long we keep it', array( 'We keep enquiries for as long as we need them to answer you and keep a record of our work together. You can ask us to delete your details at any time.' ) ),
				array( 'Your choices', array( 'You can ask to see, correct or delete the information we hold about you by emailing ' . $email . '. We will reply within a reasonable time.' ) ),
				array( 'Cookies', array( 'See our Cookie Policy for what the site stores in your browser.' ) ),
				array( 'Changes', array( 'If we change how we handle your information, we will update this page and the date at the top.' ) ),
			),
		),
		'terms-of-service' => array(
			'title'    => 'Terms of Service',
			'sections' => array(
				array( 'About these terms', array( 'These terms cover your use of bridgewelldigital.com. Work we do for you is covered by the quote or agreement we send you for that project, which sets the scope, price and schedule.' ) ),
				array( 'Using this website', array( 'You may browse the site and send us enquiries. Please do not misuse the forms, try to break the site or send spam.' ) ),
				array( 'Quotes and prices', array( 'Prices on the site are starting prices. The price for your project is the one in our written quote. Nothing starts until you accept it.' ) ),
				array( 'Payment', array( 'We accept payment through Wise, Payoneer and PayPal. Payment steps are agreed in the quote.' ) ),
				array( 'Ownership', array( 'Once a project is paid for in full, the final files, design and content we made for you belong to you. Third-party items, such as stock images, fonts or plugins, keep their own licences and we will tell you about them.' ) ),
				array( 'Our portfolio', array( 'Projects shown in our Portfolio are demo builds made to show how we work. They are not live client websites.' ) ),
				array( 'No guarantees on results', array( 'We do careful work, but we cannot promise particular rankings, traffic or sales, because these depend on many things outside our control.' ) ),
				array( 'Liability', array( 'We are not liable for indirect or consequential loss arising from use of this website. Nothing here limits rights you have under the law that cannot be limited.' ) ),
				array( 'Changes and contact', array( 'We may update these terms and will change the date above when we do. Questions: ' . $email . '.' ) ),
			),
		),
		'cookie-policy'    => array(
			'title'    => 'Cookie Policy',
			'sections' => array(
				array( 'What this site stores', array( 'We keep this to a minimum. At the moment the site uses only what it needs to work:', array( 'A short note in your browser session that remembers you have already seen the loading screen, so it does not repeat on every page.', 'A security token on our forms, which protects them from misuse.', 'Standard cookies set by WordPress if you log in. Visitors do not need to log in.' ) ) ),
				array( 'Third parties', array( 'Our hosting and security providers, Hostinger and Cloudflare, may set technical cookies or process requests to keep the site fast and safe. Social links take you to other sites that have their own policies.' ) ),
				array( 'Analytics and advertising', function_exists( 'bw_ga4_id' ) && bw_ga4_id() ? array( 'We use Google Analytics to count visits and see which pages are useful. It only runs if you press Accept in the cookie banner, and it sets cookies that start with _ga. You can change your choice at any time with Cookie settings in the footer. We do not run advertising cookies.' ) : array( 'We do not currently run advertising cookies. If we add analytics later, we will update this page and ask for your consent where the law requires it.' ) ),
				array( 'Your choices', array( 'You can clear or block cookies in your browser settings. The site still works, but the forms may need cookies enabled to send.' ) ),
				array( 'Contact', array( 'Questions about this policy: ' . $email . '.' ) ),
			),
		),
	);
	return isset( $docs[ $slug ] ) ? $docs[ $slug ] : null;
}
