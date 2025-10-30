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
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'mysql' );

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
define( 'AUTH_KEY',         'J)<m85Lsvap X:aca}Hfwv$QY*VF~9,1d/8eBfOHPY|D6ecW&;sb2@L4H?Ji7T=A' );
define( 'SECURE_AUTH_KEY',  'I%kT[+%5-My?vIN%1eu+bx $yzH{;]/QZ_FX{Lx}<U`h0J6r~RQ$3m8!%(T`>Q.^' );
define( 'LOGGED_IN_KEY',    ')}[`o<1}B!wQ5eV @`:;{1Klf<-1O|?g|@We&Bv}W32$uiK5|}afaiMb|-98q7D^' );
define( 'NONCE_KEY',        'CV{SR)|KqNS4LoLe#.$i$ML0A`GRA$v,*^SjcifFA(Znq]zg,;X9LdH_&ieeyH=?' );
define( 'AUTH_SALT',        'I`8#:Jzc,kZ~1trU:=k^45&Kl/dL<**~xaR4KYve8)Dz  =mSA2-:D,3F/=u#;S%' );
define( 'SECURE_AUTH_SALT', '}r6`D~UX6z1[Pu`&zs%%}05L#|i} e h6y&7i9gb[:u_QaCXG!Ro-DTg)|U0qip3' );
define( 'LOGGED_IN_SALT',   'xAwGOLJ%2q4%}tU>?!H&::Ff,;`;lK~D=VL?a%qio8^HHqf0v|f4kNo@c](Ja#yZ' );
define( 'NONCE_SALT',       'Xew@~nUam+uje&_T^AAnnb)XreAn^a!3d|8^;HeQK2}sb:03Qn&=qDuTK;Xh7= 1' );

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
