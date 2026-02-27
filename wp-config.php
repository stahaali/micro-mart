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
define( 'DB_NAME', 'micro' );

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
define( 'AUTH_KEY',         'Eok~ i`%h.?b}CS ^/Msg^I3jCtrS&I$1<4<jH;F$1$?[hC FYk<0Y8QhUYbN]9b' );
define( 'SECURE_AUTH_KEY',  'W^&3t^<<`GK2LED+5 {Z<rLE6z(Jp6M9d}ssBLZ53ye@Q1Mp}{AST,Q9j)>Foqt^' );
define( 'LOGGED_IN_KEY',    'N8<I3u@~,SGmd=BBh?YbI`]M1)DZ;v(QCDcOOQDQoG#[m6_eqC+~qo46Alpnc/Tx' );
define( 'NONCE_KEY',        'q`S<dj:qd84l#O*a[MP/~96A|+2yrBupwbqmU@+It<Tcl)1VIC(^5X5gw0]u-,ap' );
define( 'AUTH_SALT',        '8??JHI{It4Ku,vCsogrC)Dwz&l>f9^l.UxTn[{|$#.Czb=EAO noldB>#a:N)tk+' );
define( 'SECURE_AUTH_SALT', '5cXYiBVC&R _`k-2w/9m*0Z?;Cg?.mSDdh)jP,KYj2<wyFV7>tFm~;Rd&pETHX7~' );
define( 'LOGGED_IN_SALT',   'F>nAnbAe29NPpNuW_SuHn2Lc5ns-~zKWgL17sUTLHji*Z8e0}X9yKF6;BOoyQE4V' );
define( 'NONCE_SALT',       'L@Qm1>fZ{rJ]L@zD) !w#5}A+@{_&?uF0qcZrfbWG#[?KAM;v5, x0PQ`C5O)8f9' );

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
