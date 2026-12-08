<?php
/**
 * Shared "Script CDN (Advanced)" block (post-activation and active site views).
 *
 * @package    Audioeye
 * @subpackage Audioeye/admin/partials
 *
 * @var bool $use_wsv3_cdn Whether to load aem.js from wsv3cdn.audioeye-services.com.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

static $ae_cdn_panel_instance = 0;
$ae_cdn_panel_instance++;
$ae_cdn_checkbox_id = 'ae-use-wsv3-cdn-' . (string) $ae_cdn_panel_instance;

$ae_cdn_allowed_html = array(
	'code'   => array(),
	'strong' => array(),
);
?>

<div class="ae-cdn-section">
	<h2><?php esc_html_e( 'Script CDN (Advanced)', 'audioeye' ); ?></h2>
	<div class="ae-cdn-section__body">
		<p><?php echo wp_kses( __( '<strong>Script host:</strong> This plugin loads <code>aem.js</code> from <code>wsv3cdn.audioeye-services.com</code> by default.', 'audioeye' ), $ae_cdn_allowed_html ); ?></p>
		<p><?php echo wp_kses( __( 'If your site uses a Content Security Policy, it must allow <code>https://wsv3cdn.audioeye-services.com</code> in your <code>script-src</code> directive (and any other directives your policy requires for scripts). Otherwise the browser blocks <code>aem.js</code> and AudioEye will not load.', 'audioeye' ), $ae_cdn_allowed_html ); ?></p>
		<p><?php esc_html_e( 'If you need more time to update your policy, clear the checkbox below to keep loading from the legacy host, then re-enable it once the new host is allowed.', 'audioeye' ); ?></p>
		<form class="ae-cdn-form" method="post">
			<input type="hidden" name="action" value="audioeye_save_cdn" />
			<input type="hidden" name="use_wsv3_cdn" value="0" />
			<div class="ae-cdn-toggle-row">
				<input type="checkbox" id="<?php echo esc_attr( $ae_cdn_checkbox_id ); ?>" name="use_wsv3_cdn" value="1" <?php checked( $use_wsv3_cdn ); ?> />
				<label for="<?php echo esc_attr( $ae_cdn_checkbox_id ); ?>"><?php echo wp_kses( __( 'Load AudioEye JS script from <code>wsv3cdn.audioeye-services.com</code>', 'audioeye' ), $ae_cdn_allowed_html ); ?></label>
			</div>
			<div class="ae-cdn-form-actions">
				<button type="submit" class="ae-cdn-save-button"><?php esc_html_e( 'Save CDN preference', 'audioeye' ); ?></button>
				<span class="ae-cdn-saved" hidden aria-live="polite"><?php esc_html_e( 'Saved.', 'audioeye' ); ?></span>
			</div>
		</form>
	</div>
</div>
