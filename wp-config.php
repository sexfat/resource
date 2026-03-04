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
define( 'DB_NAME', 'officalblog' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'fJ3PALPjvg**/JsFa0n_Fo##+pC`[nxL]7hk0<RNhB2_z[iVRN:0GM^ EB%ZQ8FD' );
define( 'SECURE_AUTH_KEY',  '3 rtVPWDrQvtnOXFq4bY?Z.U`tSH1J=W=@W<p#|5fc7pi?+V?@XUaU?Q;Rjn0Ms2' );
define( 'LOGGED_IN_KEY',    'm:1-uo<!kDMAi#hJy:)^BUkIYNSc&j5?/uLnDO}G!x[)3moV]D>8?P_h$MA!Bst.' );
define( 'NONCE_KEY',        'KVTXiXzf^TL?48bES!8==urI)JlQ}%=lz-B&FGU@s$AnDxFysLy939X*eoK$$vo#' );
define( 'AUTH_SALT',        ':xt^!0MRl7=JAnE/{<i:CJwqfIZK |ln`Xip^k5T4gz29}jh_fNA(&6{@tWF+{H]' );
define( 'SECURE_AUTH_SALT', ',U6P+hFcK9XqJH}2MJnU^-iCx!dT|J;.h+=!h.Aq%~DU_sbtbeoT%aTX=O1A!z^{' );
define( 'LOGGED_IN_SALT',   '_m9vGX+sclmc>`kx@2mwpDn2!Ic:*`CBGcT9m.w>E|?moaj{RVtXw{];orsaAPLE' );
define( 'NONCE_SALT',       '~d(i+v3sVgwP!i~^XAb8ZrowsI 8TLC|v&;IOOSPod0e.*16%7#WVw,`J@`?!!=I' );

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
$table_prefix = 'blog_';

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
