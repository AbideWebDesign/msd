<?php
	
add_filter( 'acf/the_field/allow_unsafe_html', function( $allowed, $selector ) {
    return true;
    return $allowed;
}, 10, 2);

add_filter( 'searchwp\query\mods', function( $mods ) {
	global $wpdb;

	$weight_adjust = 1;

	$mod = new \SearchWP\Mod();
	$mod->set_local_table( $wpdb->posts );
	$mod->on( 'ID', [ 'column' => 'id' ] );
	$mod->relevance( function( $runtime_mod ) use ( $weight_adjust ) {
		$alias = $runtime_mod->get_local_table_alias();
		return "
		( 100 * EXP(
			( 1 - ABS( (
				UNIX_TIMESTAMP( {$alias}.post_date )
				- UNIX_TIMESTAMP( NOW() )
			) / 86400 ) ) / 100 )
		* {$weight_adjust} )";
	} );
	$mods[] = $mod;

	return $mods;
} );

/**
 * Cloudflare (the Abide Cloudflare Purge mu-plugin). A district alert is baked into every school's cached
 * pages, since msd-schools fetches it from this site's REST API as it renders, and it turns on and off at
 * its start and end times with no save at that moment. So a change to an alert purges all ten hosts, and
 * each published alert's start and end times are scheduled to purge them again. WP-Cron runs on requests
 * to this site; the schools' alert lookups reach it uncached, so a scheduled purge runs within minutes.
 */

function msd_cf_hosts() {

	return array( 'www.msd.k12.or.us', 'buel.msd.k12.or.us', 'duniway.msd.k12.or.us', 'grandhaven.msd.k12.or.us', 'memorial.msd.k12.or.us', 'mhs.msd.k12.or.us', 'newby.msd.k12.or.us', 'patton.msd.k12.or.us', 'wascher.msd.k12.or.us', 'willamette.msd.k12.or.us' );

}

add_action( 'wp_after_insert_post', 'msd_cf_alert_saved', 20, 4 );

function msd_cf_alert_saved( $post_id, $post, $update, $post_before ) {

	if ( 'alert' !== $post->post_type ) {
		return;
	}

	$was_published = $post_before instanceof WP_Post && 'publish' === $post_before->post_status;

	if ( 'publish' === $post->post_status || $was_published ) {
		$GLOBALS['msd_cf_purge_alert_hosts'] = true;
	}

	msd_cf_schedule_alert_purges( $post );

}

add_action( 'before_delete_post', 'msd_cf_alert_deleted', 10, 2 );

function msd_cf_alert_deleted( $post_id, $post ) {

	if ( ! $post instanceof WP_Post || 'alert' !== $post->post_type ) {
		return;
	}

	if ( 'publish' === $post->post_status ) {
		$GLOBALS['msd_cf_purge_alert_hosts'] = true;
	}

	foreach ( array( 'start_time', 'end_time' ) as $field ) {
		wp_clear_scheduled_hook( 'msd_cf_alert_window', array( $post_id, $field ) );
	}

}

// One event per alert and field, replaced on every save. The end purge runs a minute late, because the
// alert still shows during its final second (end_time >= now).
function msd_cf_schedule_alert_purges( $post ) {

	foreach ( array( 'start_time', 'end_time' ) as $field ) {

		$args = array( $post->ID, $field );

		wp_clear_scheduled_hook( 'msd_cf_alert_window', $args );

		if ( 'publish' !== $post->post_status ) {
			continue;
		}

		$value = get_post_meta( $post->ID, $field, true );

		if ( ! $value ) {
			continue;
		}

		$time = date_create( $value, new DateTimeZone( 'America/Los_Angeles' ) );

		if ( ! $time ) {
			continue;
		}

		$timestamp = $time->getTimestamp();

		if ( 'end_time' === $field ) {
			$timestamp += 60;
		}

		if ( $timestamp > time() ) {
			wp_schedule_single_event( $timestamp, 'msd_cf_alert_window', $args );
		}

	}

}

add_action( 'msd_cf_alert_window', 'msd_cf_purge_hosts' );

add_action( 'shutdown', 'msd_cf_purge_queued_hosts' );

function msd_cf_purge_queued_hosts() {

	if ( empty( $GLOBALS['msd_cf_purge_alert_hosts'] ) ) {
		return;
	}

	$GLOBALS['msd_cf_purge_alert_hosts'] = false;

	msd_cf_purge_hosts();

}

// A failure goes to the PHP error log and the plugin's retry, the same as its own purges.
function msd_cf_purge_hosts() {

	if ( ! function_exists( 'abide_cf_configured' ) || ! abide_cf_configured() ) {
		return;
	}

	$payload = array( 'hosts' => msd_cf_hosts() );

	$response = abide_cf_purge( $payload );

	if ( ! $response['ok'] ) {
		wp_schedule_single_event( time() + 120, 'abide_cf_purge_retry', array( $payload ) );
	}

}