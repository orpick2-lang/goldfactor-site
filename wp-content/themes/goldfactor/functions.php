<?php
defined( 'ABSPATH' ) || exit;
define( 'GF_VER', '0.1.0' );
define( 'GF_DIR', get_template_directory() );
define( 'GF_URI', get_template_directory_uri() );
foreach ( array( 'helpers', 'setup', 'content-types', 'fields-config', 'fields', 'menu', 'find', 'listing', 'forms', 'performance', 'indexing', 'elementor', 'seed', 'permalinks', 'blocks', 'convert', 'meta', 'term-body', 'meet', 'retired', 'proof' ) as $gf_file ) {
	require GF_DIR . "/inc/$gf_file.php";
}
