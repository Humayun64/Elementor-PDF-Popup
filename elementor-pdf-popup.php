<?php
/**
 * Plugin Name: Elementor PDF Popup Widget
 * Description: Custom Elementor widget to show an image that opens a PDF in a popup using Google Drive iframe.
 * Version: 1.7
 * Author: Humayun Kabir
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Include widget class
function pdf_popup_widget_includes() {
    require_once __DIR__ . '/widget-pdf-popup.php';
}
add_action('elementor/widgets/register', 'pdf_popup_widget_includes');

// Enqueue frontend scripts and styles
function pdf_popup_enqueue_scripts() {
    // Enqueue CSS
    wp_enqueue_style('pdf-popup-style', plugin_dir_url(__FILE__) . 'style.css', [], '1.7.0');
    // Enqueue widget script
    wp_enqueue_script('pdf-popup-script', plugin_dir_url(__FILE__) . 'script.js', ['jquery'], '1.7.0', true);
}
add_action('wp_enqueue_scripts', 'pdf_popup_enqueue_scripts');

// Register widget with Elementor
function register_pdf_popup_widget($widgets_manager) {
    require_once __DIR__ . '/widget-pdf-popup.php';
    $widgets_manager->register(new \Elementor_PDF_Popup_Widget());
}
add_action('elementor/widgets/register', 'register_pdf_popup_widget');