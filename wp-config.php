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
define( 'DB_NAME', 'u110648359_cargoconvoy' );
/** Database username */
define( 'DB_USER', 'u110648359_cargoconvoy' );
/** Database password */
define( 'DB_PASSWORD', 'Geesha@123' );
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
define( 'AUTH_KEY',         '*u3G*-EO?v 3?G:@av`a/+;eSP>|.U}n R56cPqlK,4n/9E[W!5@FQHR~(i0JxZc' );
define( 'SECURE_AUTH_KEY',  '/FygqSgZlXk0)=jr.`SJ6JqE7)<M8m?Ho7g]lk;eV+.lEI*c8nRnsxYk]6{]Rv9#' );
define( 'LOGGED_IN_KEY',    'J$mL:8HB=NY7l!|rIo,xME%nE84tLsTW.<dDO*fNhNgk&SN-{X8nbMN{m%9w^2J9' );
define( 'NONCE_KEY',        '(=rDNA2_YiZw0^7_c8&62&0DWSD8>qr|n}fomC3GZswXq@]zt:^`lbh9>!xoR|uO' );
define( 'AUTH_SALT',        'C0S@jN7ppv7-#i(X=0ltMn4MNBc2dj5DP*`JV|Q0CD_g_PEpLa@_Pg|6ONXm~roa' );
define( 'SECURE_AUTH_SALT', '.GNkFG!]ql0ke;C{Al2},O{*QlK@jq.)tP**(xK2;1ALdKXO|&*(G[0,5.e]_lD)' );
define( 'LOGGED_IN_SALT',   'B)p&@f_:I/v(eI_GGelD K13?r*{`Q_1z=F{X&w*(xA4cI_Ui-Y>GqMt!`,a ^7-' );
define( 'NONCE_SALT',       '25U+gkRyL<`T&(EXXRW*6$$=n,$`.E^QOmKwc}b6JMR#nm[D$(CDDCQv3Cjz/t46' );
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
$table_prefix = 'wp_';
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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', true);
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';