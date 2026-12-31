<?php
/**
 * Rewrites hardcoded localhost site URLs in rendered frontend HTML/JSON
 * to match the active HTTP_HOST (e.g. LAN IP access over Wi-Fi).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || empty( $_SERVER['HTTP_HOST'] ) ) {
			return;
		}
		$host = preg_replace( '/[^a-zA-Z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] );
		if ( '' === $host || 'localhost' === $host ) {
			return;
		}
		$scheme      = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
		$target      = $scheme . '://' . $host . '/okwood';
		$target_json = str_replace( '/', '\\/', $target );

		ob_start(
			function ( $buffer ) use ( $target, $target_json ) {
				return str_replace(
					array( 'http://localhost/okwood', 'http:\\/\\/localhost\\/okwood' ),
					array( $target, $target_json ),
					$buffer
				);
			}
		);
	},
	0
);
