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
define( 'DB_NAME', 'baliflowershop' );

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
define( 'AUTH_KEY',         'Pu6i)c2A$;PNoBxox$tMwhS|IY65avu]`fp,[SBCgeux!53o&3$1c89Gh!}5?P$V' );
define( 'SECURE_AUTH_KEY',  '_Tam~g&/;&^/K0^yhRpB}yc}NJf?<`gWe]Q i0%,uLcC=pC8iW%aCH+ :g9{*}r<' );
define( 'LOGGED_IN_KEY',    '28F0Eo2I<Gp2x)0P-.1h}*~dYza33Pf~lankdN*o7EFI[cwkYIAG(6)Q,DA1O?gd' );
define( 'NONCE_KEY',        'X8X3f^+Gv=]vYCi6BZ,1qN%-@L;[TZx3,8i  1>c:5iYa)@5a>t5Ti8XPEdDR_W$' );
define( 'AUTH_SALT',        '(e(L1vl+2,w3^T/uSBMZTdT>$,YkiG?D5(z}mRPsSjY/I/9 Y<==h9^o)@imA.;,' );
define( 'SECURE_AUTH_SALT', '~DcKcq%;Hk}g9vlGq98UFH98Cz-5>{e>qi74vp4FS{%,ZhZOqEJw+ecTB+XoC+gx' );
define( 'LOGGED_IN_SALT',   'z:8M1$$[El26uk5nWU%`Wr/n,;luI.B_eZ3uJpx.+]hTkh4NyL8,6Ud%_c|cUrq9' );
define( 'NONCE_SALT',       '-+3-|xE*M;/Y{ Q%.-ook,wN+JEsX~Nm?o*7Skh]GJo~hDjBcy7|hP7.ltu;[JA6' );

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
