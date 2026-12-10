<?php

namespace ValkemediaDisableTrackbackSpam;

/*
Plugin Name: Valkemedia Disable trackback & spam
Plugin URI: https://valkemedia.nl/
Description: Disable comments, trackback & spam on all pages/post-types. Remove wp_generator tag from wp theme.
Version: 1.0.9
Update URI: https://github.com/wimwam/wp-disable-trackback-and-spam
Author: Wiebe-Jan Valkema
Author URI: https://valkemedia.nl/
Gemaakt door: WJ Valkema
License: GPLv2 or later
Text Domain: valkemedia
*/



if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly

class valkemedia_disable_trackback_and_spam
{
    /**
     * siteModule constructor.
     */
    public function __construct()
    {
        require_once __DIR__ . '/includes/class-github-updater.php';
        new GitHubUpdater(
            'wimwam/wp-disable-trackback-and-spam',
            plugin_basename(__FILE__),
            '1.0.9',
            'wp-disable-trackback-and-spam'
        );

        remove_action('wp_head', 'wp_generator');
        /**
         * comments blok uit menu halen
         */
        add_action('admin_init', function () {
            // Redirect any user trying to access comments page
            global $pagenow;

            if ($pagenow === 'edit-comments.php') {
                wp_redirect(admin_url());
                exit;
            }

            // Remove comments metabox from dashboard
            remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

            // Disable support for comments and trackbacks in post types
            foreach (get_post_types() as $post_type) {
                if (post_type_supports($post_type, 'comments')) {
                    remove_post_type_support($post_type, 'comments');
                    remove_post_type_support($post_type, 'trackbacks');
                }
            }
        });

        // Close comments on the front-end
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);

        // Hide existing comments
        add_filter('comments_array', '__return_empty_array', 10, 2);

        // Remove comments page in menu
        add_action('admin_menu', function () {
            remove_menu_page('edit-comments.php');
        });

        // Remove comments links from admin bar
        add_action('init', function () {
            if (is_admin_bar_showing()) {
                remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
            }
        });
        // Disable plugins auto-update email notifications .
        add_filter( 'auto_plugin_update_send_email', '__return_false' );

        // Disable themes auto-update email notifications.
        add_filter( 'auto_theme_update_send_email', '__return_false' );
    }
}

new valkemedia_disable_trackback_and_spam();