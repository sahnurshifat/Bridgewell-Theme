<?php
/**
 * FAQ content. One place for the FAQ page and, later, the chatbot's pre-loaded answers.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_faq_groups() {
	return array(
		'Working with us' => array(
			array( 'Who will I be talking to?', 'The people who do the work. Bridgewell is a small studio in Dhaka, so there is no sales team in between.' ),
			array( 'Do you work with clients outside Bangladesh?', 'Yes. Most of our clients are international. We are on UTC+6 and answer by email and WhatsApp, so time zones are rarely a problem.' ),
			array( 'What language do you work in?', 'English, in plain words. We explain choices without jargon.' ),
			array( 'How do I start?', 'Fill in the quote form, which takes about two minutes. We reply with a clear plan and a price. Nothing starts until you agree.' ),
		),
		'Price and payment' => array(
			array( 'How much does it cost?', 'Our starting prices are on the Pricing page. Your exact price depends on what you need, and we confirm it in writing before we begin.' ),
			array( 'How do I pay?', 'We accept Wise, Payoneer and PayPal, so you can pay from almost anywhere. We agree the payment steps in the quote.' ),
			array( 'Are there hidden costs?', 'No. If something you ask for is outside the agreed work, we tell you the cost first and you decide.' ),
		),
		'The work' => array(
			array( 'How long does a project take?', 'A typical five-page website takes two to three weeks once we have your text and images. We give you a firm date in the plan.' ),
			array( 'Can I edit the website myself afterwards?', 'Yes. We build on WordPress, so you can change text, images and posts without writing code.' ),
			array( 'Who owns the finished work?', 'You do. Once the project is paid for, the files, design and content are yours.' ),
			array( 'Can you promise a number one ranking on Google?', 'No, and be careful of anyone who does. We do the technical and content work that helps, and we explain what we did and why.' ),
			array( 'Can I see examples?', 'Yes. Our Portfolio shows demo builds. They are sample projects made to show how we work and are not live client sites.' ),
		),
	);
}
