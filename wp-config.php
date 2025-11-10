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
define( 'AUTH_KEY',          '8|WRY/=#LX4U7Olv4-Z6x!%i I;u7 N.f1!a<OI|Wh#T~%]s~tH4?tdu1Gn#X]]c' );
define( 'SECURE_AUTH_KEY',   '(Z*Z;}stQ_8{b_4|b-*5@n`Icu-}.6De(K<l60k6N/p):9OEcyRVSe|yX}(NRgWq' );
define( 'LOGGED_IN_KEY',     '>HkXiTBGtVB^Cn}>uNs~(ow>3DK*T&KTCJWzS4WlxSGFt$^4E5j c/F%<G~!~J(h' );
define( 'NONCE_KEY',         'G><[0FoIwd32`Q6q3F|q?~*|]N>bp=]FN]=sPwrQ@JpaW^(.wB^D E1VU9J):?0.' );
define( 'AUTH_SALT',         'm=hX$^bi(-JH4RUcwCJ1~:*Fq1O@*&EYbXs4XCF e:l~g~|QPOPlcbi10: gu5Vk' );
define( 'SECURE_AUTH_SALT',  'n@:,/w]?j=DL*>GYx%N9&6za[cvah)CkZ8g]`7>H<9ucv(M.r+ +=D)$+]8VEkvN' );
define( 'LOGGED_IN_SALT',    'RKYn#k.0[-j:Tbt]*v <eL_-^T$Z`KFJDL{Q(xw(Pts$MHO+nHB~*/f uKsqwv,+' );
define( 'NONCE_SALT',        'zwt]6&jpki7,`a~)[XPf jkDHH4NB-,~|Q%h}+t:@$fu|H2[}M49 nA19mtwB[$W' );
define( 'WP_CACHE_KEY_SALT', 'og]Z/VOd*;4dfC{F6%`JWd2{,:Rm>.*s6tZiL(:PDYZ0*LHc=ta9&$k>(p2vs }m' );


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
define( 'SURECART_ENCRYPTION_KEY', '>HkXiTBGtVB^Cn}>uNs~(ow>3DK*T&KTCJWzS4WlxSGFt$^4E5j c/F%<G~!~J(h' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
