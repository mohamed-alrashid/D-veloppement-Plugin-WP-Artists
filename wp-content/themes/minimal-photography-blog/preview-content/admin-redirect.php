<?php

/**
 * Minimal Photography Blog Admin Redirect and Dashboard Customization
 *
 * @package minimal-photography-blog
 */

// Add Minimal Photography Blog section to the top of Minimalio admin page
add_action( 'admin_init', 'minimal_photography_blog_modify_admin_output' );
function minimal_photography_blog_modify_admin_output() {
    add_action( 'admin_head', 'minimal_photography_blog_buffer_admin_page' );
}

function minimal_photography_blog_buffer_admin_page() {
    global $pagenow;
    if ( isset( $_GET['page'] ) && $_GET['page'] === 'minimalio-dashboard' ) {
        ob_start( 'minimal_photography_blog_inject_admin_content' );
    }
}

function minimal_photography_blog_inject_admin_content( $buffer ) {
    // Find the position after the h1 title
    $search = '<h1>' . __( 'Minimalio Dashboard', 'minimal-photography-blog' ) . '</h1>';
    $pos = strpos( $buffer, $search );

    if ( $pos !== false ) {
        $minimal_photography_blog_section = '
        <div class="minimalio-admin-card minimal-photography-blog-welcome-section">
            <div class="minimalio-two-columns">
                <div class="minimalio-column-text">
                    <h2>' . __( 'Welcome to Minimal Photography Blog!', 'minimal-photography-blog' ) . '</h2>
                    <p class="minimalio-moto">' . __( 'Child theme of Minimalio', 'minimal-photography-blog' ) . '</p>

                    <p>' . __( 'Minimal Photography Blog extends Minimalio with additional Theme Settings.', 'minimal-photography-blog' ) . '</p>

                    <p>' . __( 'Please, check out this tutorial for using this child theme.', 'minimal-photography-blog' ) . '</p>

                    <a href="https://minimalio.org/minimal-photography-blog-child-theme/" target="_blank" class="button button-primary">
                        ' . __( 'Minimal Photography Blog Tutorial', 'minimal-photography-blog' ) . '
                    </a>

                    <a href="https://rose.minimalio.org/"  target="_blank" class="button button-secondary">
                        ' . __( 'View Demo Site', 'minimal-photography-blog' ) . '
                    </a>
                </div>
                <div class="minimalio-column-video">

                    <img style="max-width:300px; float:right; border: 1px solid #e8e8e8;" src="' . esc_url( get_stylesheet_directory_uri() . '/screenshot.jpg' ) . '" style="" alt="' . esc_attr__( 'Minimal Photography Blog Theme Screenshot', 'minimal-photography-blog' ) . '">
                </div>
            </div>
        </div>';

        // Insert after the h1 title
        $insert_pos = $pos + strlen( $search );
        $buffer = substr_replace( $buffer, $minimal_photography_blog_section, $insert_pos, 0 );
    }

    return $buffer;
}
