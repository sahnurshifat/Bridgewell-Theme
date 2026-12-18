<?php
/**
 * Small animated drawings for each service page (inline SVG, CSS animated).
 * Palette: navy #051336, blue #1D5CFF, cyan #00D2FF, white.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bw_service_art( $slug ) {
	$a = array();

	// Website: a browser that builds itself line by line.
	$a['website-development'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A web page being built">
<rect x="40" y="30" width="400" height="280" rx="14" fill="#0b1f55" stroke="#1d5cff" stroke-width="2"/>
<path d="M40 70h400" stroke="#1d5cff" stroke-width="2"/><circle cx="64" cy="50" r="5" fill="#00d2ff"/><circle cx="82" cy="50" r="5" fill="#1d5cff"/><circle cx="100" cy="50" r="5" fill="#fff" opacity=".6"/>
<rect class="d d1" x="64" y="96" width="150" height="16" rx="4" fill="#fff"/>
<rect class="d d2" x="64" y="124" width="250" height="9" rx="4" fill="#9db7ff"/>
<rect class="d d3" x="64" y="142" width="210" height="9" rx="4" fill="#9db7ff"/>
<rect class="d d4" x="64" y="172" width="96" height="30" rx="15" fill="#00d2ff"/>
<rect class="d d5" x="64" y="222" width="104" height="66" rx="8" fill="#1d5cff"/>
<rect class="d d6" x="182" y="222" width="104" height="66" rx="8" fill="#1d5cff" opacity=".7"/>
<rect class="d d7" x="300" y="222" width="104" height="66" rx="8" fill="#1d5cff" opacity=".45"/>
<text class="code" x="330" y="108" font-family="monospace" font-size="22" fill="#00d2ff">&lt;/&gt;</text></svg>';

	// UI/UX: grey wireframe that fills with colour.
	$a['ui-ux-design'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A wireframe turning into a design">
<rect x="150" y="20" width="180" height="300" rx="24" fill="#0b1f55" stroke="#1d5cff" stroke-width="2"/>
<rect class="wf wf1" x="170" y="50" width="140" height="80" rx="10" fill="#27407f"/>
<rect class="wf wf2" x="170" y="146" width="140" height="12" rx="6" fill="#27407f"/>
<rect class="wf wf3" x="170" y="168" width="100" height="12" rx="6" fill="#27407f"/>
<rect class="wf wf4" x="170" y="200" width="64" height="64" rx="10" fill="#27407f"/>
<rect class="wf wf5" x="246" y="200" width="64" height="64" rx="10" fill="#27407f"/>
<rect class="wf wf6" x="170" y="278" width="140" height="22" rx="11" fill="#27407f"/>
<g stroke="#00d2ff" stroke-width="1.5" stroke-dasharray="4 5" fill="none"><path d="M60 50v270M420 50v270M20 100h440"/></g></svg>';

	// Link-in-bio: a phone with link buttons dropping in.
	$a['business-portfolio'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A phone showing a link page">
<rect x="165" y="14" width="150" height="312" rx="26" fill="#0b1f55" stroke="#1d5cff" stroke-width="2"/>
<circle cx="240" cy="66" r="22" fill="#00d2ff"/><rect x="204" y="98" width="72" height="8" rx="4" fill="#fff"/><rect x="214" y="114" width="52" height="6" rx="3" fill="#9db7ff"/>
<rect class="lk lk1" x="184" y="140" width="112" height="28" rx="14" fill="#1d5cff"/>
<rect class="lk lk2" x="184" y="178" width="112" height="28" rx="14" fill="#1d5cff"/>
<rect class="lk lk3" x="184" y="216" width="112" height="28" rx="14" fill="#1d5cff"/>
<rect class="lk lk4" x="184" y="254" width="112" height="28" rx="14" fill="#00d2ff"/></svg>';

	// SEO: a search box typing a query, with a result that rises.
	$a['seo'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A search being typed">
<rect x="50" y="40" width="380" height="48" rx="24" fill="#0b1f55" stroke="#1d5cff" stroke-width="2"/>
<circle cx="84" cy="64" r="10" fill="none" stroke="#00d2ff" stroke-width="3"/><path d="M92 72l8 8" stroke="#00d2ff" stroke-width="3" stroke-linecap="round"/>
<text x="116" y="71" font-family="Nunito Sans,Arial,sans-serif" font-size="20" fill="#fff"><tspan class="ty">your business near me</tspan></text>
<g class="res"><rect class="r r3" x="50" y="112" width="380" height="58" rx="12" fill="#0b1f55"/>
<rect class="r r2" x="50" y="182" width="380" height="58" rx="12" fill="#0b1f55"/>
<rect class="r r1" x="50" y="252" width="380" height="58" rx="12" fill="#1d5cff"/></g>
<g fill="#fff" opacity=".85"><rect class="r3t" x="68" y="130" width="150" height="9" rx="4"/><rect class="r2t" x="68" y="200" width="170" height="9" rx="4"/><rect class="r1t" x="68" y="270" width="200" height="9" rx="4"/></g></svg>';

	// Social: a content calendar that fills with posts.
	$a['social-media-marketing'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A month of posts being planned">
<rect x="40" y="30" width="400" height="280" rx="14" fill="#0b1f55" stroke="#1d5cff" stroke-width="2"/>
<g fill="#16306f"><rect x="60" y="56" width="68" height="56" rx="8"/><rect x="138" y="56" width="68" height="56" rx="8"/><rect x="216" y="56" width="68" height="56" rx="8"/><rect x="294" y="56" width="68" height="56" rx="8"/><rect x="372" y="56" width="48" height="56" rx="8"/>
<rect x="60" y="124" width="68" height="56" rx="8"/><rect x="138" y="124" width="68" height="56" rx="8"/><rect x="216" y="124" width="68" height="56" rx="8"/><rect x="294" y="124" width="68" height="56" rx="8"/><rect x="372" y="124" width="48" height="56" rx="8"/>
<rect x="60" y="192" width="68" height="56" rx="8"/><rect x="138" y="192" width="68" height="56" rx="8"/><rect x="216" y="192" width="68" height="56" rx="8"/><rect x="294" y="192" width="68" height="56" rx="8"/><rect x="372" y="192" width="48" height="56" rx="8"/></g>
<rect class="p p1" x="68" y="64" width="52" height="40" rx="6" fill="#1d5cff"/><rect class="p p2" x="224" y="64" width="52" height="40" rx="6" fill="#00d2ff"/>
<rect class="p p3" x="146" y="132" width="52" height="40" rx="6" fill="#fff"/><rect class="p p4" x="302" y="132" width="52" height="40" rx="6" fill="#1d5cff"/>
<rect class="p p5" x="68" y="200" width="52" height="40" rx="6" fill="#00d2ff"/><rect class="p p6" x="224" y="200" width="52" height="40" rx="6" fill="#fff"/><rect class="p p7" x="380" y="200" width="32" height="40" rx="6" fill="#1d5cff"/></svg>';

	// Branding: a construction grid, a B shape and the palette.
	$a['branding-design'] = '<svg viewBox="0 0 480 340" role="img" aria-label="A logo being constructed on a grid">
<g stroke="#27407f" stroke-width="1"><path d="M90 40v220M150 40v220M210 40v220M270 40v220M70 70h240M70 130h240M70 190h240M70 250h240"/></g>
<path class="draw" d="M120 70h90c34 0 52 18 52 40s-18 36-48 38c36 2 58 18 58 44s-22 48-62 48h-90z" fill="none" stroke="url(#bg)" stroke-width="12" stroke-linejoin="round"/>
<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1d5cff"/><stop offset="1" stop-color="#00d2ff"/></linearGradient></defs>
<g class="sw"><rect x="340" y="70" width="90" height="46" rx="8" fill="#051336" stroke="#1d5cff"/><rect x="340" y="128" width="90" height="46" rx="8" fill="#1d5cff"/><rect x="340" y="186" width="90" height="46" rx="8" fill="#00d2ff"/><rect x="340" y="244" width="90" height="46" rx="8" fill="#fff"/></g></svg>';

	return isset( $a[ $slug ] ) ? $a[ $slug ] : '';
}
