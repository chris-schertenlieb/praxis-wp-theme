<?php
/**
 * PHPUnit bootstrap: unit tests for the theme's pure functions, with
 * WordPress functions stubbed by Brain Monkey. No WordPress install needed.
 *
 * @package Praxis
 */

require dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require __DIR__ . '/TestCase.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'PRAXIS_DIR', dirname( __DIR__, 2 ) . '/praxis' );
define( 'PRAXIS_URI', 'https://example.test/wp-content/themes/praxis' );
define( 'PRAXIS_VERSION', 'test' );
