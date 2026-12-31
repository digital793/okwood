<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'oakwoodh_WPIOG');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY', '55a0fe43aaed20cd5f961dcc50ad9df5c063a83d2092bfe619428ec302b2aaff');
define('SECURE_AUTH_KEY', '06c6d3062635c762af353579939c9d63cbd808baa16b7de62ca2d714bac6455f');
define('LOGGED_IN_KEY', 'eb589a19e131988c1e62bd4669452533d398c7f3ee318a0b782ed9e42e58b36d');
define('NONCE_KEY', '40e79d51900b791637483a856f9d778675cb2bdef9fec1185aff37cbdd736e3b');
define('AUTH_SALT', '78c99a9bf9e7544db98ef0916e33de907ec263866638b437039811df7e387634');
define('SECURE_AUTH_SALT', '42fcea596bb4f83de9c568680f03be1d05379abb15388a43a4596b4ebd57324a');
define('LOGGED_IN_SALT', '31192d668c54a35d8f02e346bd5d8354fef0d63560c07cbb6cc48e29632baf9d');
define('NONCE_SALT', '09c612b16e74e172c44af52f5193d223356d7b600817614928c5993e477cc604');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'HCX_';
define('WP_CRON_LOCK_TIMEOUT', 120);
define('AUTOSAVE_INTERVAL', 300);
define('WP_POST_REVISIONS', 20);
define('EMPTY_TRASH_DAYS', 7);
define('WP_AUTO_UPDATE_CORE', true);

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */
if ( ! empty( $_SERVER['HTTP_HOST'] ) ) {
	$oh_scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
	$oh_host   = preg_replace( '/[^a-zA-Z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] );
	define( 'WP_HOME', $oh_scheme . '://' . $oh_host . '/okwood' );
	define( 'WP_SITEURL', $oh_scheme . '://' . $oh_host . '/okwood' );
}



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
