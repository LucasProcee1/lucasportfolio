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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'lucas' );

/** Database password */
define( 'DB_PASSWORD', 'Vriesstraat65!!' );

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
define( 'AUTH_KEY',         'D=$t8zj49ovS>MtLLaEr&/Ww#|pQ6x3K2i{/gC:qTeuY$K-BGlSQMP9p,Roo,epF' );
define( 'SECURE_AUTH_KEY',  'vmCET:E]m;FLGhdd~6@bn>`SuQ/l$ 0%*9hEsFV:/nc$)a6TgV<=bq.R=-7ddpi:' );
define( 'LOGGED_IN_KEY',    '-Z}@Rrw_oPPf[BUh/+6eG8,nn[4S0Xcmw3P}B4f)l@gyJXf%]f0E6jSQ^p.5&Skl' );
define( 'NONCE_KEY',        'W[)ewF^O3@X9,=(dGs2,:nHn;|kGG`I,H@vNV 1D-liYvyoe%;/tW{=4RwhNQ8Ut' );
define( 'AUTH_SALT',        'kSLy?%zN&X[(gra5C3A0k#dSXI)BltN2ML_Sc{A1+18q*0^Cw>;_Hk]CE,D{1mk9' );
define( 'SECURE_AUTH_SALT', '[:qPpKlKJHim+as}Rix@bfR)Jx+D!ACF<cB=^f&fiTP3Txc)!M_A3ihs_::7lLYM' );
define( 'LOGGED_IN_SALT',   'f[Kjv8RM!I5]^1[kG[1M,kxo=_^7;|@I+.aD{V5O$t[/FN6hLM^rC%T=pE=vDWAF' );
define( 'NONCE_SALT',       ':CW.wfie$?brwCp<PtF)h;mtsHg@S`|?.6V|n.o_xN|x5:ov$1 4SKke,iYNIr!?' );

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
