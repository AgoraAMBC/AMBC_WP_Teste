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
define( 'AUTH_KEY',          '*]r&>ShEibPgU{n-$!HIDwSR!suHUg8a_t4q`s|zT?q,/drR?MSh+LE%*7zvm]ag' );
define( 'SECURE_AUTH_KEY',   '(b#45.P`Yb[1N=q!xmiv5^E.YsQ!hf9LHJba2eY`6+&P$`d.=W(g/fhPb)g>5y2h' );
define( 'LOGGED_IN_KEY',     'L.:EE<8poeN/:}PtFv:ZG)F?z|{1v]*7rDgK(-W/VKVlFBgr#Y[iSUcd_+m*3T`g' );
define( 'NONCE_KEY',         'TPls4647dWlT2g+PF*j[wU:=ZVHgW-Zl#+B32-C4,&GxUwMS?hY$)8PU.(lK{O}`' );
define( 'AUTH_SALT',         'TJ6_%^Im3-*-VW#~X$paz}M4=WQ(tfktp}^&]<eqhdtyE D)ZnnJ915bO>tM&vUw' );
define( 'SECURE_AUTH_SALT',  'UmK[xd2Pz:oJ jo0WvW./@3fK1*laBk:j#,l%oZ+oxYC3f}.lpQ`,M$J^`@TOtU ' );
define( 'LOGGED_IN_SALT',    'TXh{blW=C:-~?Ku*#+ [RI|axRkTv-H;U`^CCgC;z5=V$k1Gknzrg/ZKLj(`a]dG' );
define( 'NONCE_SALT',        'V_W(GYzR$PP+U >n-/fxozkI0]%^G|mvZ#_QT.J3LVSBW:OCG.2@iRb?^!9O(sr1' );
define( 'WP_CACHE_KEY_SALT', 't-K>+a%X0rrV2aV:KtH?6du7:}YU<otR[C(kV.CXjXJzj-I_8_1?jS)Jnwt4iqA`' );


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
