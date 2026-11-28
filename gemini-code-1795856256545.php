<?php
/**
 * Plugin Name: WP Numeric Post-ID Slug Generator
 * Plugin URI: https://github.com/yourusername/wp-numeric-post-id-slug
 * Description: Automatically converts non-ASCII or long post titles into clean, SEO-friendly numeric Post-ID slugs upon publishing. Ideal for regional language portals.
 * Version: 1.0.0
 * Author: Ashish Makhijani
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Automatically update post slug to post ID when published.
 */
function wpnps_force_numeric_slug( $post_id, $post, $update ) {
    // Avoid infinite loops and ignore revisions or autosaves
    if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
        return;
    }

    // Only apply to standard posts when published
    if ( $post->post_type !== 'post' || $post->post_status !== 'publish' ) {
        return;
    }

    $numeric_slug = (string) $post_id;

    // Update slug only if it is not already the numeric ID
    if ( $post->post_name !== $numeric_slug ) {
        remove_action( 'save_post', 'wpnps_force_numeric_slug', 10 );

        wp_update_post( array(
            'ID'        => $post_id,
            'post_name' => $numeric_slug,
        ) );

        add_action( 'save_post', 'wpnps_force_numeric_slug', 10, 3 );
    }
}
add_action( 'save_post', 'wpnps_force_numeric_slug', 10, 3 );