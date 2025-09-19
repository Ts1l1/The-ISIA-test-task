<?php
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
define( 'DB_NAME', 'test-project' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'MySQL-8.2' );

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
define( 'AUTH_KEY',         '!wmNv!L/gJA6x5#xd*%wMtb}@B1%h[w}p1Q3.]PflJ&WR<Nr]T~iYf0Nvw/Y5X4a' );
define( 'SECURE_AUTH_KEY',  '^CC~YO>1Uz3`ddi.qKt`dNJ#w3rH,x`s6.7ev4@GNGW7iuYc2<eg9XL=qf`:9jx)' );
define( 'LOGGED_IN_KEY',    '5QxXWzQTk`NC|D[vaO&HK6`;O&tS0hi5KFTk=<6I>1%(p2D<9 8-rYypBf^.HX@y' );
define( 'NONCE_KEY',        'ggONR1_6Dv:#tPDMOx)/i2$z]A0n|W|i)7t/!O=H 7* Vh:YkVNR>jy3,3e!s6qx' );
define( 'AUTH_SALT',        'hW!MHJ,(g}=ukxpMeCDB^1f&], v  &a}WL3|!-=M$v)Dn[7b#4!x,(!?#VbKo5L' );
define( 'SECURE_AUTH_SALT', '`}v0YwgfW 6TdRdH6KHUm;@MyHu6M^ZUL8 9J/#f/J13[xLpGGDq9<Bq*cu>5i42' );
define( 'LOGGED_IN_SALT',   'djj_VWD[3e:.[(<ibC^:I9z_(+/p77q6[;dZUK?(WYJ;Qydf@uh(GwPE5p mC+TY' );
define( 'NONCE_SALT',       'wwCv@K3V{1WMD,n}a-v?PE+-ZFkSj<RRR^`WzN a;x*jQUIeP+0c6<SQVHVVVE8z' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
