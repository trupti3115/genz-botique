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
define( 'DB_NAME', 'genz_db' );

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
define( 'AUTH_KEY',         'Yg7ci s(/K)5`F{+* 8}BLJ+&_ZlLB<0EmYH8#=34fhl0kkinPk{RnLzCU@cd1Z0' );
define( 'SECURE_AUTH_KEY',  '{FK%+VF|%#<j(@,7Go;bP7NQx)g:y.ARIq]I4hZ2*(t6j=P(QKY2/|W^bT/+y(Ej' );
define( 'LOGGED_IN_KEY',    'Ek[e:Ccf#,(`u]KsN5`,LX>}.Dt{jc%:>2$%4Zo/_:5R!=7}oPO*wK8Mb3POE<:G' );
define( 'NONCE_KEY',        'nbMLCGh`xnMX+x{R_udvd8+_,l@6Ca^a5>@Y7h@bUUGlzGP ByE?j8M>LyEQ~P~I' );
define( 'AUTH_SALT',        'eju-hZ:sfa5Kag2jwQ!-owI^7C3;Ei!#0Ml$%y3FyeKA6bTS]!-7bzB`<<H^Ap,c' );
define( 'SECURE_AUTH_SALT', 'B%|blAUSF;(fSU<G!6Dk1CyN;CJEuhAkd`3M>,<Ah-S~tqD^l?}D2y`q)O|>f,nc' );
define( 'LOGGED_IN_SALT',   '3h7PSE1Gb/~.S<@*FX^o~wm}0yr7*8C>N.]v`FDG3[V%1rK7&X,ea.ka[(>B6``U' );
define( 'NONCE_SALT',       'ZYFI1D3O68Bj`-&OVsGZ9;e7/E^tq^Mw1wT6+/iO;vhOV`BYBt}R1m;S ^RxkD=(' );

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
