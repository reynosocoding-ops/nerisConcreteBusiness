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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'a08]ZNG5@!-o-c?]<pLZD|v5*p5iQ6^2q8^C*y%XQ>WK(9]%1nT05@sL;pASf+)m' );
define( 'SECURE_AUTH_KEY',   'kP OOdas=UfFLYPp#!c0y4jxgN:O.?_{|ChjJa?;Y3rQp0UNxUJG_Sa^/;hZKFQD' );
define( 'LOGGED_IN_KEY',     'VEpr;8[HY$M,TF+_MU_vV[3QU-F`5nYbxuo#X2^rPGs.gj2eF}X&m_d}$[SV-n8|' );
define( 'NONCE_KEY',         'WZIyDPpS4E9~ia1cI#Gb5ZMAm`UXs6yfucz{i~_&-_&H<N*<m2gT{rTJ1P!Eq:3o' );
define( 'AUTH_SALT',         'l;rP>b?g{c`x7,Ev~=Kb<g4YP!1Vzn9hK2!ETTo.>O,hQi:e>[$:$Ki=h2mbjp#U' );
define( 'SECURE_AUTH_SALT',  '=W<n|bux8vs@Ks{VR&pr*RB&DW.d&xWJ|/(<|+J7C*JKIbg~5Ly}!]9CKX$~v-xR' );
define( 'LOGGED_IN_SALT',    'S3n{%7H-9z=I??7KXhYiYJZ]|ET27S~^9Qj3Ajw!jau+CG:I:w9w@l4l1!MeCtrr' );
define( 'NONCE_SALT',        'wt|nNG#0D;I.zjUBYm1pV8ya79]MD7>Sc6`rkYkoLy,c/Mr;x#IjksMUK$.DJ!|/' );
define( 'WP_CACHE_KEY_SALT', '9!dk%ig]95X}xvq,HtCIHn,F/P[8YSJ2E$O``,PzAH0l)XP!>h%P/*4k,.g{~O8<' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
