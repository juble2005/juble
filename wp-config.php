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
define( 'DB_NAME', 'wp_first' );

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
define( 'AUTH_KEY',         '72`@+3*E0i=>I8A0UPZCd2T[&hEhes!Xjm_6ceifF$,;S s[jC.LLE lDFQu$^6X' );
define( 'SECURE_AUTH_KEY',  'KHhRv]Z*Vq[9b$n?8+s@QuL!Tqs_b+jyvk<h=H;MxU2:g1zW UGhT}OP|S(L:7vA' );
define( 'LOGGED_IN_KEY',    '=x;6cl`U6-rM4}D,v?/;C$&%+PS =k[riX4(}fG{i@,ob2_@H95iG*HyW[C4l{W?' );
define( 'NONCE_KEY',        'piMRRD#QXlwNOK7GF<=pmg%4Ise8%k>Y9kkoS^KZ{xFo1yymijy7G)7`mc(]Eb<C' );
define( 'AUTH_SALT',        'T/c|,oqNYYGuMRgJ{TrYU1y 8PxUGy#t&:e+r)?DA5qrNJqpUhad~?mkr2gOW8mi' );
define( 'SECURE_AUTH_SALT', 'K*%db3u*4}IutNd*gbT5aqcxTWb;A(yz,I)60Cxs,UzYS)aw)]ia^NKl>_F?wO=Y' );
define( 'LOGGED_IN_SALT',   '4u>u3!EZH{yA${.v8/}EKblzn-dj2{,l/1V5g){o+MuhdWY{o43bn[U#-8Kh#aWW' );
define( 'NONCE_SALT',       'fQ,+aH786dFg7r;,oISf)~jFYyZs/}A49S.WhplGm2&1.[g`S.WH9f2V0$A*`>:E' );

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
