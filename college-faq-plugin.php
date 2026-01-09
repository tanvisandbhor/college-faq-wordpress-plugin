<?php
/**
 * Plugin Name: College FAQ Plugin
 * Description: Manage and display college FAQs using a shortcode.
 * Version: 1.0
 * Author: Tanvi Sandbhor
 */

if (!defined('ABSPATH')) {
    exit;
}
// Register FAQ Custom Post Type
function cfp_register_faq_post_type() {
    register_post_type('faq', array(
        'labels' => array(
            'name' => 'FAQs',
            'singular_name' => 'FAQ'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-editor-help',
        'supports' => array('title', 'editor'),
    ));
}

add_action('init', 'cfp_register_faq_post_type');
// Shortcode to display FAQs
function cfp_faq_shortcode() {
    $args = array(
        'post_type' => 'faq',
        'posts_per_page' => -1
    );

    $faq_query = new WP_Query($args);

    $output = '<div class="college-faq">';

    if ($faq_query->have_posts()) {
        while ($faq_query->have_posts()) {
            $faq_query->the_post();
            $output .= '<h3>' . esc_html(get_the_title()) . '</h3>';
            $output .= '<p>' . esc_html(get_the_content()) . '</p>';
        }
    } else {
        $output .= '<p>No FAQs available.</p>';
    }

    wp_reset_postdata();

    $output .= '</div>';

    return $output;
}

add_shortcode('college_faq', 'cfp_faq_shortcode');

