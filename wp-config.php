<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u974962251_kgkGO' );

/** Database username */
define( 'DB_USER', 'u974962251_YXBf5' );

/** Database password */
define( 'DB_PASSWORD', 'yDYmjK4juP' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          't$R=VIY&l^nz*~R[xJhe(EAw%d$UizF&SZdy&cy%-zX2r9| l&urYWTVz7O*6H0*' );
define( 'SECURE_AUTH_KEY',   'lJj[3TXt 9O&mdOD^cOKWNiV86;jSW+!g&?^|;;`f-i &YA0B832we&RzQk~VXe$' );
define( 'LOGGED_IN_KEY',     'u7e:F)vEV)p1~YVc@gLMpc|[b$1;lsiC0E9dQ!tKE1jOf~kHPlJ k5dw1[gC&e;u' );
define( 'NONCE_KEY',         'zHz2njOSW5hGBy;7KYnq*Rx%kNk/<^|4_V@|3o8a&^kYWkr|0s+ywTnFcNpN9IQ3' );
define( 'AUTH_SALT',         'iqtV<${E<l(8)xy&kEuoC?DSE}zhVrdHAq:B8SEx<]F!yAV1m;?)(QfiiUX{h(T!' );
define( 'SECURE_AUTH_SALT',  'KwJEz67?KG`d :JJ=OBIdmr*.%, XJI|pu#~JsSJ`z~OcuPQx{OzaOH(B+Lo6`;x' );
define( 'LOGGED_IN_SALT',    ',Pwhu!4FIhX`bI(e9Ec.!{UvL_}O5 I+-YkOfMQtma:;}S~]H&9W/UACa<L`xsgi' );
define( 'NONCE_SALT',        '>P*zMaN`=d %$B^(NQ?e!_iS?m]=EgFX#j{Bq&qXS[Ruu*BcZb&FC`Mu%LE+.xBT' );
define( 'WP_CACHE_KEY_SALT', ']d1`VE6`.tAWHoU0PR_g^;p|~xrX}/T<VS {qp=rY#_o,Ty,_dnH(];6^k&&r4$U' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'd62ab4b211931cf47fd3f7ae4a6fd25a' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
