<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/../' );
}

$GLOBALS['wpmg_test_posts']      = array();
$GLOBALS['wpmg_test_post_meta']  = array();
$GLOBALS['wpmg_test_is_front']   = false;
$GLOBALS['wpmg_test_is_home']    = false;
$GLOBALS['wpmg_test_is_admin']   = false;

function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
function remove_action( $hook, $callback, $priority = 10 ) {}

function trailingslashit( $value ) {
	return rtrim( (string) $value, '/\\' ) . '/';
}

function home_url( $path = '' ) {
	$base = 'https://example.com';
	$path = ltrim( (string) $path, '/' );
	return $path === '' ? $base : $base . '/' . $path;
}

function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function is_singular( $post_types = '' ) {
	return false;
}

function is_front_page() {
	return ! empty( $GLOBALS['wpmg_test_is_front'] );
}

function is_home() {
	return ! empty( $GLOBALS['wpmg_test_is_home'] );
}

function current_user_can( $capability ) {
	return ! empty( $GLOBALS['wpmg_test_is_admin'] );
}

function get_queried_object_id() {
	return 0;
}

function get_post( $post = null ) {
	return null;
}

function get_posts( $args = array() ) {
	return $GLOBALS['wpmg_test_posts'];
}

function get_post_meta( $post_id, $key = '', $single = false ) {
	return $GLOBALS['wpmg_test_post_meta'][ $post_id ][ $key ] ?? ( $single ? '' : array() );
}

require_once __DIR__ . '/../includes/class-bot-detector.php';
require_once __DIR__ . '/../includes/class-seo-manager.php';
