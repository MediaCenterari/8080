<?php
/**
 * Bootstrap file for setting the ABSPATH constant
 * and loading the wp-config.php file. The wp-config.php
 * file will then load the wp-settings.php file, which
 * will then set up the WordPress environment.
 *
 * If the wp-config.php file is not found then an error
 * will be displayed asking the user to create the
 * wp-config.php file.
 *
 * @package WordPress
 */

/**
 * Define ABSPATH as this file's directory
 */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/*
 * The wp-config.php file doesn't exist in the root directory.
 *
 * The file may be in this directory's parent directory.
 * To allow this, we'll check both this directory and its parent.
 */
if ( file_exists( ABSPATH . 'wp-config.php' ) ) {

	/**
	 * The config file resides in ABSPATH
	 */
	require_once ABSPATH . 'wp-config.php';

} elseif ( @file_exists( dirname( ABSPATH ) . '/wp-config.php' ) && ! @file_exists( dirname( ABSPATH ) . '/wp-settings.php' ) ) {

	/**
	 * The config file resides one level above ABSPATH but is not part of another installation
	 */
	require_once dirname( ABSPATH ) . '/wp-config.php';

} else {

	// A config file doesn't exist.

	/*
	 * This is a fatal error, but we're going to try to call the WordPress file-missing
	 * functions, which have a better chance of giving useful feedback than a blank page.
	 */
	if ( ! defined( 'WP_INSTALLING' ) ) {
		define( 'WP_INSTALLING', true );
	}

	// We're going to need the formatting functions for the error message.
	require_once ABSPATH . 'wp-includes/functions.php';

	$message = sprintf(
		/* translators: 1: wp-config.php */
		__( 'There doesn&#8217;t seem to be a %1$s file. I need this before we can get started.' ),
		'<code>wp-config.php</code>'
	);

	if ( file_exists( ABSPATH . 'wp-admin/includes/file.php' ) ) {
		// We are in a bare install directory.
		$link = sprintf(
			/* translators: %s: wp-config.php setup URL */
			__( '<a href="%s">Set up a configuration file</a>' ),
			'wp-admin/setup-config.php'
		);
	} else {
		// We are in a subdirectory.
		$link = sprintf(
			/* translators: %s: wp-config.php setup URL */
			__( '<a href="../wp-admin/setup-config.php">Set up a configuration file</a>' ),
			'<code>wp-config.php</code>'
		);
	}

	wp_load_translations_early();
	wp_die( $message . '<br>' . $link, __( 'WordPress Configuration Error' ), 200 );
}
