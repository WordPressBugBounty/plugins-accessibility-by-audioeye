<?php
/**
 * Shared helpers for AudioEye plugin configuration.
 *
 * @package Audioeye
 * @since 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the storefront script should load from wsv3cdn (vs legacy wsmcdn).
 *
 * WSV3 is the default for every install, whether or not a Site ID was already
 * stored before the preference existed. Only an explicitly saved preference of
 * false pins a site to the legacy host, so a site whose Content Security Policy
 * only allows audioeye.com can opt out while it updates script-src.
 *
 * @param array|null|false $config Value of the audioeye_config option.
 * @return bool
 */
function audioeye_effective_use_wsv3_cdn( $config ) {
	if ( ! is_array( $config ) ) {
		return true;
	}

	if ( array_key_exists( 'use_wsv3_cdn', $config ) ) {
		return (bool) $config['use_wsv3_cdn'];
	}

	return true;
}
