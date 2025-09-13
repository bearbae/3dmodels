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
define('DB_NAME', '3dmodels');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '30052002');
// define('DB_PASSWORD', 'Metaforce2025!');

/** Database hostname */
// define('DB_HOST', '127.0.0.1:3307');
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

define('WP_HOME', 'http://localhost/3dmodels');
define('WP_SITEURL', 'http://localhost/3dmodels');

// Giới hạn số revision cho tất cả các post type
define('WP_POST_REVISIONS', 5); // Chỉ lưu 5 phiên bản gần nhất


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
define('AUTH_KEY',         'l9_Oea,)]1HXt07T5Bk0poKv=& cAe8GXlDX0^T=_8+gLC}JukTR6*UW52p0p>P0');
define('SECURE_AUTH_KEY',  'y+~zy/!pdk}ec&gHMO*8]=_CbWnirL n1x`vV5EF<ZYgJCoDAF3O p.x(]n-q(Wz');
define('LOGGED_IN_KEY',    'IqOMTU2XNRi[b,JW=x|c_f6F2*i/t3,ja)1Dzo&,Jt(QAVqP8VLs]dzpdOAXFb-A');
define('NONCE_KEY',        '8VU09k/oP6NDO%f,haZ_>Vul;2A#gcP{c{)t)$>x;h5dg~3/1/&u2Qu/w^=6|~6>');
define('AUTH_SALT',        '#BaNXtBbJ*AMQ.ZjYqu?FjZwW5;=l(LC9kJvG?b#d>eL8!cTaA+@H)8W 6zP,?EP');
define('SECURE_AUTH_SALT', ',u,cQBWtAdqlEwv+V)&^,=(,EC:?RiPx>b|Mt|6+uT*=^$la6l));, Cb!bn=?2I');
define('LOGGED_IN_SALT',   'l^MckM3@sBbU2h hU6.(:v+5U=V_,b2,w3j_KoMM;(@Wn)+p> .zi*Y62hg}DFk^');
define('NONCE_SALT',       'P*)^~9E=`sR.,}0<,d=m4l|buWs.+*kx}IcoRj{xIG#Ydo|0zgW IIIV:c=7?QC1');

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
define('WP_DEBUG', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
