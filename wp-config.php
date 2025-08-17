<?php
define( 'WP_CACHE', true );
define( 'WP_CACHE', false /* Modified by NitroPack */ );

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
define( 'DB_NAME', 'u381654102_IpLFQ' );

/** Database username */
define( 'DB_USER', 'u381654102_orLNy' );

/** Database password */
define( 'DB_PASSWORD', 'nTbYXpTxwm' );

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
define( 'AUTH_KEY',          ';-~9is75]uxrwk2Va>b;0%V*]#glQ9L;eQ==5A[/%2xVW]%_T[JB :~u}Vx.y6/p' );
define( 'SECURE_AUTH_KEY',   'Ebi^]>ZrtC1lKbn!cE|-WJs#A[4184;7w+Otr2mJODi8|vWN#dA^xZ|9T.9RO?<A' );
define( 'LOGGED_IN_KEY',     'KpsRW^$XssRMC-9twjOePDf&TFk,{phTWKM837>%livWx^,Nqo@yHY]9Fh82R)(K' );
define( 'NONCE_KEY',         '28B5WC5k(w>A!`AU=Pz`N.lR<lXh7{z6fY2_bj/?{x|jTqO8&l/ONNS{a]IGk.Cv' );
define( 'AUTH_SALT',         '_OVJU )HUvuQ](md@#<sfq}9[D2H9v[}HVKc.gv|&un4nvrauHE#Z9$k+0}dKob;' );
define( 'SECURE_AUTH_SALT',  'DvZ8c)%cXGMCk$IY$led=GtKWeD6o9,;sMm%-NCB*<4i$l!SOn];}`_%oibZr`|#' );
define( 'LOGGED_IN_SALT',    'teF.9QPzx4LJeR;eRgY3UA=Ls896<-;2u2>PNJ3]B42x%ye|[R}2&e0Q+vA@BrHa' );
define( 'NONCE_SALT',        'frzA?]Nl5NF_id7eH}a~;j:IJ86*E 4)7?uol,+Qzp}(VNo,MuXOH,JF<_x+},rc' );
define( 'WP_CACHE_KEY_SALT', 'LPE1S~NfAp#;c[|M^c[9LZU,QJQoRUW3e?WnT<!$w.-O+R~}[yyNL1A*6wDry1%B' );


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

//define( 'WP_DEBUG', true );
//define( 'WP_DEBUG_LOG', true );
//define( 'WP_DEBUG_DISPLAY', true ); 

//define( 'FS_METHOD', 'direct' );
//define( 'COOKIEHASH', '9477561820e6068a9af67a74c651b6c4' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';