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
define( 'AUTH_KEY',          'eM;6K9#-2@4vEZ[B1%~<A/8;YN[ZR{qiDOur2m{;YhJPe(VSD3 l%#k/&9/_HCtz' );
define( 'SECURE_AUTH_KEY',   '1<:eXJy6^=6C8qKf$G}{E$%mo|p9p=^VS.bJ.OvpmKm`3d&MYC4D}3iK*m!7oBJM' );
define( 'LOGGED_IN_KEY',     'f7sRRV`+sgHnDA$Vey@dAUTqJWh9&?4EeboeTAdPDU9Wyumd:nr_}TjL t*_:xq0' );
define( 'NONCE_KEY',         '-qiiF:Hz&_R:!:`RK!H9=I@SAON9;XAJ5oinD5@)ZcP8wiA[Nyg80D>,#S5GTV0{' );
define( 'AUTH_SALT',         ' ..7n@uG}~Zf%88r(z.~!MRXy1[<(enkIQ^ q-RSX;C9D0,m&;+PCZ3P;e0{,$5j' );
define( 'SECURE_AUTH_SALT',  'PzUi?%@3/;>OVssT}pU.9rKc^cX?zb[&_7hIq)wC4%bf`P2v_sm2Y,~vniKL CC3' );
define( 'LOGGED_IN_SALT',    '1`sUx+~avLxnr.Crh1> J*BMBOC8N-_v1b%s8(!ka&P(EWm$KSztr$}1HEO2N_Am' );
define( 'NONCE_SALT',        'GEqCyju^ILsW.8=.q;z%m&Q#6&XLGidKcmr@4.fV;ydq*z@B3j0Y!/<xFn8OVkwl' );
define( 'WP_CACHE_KEY_SALT', 'bF.vCk?S>loYDKGp_88R29N$AaYU7bS~+RFyTg28O>Xg$VE8>]Z~+i[:UH(F@=P>' );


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
