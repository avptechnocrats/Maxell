<?php
define('WP_CACHE', true); // WP-Optimize Cache
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'maxell_db' );
/** Database username */
define( 'DB_USER', 'root' );
/** Database password */
define( 'DB_PASSWORD', '' );
/** Database hostname */
define( 'DB_HOST', 'localhost' );
/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );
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
define( 'AUTH_KEY',         '5nIcrI3Ir/KL|wQCOY*]Fn6rjW_FL82uw72j3Dx?gOvZ*D5#`lCB[(&3L&f7oa3+' );
define( 'SECURE_AUTH_KEY',  '`M|qzS!UV]IvO3OB)lx`yBl/R`$F_0u1 z~V7Q;|WWhO8;u4NAYho4$L1Rb7XJ7=' );
define( 'LOGGED_IN_KEY',    '!;w Mdu/yahV5[h5m~5N%Klw~<@bt@(L X!<67:)Uo<&lOC1b@DU0nkYJ!R3lG)<' );
define( 'NONCE_KEY',        'T/Fu(A~qV6Y(J94zwOip,+RoN}&sKf-=!v?qVHXK-k}w1xg]m}rMMLPH}>FfHCug' );
define( 'AUTH_SALT',        'E71l*~7OAOX/_g0WKhM mwf<:RM71Wj9S?Ex:4-c?~-29.5IVxF|;fvhhL.pYX6;' );
define( 'SECURE_AUTH_SALT', '*F:{/#Y2%{?Ecb8%3VlG<9_4]m;gGL~NtzF(^P`ZI`i+FRtOHAMjwdE^I049UK j' );
define( 'LOGGED_IN_SALT',   '!G+*(%h_gv2D`V>vz=wBTSg8MCxC&)KHAb[<;XtER,?_TdE^N.Qyxs=.1$srv5LX' );
define( 'NONCE_SALT',       'BIS:QDlCyt;[)_Rt.^b h0mJ?4S2}V#&e0/rU5a/zx6ZpyPmY<qz1_0F>aagrOvm' );
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'mx_';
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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );
/* Add any custom values between this line and the "stop editing" line. */
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';//Disable File Edits
if (!defined('DISALLOW_FILE_EDIT')) { define('DISALLOW_FILE_EDIT', true); }