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
define( 'AUTH_KEY',          'A*LYR[HLV}w/[?S$Q[$;!5}fRv=U{m^i>3x#q~E`x2/xkNX!tqW)c2#4pjIME~B=' );
define( 'SECURE_AUTH_KEY',   'uk}sS$ZfB9<(8j>pH`Re)Li$dCC>Y].2gbakUVx/XB(F3Ynez{7#u.D$9!OPeB#]' );
define( 'LOGGED_IN_KEY',     ')/+{5#p(r+BFGt34{>W/aEtzh_!q;od#3aDrb[T&)Ox2sz0]ci8m6&_1sWBL[_l ' );
define( 'NONCE_KEY',         '&YDmj.{;amF-(Ld).aB_03!ba>6931|Z/W4hXR&FX,qc-+SZso!)+o}Q6219`1LK' );
define( 'AUTH_SALT',         'ux4MJpdL_b?MIO_j<xik63LX1~T##dNeL$h>% 7k^9bx(brgTkZK,,0BS Psh|)E' );
define( 'SECURE_AUTH_SALT',  '@*Lqz6&OavUSOF9c8Hw+w0Mx$74elVF;s4x{M6g9QMb4x10Hi~P]gCQ=@pIf%GU7' );
define( 'LOGGED_IN_SALT',    'cxYcd) Rs!H/Vi[+>k~G9Rdrk0dl$k<;s=&5!OxEif1bh*$8m!0)v!@3/D/ox>./' );
define( 'NONCE_SALT',        'c7Wc:-}8J <}r10bne6<->{$Mw,n_dLiN|(IF83iGk?}B]tfJ[/_o|CLk bZ8`$[' );
define( 'WP_CACHE_KEY_SALT', '(.]Rq/Wc)#rMOaYi20S/5WgnxqJsgd>;G)DyrtvV>8FX+y|[TKM}gLf7hH[7qk-2' );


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
