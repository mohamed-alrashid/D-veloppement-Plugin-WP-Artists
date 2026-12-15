<?php

/**
 * Minimal Photography Blog Welcome Notice
 *
 * @package minimal-photography-blog
 */

// Add custom welcome notice for Minimal Photography Blog
add_action( 'after_switch_theme', 'minimal_photography_blog_set_activation_flag' );
add_action( 'admin_notices', 'minimal_photography_blog_welcome_notice' );
add_action( 'wp_ajax_minimal_photography_blog_dismiss_notice', 'minimal_photography_blog_dismiss_notice' );

// Hide parent theme's welcome notice when child theme is active
add_action( 'init', 'minimal_photography_blog_hide_parent_notice' );
function minimal_photography_blog_hide_parent_notice() {
    // Remove parent theme's welcome notice
    remove_action( 'admin_notices', 'minimalio_welcome_notice' );
}

function minimal_photography_blog_set_activation_flag() {
    set_transient( 'minimal_photography_blog_show_welcome_notice', true, WEEK_IN_SECONDS );
}


function minimal_photography_blog_welcome_notice() {
    $screen = get_current_screen();
    if ( $screen->id !== 'themes' ) {
        return;
    }

    if ( ! get_transient( 'minimal_photography_blog_show_welcome_notice' ) ) {
        return;
    }

    if ( get_user_meta( get_current_user_id(), 'minimal_photography_blog_dismissed_notice', true ) ) {
        return;
    }

    // Get current theme info
    $theme = wp_get_theme();
    $theme_name = $theme->get( 'Name' );
    $screenshot = $theme->get_screenshot();

    // Prepare welcome message
    $welcome_title = sprintf( __( 'Thank you for using %s!', 'minimal-photography-blog' ), $theme_name );
    $welcome_text = __( 'You are using a child theme based on Minimalio. Please checkout the Minimalio admin page, where you can find the demos, tutorials and more.', 'minimal-photography-blog' );
    $customizer_text = __( 'And please, also check out the video tutorial how to achieve the exact look of this theme!', 'minimal-photography-blog' );
    $screenshot_alt = sprintf( __( '%s Theme Screenshot', 'minimal-photography-blog' ), $theme_name );
    ?>
    <div class="notice notice-success is-dismissible minimalio-welcome-notice minimal-photography-blog-welcome-notice">
        <div class="minimalio-notice-content">
            <div class="minimalio-notice-text">
                <h1><?php echo esc_html( $welcome_title ); ?></h1>
                <p><?php echo esc_html( $welcome_text ); ?></p>
                <p><?php echo esc_html( $customizer_text ); ?></p>
                <div>
                    <a href="https://minimalio.org/minimal-photography-blog-child-theme/" target="_blank" class="button minimalio-premium-button">
                        <?php _e( 'How to Set Up Video Tutorial', 'minimal-photography-blog' ); ?>
                    </a>
                    <a href="<?php echo admin_url( 'admin.php?page=minimalio-dashboard' ); ?>" style="margin-top: 10px; margin-left: 10px;" class="button">
                        <?php _e( 'Minimalio Admin Page', 'minimal-photography-blog' ); ?>
                    </a>
                </div>
            </div>
            <?php if ( $screenshot ) : ?>
            <div class="minimalio-notice-image">
                <img src="<?php echo esc_url( $screenshot ); ?>" alt="<?php echo esc_attr( $screenshot_alt ); ?>">
            </div>
            <?php endif; ?>
        </div>
    </div>
        <script>
        jQuery(document).ready(function($) {
            $('.minimal-photography-blog-welcome-notice').on('click', '.notice-dismiss', function() {
                $.post(ajaxurl, {
                    action: 'minimal_photography_blog_dismiss_notice',
                    notice: 'minimal-photography-blog-welcome-notice',
                    nonce: '<?php echo wp_create_nonce( 'minimal_photography_blog_dismiss_notice' ); ?>'
                });
            });
        });
        </script>
    <?php
}

function minimal_photography_blog_dismiss_notice() {
    check_ajax_referer( 'minimal_photography_blog_dismiss_notice', 'nonce' );

    if ( isset( $_POST['notice'] ) && $_POST['notice'] === 'minimal-photography-blog-welcome-notice' ) {
        // Set user meta to permanently dismiss the notice for this user
        update_user_meta( get_current_user_id(), 'minimal_photography_blog_dismissed_notice', true );
        delete_transient( 'minimal_photography_blog_show_welcome_notice' );
        wp_die();
    }

    wp_die();
}