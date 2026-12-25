<?php
/**
 * Portfolio projects. All are demo builds; none is presented as client work.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_projects_default() {
	return array(
		array(
			'slug'  => 'workerdocs',
			'name'  => 'WorkerDocs',
			'kind'  => 'Offline-first phone app',
			'url'   => 'https://sahnurshifat.github.io/WorkerDocs/',
			'color' => '#123B91',
			'phone' => true,
			'text'  => 'A phone app where workers keep payslips, tax details, ID, qualifications and bank details in one place, then share them with a new employer in a few taps. It works offline and the data stays on the device.',
			'tech'  => 'HTML, CSS, JavaScript, installable web app',
		),
		array(
			'slug'  => 'jones-supplies',
			'name'  => 'Jones Supplies',
			'kind'  => 'Online shop',
			'url'   => 'https://sahnurshifat.github.io/JONESSUPPLIE/',
			'color' => '#1F5A3A',
			'text'  => 'Shop concept for plant-based cleaning, laundry and home fragrance products with UK delivery. Product categories, a simple buying process, reviews and an enquiry form for bulk orders.',
			'tech'  => 'HTML, CSS, JavaScript',
		),
		array(
			'slug'  => '247calls',
			'name'  => '247calls',
			'kind'  => 'Service website',
			'url'   => 'https://sahnurshifat.github.io/247CALLS/',
			'color' => '#6C5CE7',
			'text'  => 'Site for a 24/7 call-answering service. It explains how it works, shows four pricing packages, answers common questions and lets visitors estimate what missed calls cost them.',
			'tech'  => 'HTML, CSS, JavaScript, hero video',
		),
		array(
			'slug'  => 'workforge',
			'name'  => 'WORKFORGE',
			'kind'  => 'Recruitment website',
			'url'   => 'https://sahnurshifat.github.io/workforges/',
			'color' => '#FFD600',
			'text'  => 'A bold black-and-yellow site for UK industrial and engineering recruitment. Six sectors, example roles, a clear hiring process, FAQs and one form for people who want to hire or register.',
			'tech'  => 'HTML, CSS, JavaScript',
		),
		array(
			'slug'  => 'model-aviation-services',
			'name'  => 'Model Aviation Services',
			'kind'  => 'Bilingual recruitment website',
			'url'   => 'https://sahnurshifat.github.io/Model-Aviation-Services/',
			'color' => '#0F4C4A',
			'text'  => 'A manpower recruitment site in English and Bangla for people looking for work in Saudi Arabia. It lays out the five-step process, the services offered and easy WhatsApp and phone contact.',
			'tech'  => 'HTML, CSS, JavaScript',
		),
		array(
			'slug'  => 'productivityhub',
			'name'  => 'ProductivityHub',
			'kind'  => 'Web app',
			'url'   => 'https://sahnurshifat.github.io/ProductivityHub/',
			'color' => '#2563EB',
			'text'  => 'A personal productivity app with a landing page, dashboard, tasks, calendar, notes, plans and a profile page, written without a framework.',
			'tech'  => 'HTML, CSS, JavaScript',
		),
	);
}


/**
 * Projects shown on the Portfolio page: the list saved in the panel, or the built-in demo builds.
 * Each item gets 'img' (a ready image URL), 'demo' (bool) and 'phone' (bool).
 */
function bw_projects() {
	$saved = get_option( 'bw_projects', array() );
	$list  = ( is_array( $saved ) && $saved ) ? $saved : bw_projects_default();
	$out   = array();
	foreach ( $list as $p ) {
		if ( empty( $p['name'] ) || empty( $p['slug'] ) ) {
			continue;
		}
		$p = array_merge(
			array(
				'kind'  => '',
				'url'   => '',
				'color' => '#123B91',
				'phone' => false,
				'demo'  => true,
				'text'  => '',
				'tech'  => '',
				'image' => 0,
				'image_phone' => 0,
			),
			$p
		);
		$img = ! empty( $p['image'] ) ? wp_get_attachment_image_url( (int) $p['image'], 'large' ) : '';
		$p['img'] = $img ? $img : BW_URI . '/assets/img/work/' . $p['slug'] . '.webp';
		$ph       = ! empty( $p['image_phone'] ) ? wp_get_attachment_image_url( (int) $p['image_phone'], 'medium_large' ) : '';
		$p['img_phone'] = $ph ? $ph : '';
		$out[]    = $p;
	}
	return $out;
}
