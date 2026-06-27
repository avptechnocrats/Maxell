<?php
// Begin AIOWPSEC Firewall
$aios_bootstrap_file = dirname(__FILE__) . '/aios-bootstrap.php';
if (file_exists($aios_bootstrap_file)) {
    include_once($aios_bootstrap_file);
}
// End AIOWPSEC Firewall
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
define('AUTH_KEY',         '!7$<42H?)m/oVmr@GrZzk[z3<$jk9uv*c=1Q~+,O<Di];.VJQjaP%N>EJIbdrT)/');
define('SECURE_AUTH_KEY',  'tS8J?9Po12BvK/VI`go^8Z+hS(UsurO(ihWsKx4*7`tZHU(]kIm_U{ws<qDn^>JK');
define('LOGGED_IN_KEY',    '?~HX/RgDzujofbV(aG<WskeFh|pB?g*Vr+%!_kQPFQ+br!x4bPB4&o-k!KpFiXbp');
define('NONCE_KEY',        'z ?^<Se3bsz~k^@+dU&WYoCM#,J7cR_W[itef`w9GyO-qPQC(9J@.{5~A[;j3+cF');
define('AUTH_SALT',        '$StE{B2Ddd(QWXFpr>lF gF##_g-VMV_+!Q;tD:qbMP|t#01U.1+l`Ffw7(fa)eM');
define('SECURE_AUTH_SALT', ']sm_>qI,|jFY$#OszY5U}H-R3|yg_YhrxdwYBY3HC<L&K)1~)T?g+3%e(+1XHRf ');
define('LOGGED_IN_SALT',   '=!dN#)dD.oK+]gmb&g#?3HoBsH-N$S6cDS|_mRZgIegLr/wb7J@E4L^FZM<Tfn?k');
define('NONCE_SALT',       '<eL>i7.HUd+9^9OwY|OZdEr~Ps1~B)UdwtN{HhJb]qGWMC%`Q/M_4Ac3g`EAK>RT');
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