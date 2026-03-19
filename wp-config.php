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
define( 'DB_NAME', 'sparkle_n_shine' );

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
define( 'AUTH_KEY',         'G0uxcGH6l^Uapu:_7D|{b0Xb%0|d4cpbSw*%`m+OEhVJ-x>2E#&,v9yCtA,W|046' );
define( 'SECURE_AUTH_KEY',  'Y#OyH`fVlTDaUC# .$U#:1#:,1N6deT3<C)[&$&K6`E&+Suy!v~@GtII18>Z=<Xx' );
define( 'LOGGED_IN_KEY',    '2cuJvsH:1rFk=a%;/!@Efgy*q^;c:6X;PG$X<`N7D0nC8D]*Rjdh}x`AL  eMHFu' );
define( 'NONCE_KEY',        '^Z;C$wV?n3f^D`xCu1LmAON%OQWfi?JqX%k{u0qB5-OnF(~j(h:~(@@wM)WOh;48' );
define( 'AUTH_SALT',        'il0z.EjE3:K]/l&Juz0V$Pi.pE62}`0:L{L_^RU{1y,+Qfv[cDbgY$@s9y6kmBd;' );
define( 'SECURE_AUTH_SALT', '`[A7jHzH2>,_iwoSOzCQ_P16;0C uuH0Nwdl0)gtQ+9.W&2wL^G}[`U{Odd1JIxU' );
define( 'LOGGED_IN_SALT',   'O&?VSW^TZ],T!)3hfdb0g9<:C<[IjQzqzB9+{:MTq8%f70xNT5~~)zm BQ~u`os{' );
define( 'NONCE_SALT',       '*.7O<<k$lr:yrvdjSN0o)(R$?;$nif0}} Ba}L{VCPv<%+oYBw{%96=F^o*f[#_w' );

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
