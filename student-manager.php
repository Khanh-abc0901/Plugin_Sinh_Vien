<?php
/**
 * Plugin Name: Student Manager
 * Plugin URI: https://github.com/yourusername/student-manager
 * Description: Quản lý thông tin sinh viên với Custom Post Type, Meta Boxes và Shortcode.
 * Version: 1.0.0
 * Author: Antigravity AI
 * Author URI: https://google.com
 * Text Domain: student-manager
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define Constants
define( 'SM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include Logic Files
require_once SM_PLUGIN_DIR . 'includes/class-student-cpt.php';
require_once SM_PLUGIN_DIR . 'includes/class-student-meta.php';
require_once SM_PLUGIN_DIR . 'includes/class-student-shortcode.php';

/**
 * Enqueue Styles
 */
function sm_enqueue_styles() {
	wp_enqueue_style( 'sm-style', SM_PLUGIN_URL . 'assets/css/student-manager.css', array(), '1.0.0', 'all' );
}
add_action( 'wp_enqueue_scripts', 'sm_enqueue_styles' );

/**
 * Activation Hook
 */
register_activation_hook( __FILE__, 'sm_activate_plugin' );
function sm_activate_plugin() {
	// Register CPT manually on activation to ensure rewrite rules are flushed
	$student_cpt = new Student_CPT();
	$student_cpt->register_student_cpt();
	flush_rewrite_rules();
}
