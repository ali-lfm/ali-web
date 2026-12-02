<?php
/**
 * Automatic check of the theme rules written in CLAUDE.md.
 * Needs only PHP (no Composer, no WordPress): php tools/check.php [--base=origin/main]
 *
 * Fails (exit 1) when:
 *  - a PHP file has a syntax error,
 *  - theme.json is not valid JSON,
 *  - the block markup of a template, template part or pattern is unbalanced or has invalid JSON,
 *  - there is a hex colour outside theme.json (the palette tokens are the only colours),
 *  - a translatable string uses a text domain other than "ali",
 *  - a font or script is loaded from an external server,
 *  - with --base: CSS, patterns or scripts changed but the Version in style.css did not.
 *
 * @package ali
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$root     = dirname( __DIR__ );
$errors   = array();
$warnings = array();
$base     = null;
foreach ( $argv as $arg ) {
	if ( 0 === strpos( $arg, '--base=' ) ) {
		$base = substr( $arg, 7 );
	}
}

/** Files under the theme root matching a glob, relative paths. */
function ali_files( $root, $patterns ) {
	$out = array();
	foreach ( $patterns as $p ) {
		foreach ( glob( "$root/$p" ) as $f ) {
			$out[] = substr( $f, strlen( $root ) + 1 );
		}
	}
	sort( $out );
	return $out;
}

$php_files    = array_merge( array( 'functions.php' ), ali_files( $root, array( 'patterns/*.php', 'inc/*.php', 'tools/*.php' ) ) );
$markup_files = ali_files( $root, array( 'templates/*.html', 'parts/*.html' ) );
$theme_files  = array_merge(
	array( 'style.css', 'functions.php' ),
	ali_files( $root, array( 'patterns/*.php', 'inc/*.php', 'templates/*.html', 'parts/*.html', 'assets/js/*.js' ) )
);

// 1. PHP syntax.
foreach ( $php_files as $f ) {
	$out = array();
	$rc  = 0;
	exec( escapeshellarg( PHP_BINARY ) . ' -l ' . escapeshellarg( "$root/$f" ) . ' 2>&1', $out, $rc );
	if ( 0 !== $rc ) {
		$errors[] = "$f: error de sintaxis PHP: " . trim( implode( ' ', $out ) );
	}
}

// 2. theme.json.
json_decode( (string) file_get_contents( "$root/theme.json" ) );
if ( JSON_ERROR_NONE !== json_last_error() ) {
	$errors[] = 'theme.json: JSON no válido (' . json_last_error_msg() . ')';
}

/** Check block comments are balanced and their JSON valid. Returns a list of problems. */
function ali_check_blocks( $markup ) {
	$problems = array();
	preg_match_all( '/<!-- wp:([a-z0-9\/-]+)(?: (\{.*?\}))? (\/)?-->/', $markup, $open, PREG_SET_ORDER );
	$count = array();
	foreach ( $open as $m ) {
		if ( ! empty( $m[2] ) && null === json_decode( $m[2] ) ) {
			$problems[] = "JSON de bloque no válido en wp:{$m[1]}";
		}
		if ( empty( $m[3] ) ) {
			$count[ $m[1] ] = ( $count[ $m[1] ] ?? 0 ) + 1;
		}
	}
	preg_match_all( '/<!-- \/wp:([a-z0-9\/-]+) -->/', $markup, $close );
	$closed = array_count_values( $close[1] );
	foreach ( $count as $name => $n ) {
		if ( ( $closed[ $name ] ?? 0 ) !== $n ) {
			$problems[] = "bloques wp:$name sin cerrar o de más (" . $n . ' abren, ' . ( $closed[ $name ] ?? 0 ) . ' cierran)';
		}
	}
	foreach ( array_diff_key( $closed, $count ) as $name => $n ) {
		$problems[] = "cierre de wp:$name sin apertura";
	}
	foreach ( array( 'div', 'section', 'header', 'footer', 'main', 'nav', 'figure', 'ul' ) as $tag ) {
		$o = preg_match_all( "/<$tag(\s[^>]*)?>/", $markup );
		$c = substr_count( $markup, "</$tag>" );
		if ( $o !== $c ) {
			$problems[] = "etiquetas <$tag> desbalanceadas ($o abren, $c cierran)";
		}
	}
	return $problems;
}

// 3. Block markup: static files.
foreach ( $markup_files as $f ) {
	foreach ( ali_check_blocks( (string) file_get_contents( "$root/$f" ) ) as $p ) {
		$errors[] = "$f: $p";
	}
}

// 3b. Block markup: patterns are rendered with minimal stand-ins for the WordPress functions they use.
define( 'ABSPATH', $root . '/' );
function __( $s ) { return $s; }
function esc_html__( $s ) { return htmlspecialchars( $s ); }
function esc_attr__( $s ) { return htmlspecialchars( $s ); }
function esc_html( $s ) { return htmlspecialchars( $s ); }
function esc_attr( $s ) { return htmlspecialchars( $s ); }
function esc_url( $s ) { return $s; }
function esc_html_e( $s ) { echo htmlspecialchars( $s ); }
function esc_attr_e( $s ) { echo htmlspecialchars( $s ); }
function get_theme_file_uri( $p ) { return '/' . $p; }
function get_theme_file_path( $p ) { return ABSPATH . $p; }
function wp_parse_args( $a, $d ) { return array_merge( $d, $a ); }
if ( is_file( "$root/inc/sections.php" ) ) {
	require_once "$root/inc/sections.php";
}
foreach ( ali_files( $root, array( 'patterns/*.php' ) ) as $f ) {
	try {
		ob_start();
		include "$root/$f";
		$markup = ob_get_clean();
	} catch ( Throwable $e ) {
		ob_end_clean();
		$warnings[] = "$f: no se ha podido comprobar el marcado (usa algo de WordPress que no se simula: " . $e->getMessage() . ')';
		continue;
	}
	foreach ( ali_check_blocks( $markup ) as $p ) {
		$errors[] = "$f: $p";
	}
}

// 4. Colours: only palette tokens. Hex colours belong in theme.json alone.
foreach ( $theme_files as $f ) {
	$lines = file( "$root/$f" );
	foreach ( $lines as $i => $line ) {
		if ( preg_match( '/(?<![&\w])#(?:[0-9a-fA-F]{8}|[0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b(?![\w-])/', $line, $m ) ) {
			$errors[] = $f . ':' . ( $i + 1 ) . ': color en hex (' . $m[0] . '); usa un token de la paleta';
		}
	}
}

// 5. Text domain.
foreach ( $php_files as $f ) {
	if ( 0 === strpos( $f, 'tools/' ) ) {
		continue;
	}
	$code = (string) file_get_contents( "$root/$f" );
	if ( preg_match_all( "/\b(?:__|_e|esc_html__|esc_attr__|esc_html_e|esc_attr_e)\(\s*(?:'(?:[^'\\\\]|\\\\.)*'|\"(?:[^\"\\\\]|\\\\.)*\")\s*,\s*['\"]([^'\"]+)['\"]/s", $code, $m ) ) {
		foreach ( array_unique( $m[1] ) as $domain ) {
			if ( 'ali' !== $domain ) {
				$errors[] = "$f: dominio de traducción '{$domain}' (debe ser 'ali')";
			}
		}
	}
}

// 6. Nothing loaded from external servers (fonts and scripts live in the theme).
foreach ( $theme_files as $f ) {
	if ( preg_match( '#(fonts\.googleapis\.com|fonts\.gstatic\.com|cdnjs\.cloudflare\.com|unpkg\.com|cdn\.jsdelivr\.net|code\.jquery\.com)#', (string) file_get_contents( "$root/$f" ), $m ) ) {
		$errors[] = "$f: carga recursos de un servidor externo ({$m[1]})";
	}
}

// 7. Version bump (only against a base branch).
if ( null !== $base ) {
	$read_version = function ( $css ) {
		return preg_match( '/^Version:\s*(\S+)/m', $css, $m ) ? $m[1] : null;
	};
	$changed = array();
	exec( 'git -C ' . escapeshellarg( $root ) . ' diff --name-only ' . escapeshellarg( $base ) . '...HEAD 2>&1', $changed, $rc );
	if ( 0 !== $rc ) {
		$warnings[] = "No se ha podido comparar con $base; no se comprueba la versión.";
	} else {
		$needs = array_filter(
			$changed,
			function ( $f ) {
				return 'style.css' === $f || 0 === strpos( $f, 'patterns/' ) || 0 === strpos( $f, 'inc/' ) || 0 === strpos( $f, 'assets/js/' ) || 'theme.json' === $f;
			}
		);
		$old = array();
		exec( 'git -C ' . escapeshellarg( $root ) . ' show ' . escapeshellarg( "$base:style.css" ) . ' 2>&1', $old );
		$before = $read_version( implode( "\n", $old ) );
		$after  = $read_version( (string) file_get_contents( "$root/style.css" ) );
		if ( $needs && $before === $after ) {
			$errors[] = "style.css: cambian CSS, patrones, scripts o theme.json pero la versión sigue en $after; súbela (CLAUDE.md, flujo de trabajo)";
		}
	}
}

foreach ( $warnings as $w ) {
	fwrite( STDOUT, "AVISO  $w\n" );
}
foreach ( $errors as $e ) {
	fwrite( STDOUT, "ERROR  $e\n" );
}
fwrite( STDOUT, sprintf( "%d error(es), %d aviso(s), %d ficheros PHP, %d de marcado.\n", count( $errors ), count( $warnings ), count( $php_files ), count( $markup_files ) ) );
exit( $errors ? 1 : 0 );
