<?php
/**
 * Priority hooks for rare occasions when plugins do not respect loading order.
 *
 * @package air-helper
 */

/**
 * Force Mailgun tracking options to disabled.
 *
 * Turn off by using `remove_filter( 'option_mailgun', 'air_helper_disable_mailgun_tracking' )`
 *
 * @since 2.15.0
 */
add_filter( 'option_mailgun', 'air_helper_disable_mailgun_tracking' );
function air_helper_disable_mailgun_tracking( $option ) {
  $option['track-clicks'] = 'no';
  $option['track-opens'] = '0';

  return $option;
} // end air_helper_disable_mailgun_tracking

/**
 * Disable Mailgun tracking option selects in admin page, as we force those options always to be disabled.
 *
 * Turn off by using `remove_action( 'admin_footer-settings_page_mailgun', 'air_helper_disable_mailgun_tracking_settings' )`
 *
 * @since 2.15.0
 */
add_action( 'admin_footer-settings_page_mailgun', 'air_helper_disable_mailgun_tracking_settings' );
function air_helper_disable_mailgun_tracking_settings() { // phpcs:ignore Squiz.Functions.MultiLineFunctionDeclaration.ContentAfterBrace?>
  <script type="text/javascript">
    document.querySelector('select[name="mailgun[track-clicks]"]').disabled = true;
    document.querySelector('select[name="mailgun[track-opens]"]').disabled = true;
  </script>
<?php } // end air_helper_disable_mailgun_tracking_settings

/**
 * Disable the WordPress 7.2 random content redirect, such as /random/ and ?random.
 *
 * Turn back on by using `remove_filter( 'wp_enable_random_content_redirect', '__return_false' )`
 * and flush the rewrite rules.
 *
 * @since 4.0.1
 */
add_filter( 'wp_enable_random_content_redirect', '__return_false' );

/**
 * Flush rewrite rules saved before the random content redirect was disabled.
 *
 * @since 4.0.1
 */
add_action( 'wp_loaded', 'air_helper_flush_random_rules' );
function air_helper_flush_random_rules() {
  if ( ! function_exists( 'wp_is_random_content_redirect_enabled' ) || wp_is_random_content_redirect_enabled() ) {
    return;
  }

  $rules = get_option( 'rewrite_rules' );
  if ( ! is_array( $rules ) ) {
    return;
  }

  foreach ( $rules as $query ) {
    if ( is_string( $query ) && str_ends_with( $query, 'random=1' ) ) {
      flush_rewrite_rules( false );
      return;
    }
  }
} // end air_helper_flush_random_rules
