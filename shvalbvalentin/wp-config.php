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
define( 'DB_NAME', 'wpdb' );

/** Database username */
define( 'DB_USER', 'sv' );

/** Database password */
define( 'DB_PASSWORD', 'shvalb181186$' );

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
define( 'AUTH_KEY',         '~vy70!,0p=P^}XdR(e[RH:{1IE0qPu[AKge,CYqVe{`z`dfR-BGm2 b.W!h]n-rH' );
define( 'SECURE_AUTH_KEY',  '1cvdS$=ta+gBL)#CeqA-]O2|nf?(K9ckC9x>:r;i(nRk=nt8gH@h#k$<z[C?$MQ+' );
define( 'LOGGED_IN_KEY',    'G(pvUi<$;=|oq|bmaZwd,G-BA7~xL-h0J1SqtHPYp*4qEY M3Bv?g0f&Vk0$ BJM' );
define( 'NONCE_KEY',        '9O:%q,Q$XMx,631%aB.&Q0UEev:9Zwu.fG$[bjOE^B81dQ&z0-B2kz5c/mNe^->t' );
define( 'AUTH_SALT',        '8k*4(UYbsP2DK`UUP3&QNt=KaD)EJ*BzuPr/pZ#c?=KIlL2#/@hsxV9G_ii4[]g(' );
define( 'SECURE_AUTH_SALT', 'j%Z]l+W,hx4.C aNjt)4{MR-=x5w<o#Uj^h0*s2(.<x(V^9C?{3YEd/1YY4p)S4n' );
define( 'LOGGED_IN_SALT',   ']:QnD1q mO~S2W*bH-f/pK28|46A9tr({+U{SjOR^**J-[t@ZGr!UK>*zRXDGs_z' );
define( 'NONCE_SALT',       'pA>S}uGH@|PR]y4Nb1!|[G%M9+d3gG?UVyEBqi=G >87vWh;hP{L:+1<@HfAD1Aa' );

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
