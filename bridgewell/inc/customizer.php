<?php
/**
 * Customizer: business details and About section, editable without code.
 *
 * @package Bridgewell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'bw_business',
			array(
				'title'    => __( 'Business details', 'bridgewell' ),
				'priority' => 30,
			)
		);

		$wp_customize->add_setting(
			'bw_email',
			array(
				'default'           => 'hello@bridgewelldigital.com',
				'sanitize_callback' => 'sanitize_email',
			)
		);
		$wp_customize->add_control(
			'bw_email',
			array(
				'label'   => __( 'Contact email', 'bridgewell' ),
				'section' => 'bw_business',
				'type'    => 'email',
			)
		);

		$wp_customize->add_setting(
			'bw_whatsapp',
			array(
				'default'           => '+880 1410 408542',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'bw_whatsapp',
			array(
				'label'       => __( 'WhatsApp number', 'bridgewell' ),
				'description' => __( 'Include the country code, for example +880 1410 408542.', 'bridgewell' ),
				'section'     => 'bw_business',
				'type'        => 'text',
			)
		);

		foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'x' => 'X (Twitter)' ) as $net => $net_label ) {
			$wp_customize->add_setting(
				'bw_social_' . $net,
				array(
					'default'           => bw_default_social( $net ),
					'sanitize_callback' => 'esc_url_raw',
				)
			);
			$wp_customize->add_control(
				'bw_social_' . $net,
				array(
					/* translators: %s: social network name */
					'label'       => sprintf( __( '%s page URL', 'bridgewell' ), $net_label ),
					'description' => __( 'Leave empty to hide the icon in the footer.', 'bridgewell' ),
					'section'     => 'bw_business',
					'type'        => 'url',
				)
			);
		}

		$wp_customize->add_setting(
			'bw_about_text',
			array(
				'default'           => bw_default_about_text(),
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			'bw_about_text',
			array(
				'label'   => __( 'About text (homepage)', 'bridgewell' ),
				'section' => 'bw_business',
				'type'    => 'textarea',
			)
		);

		$wp_customize->add_setting(
			'bw_about_photo',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'bw_about_photo',
				array(
					'label'     => __( 'About photo (you or the team)', 'bridgewell' ),
					'section'   => 'bw_business',
					'mime_type' => 'image',
				)
			)
		);
	}
);
