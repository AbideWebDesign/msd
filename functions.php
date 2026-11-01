<?php
/**
 * msd functions and definitions
 *
 * @package msd
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$msd_includes = array(
	'/setup.php',                           // Theme setup and custom theme supports.
	'/enqueue.php',                         // Enqueue scripts and styles.
	'/pagination.php',                      // Custom pagination for this theme.
	'/class-wp-bootstrap-navwalker.php',    
	'/editor.php',                          // Load Editor functions.
	'/page-blocks.php',						// Load ACF page blocks.
	'/plugins.php',
	'/calendar.php',
	'/post-types.php',
	'/msd-api.php',
	'/user-access.php',
	'/redirects.php',
);

foreach ( $msd_includes as $file ) {
	
	require_once get_template_directory() . '/inc' . $file;

}

if ( ! function_exists('write_log')) {
   function write_log ( $log )  {
      if ( is_array( $log ) || is_object( $log ) ) {
         error_log( print_r( $log, true ) );
      } else {
         error_log( $log );
      }
   }
}

