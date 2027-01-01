<?php
/**
 * Front-end story submissions for Newspulse.
 *
 * @package Newspulse
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Process a visitor story submission. Every visitor submission is saved as
 * pending review and can only be published by an authorised editor.
 */
function newspulse_handle_story_submission() {
    if ( empty( $_POST['newspulse_story_submit'] ) ) { return; }
    if ( ! isset( $_POST['newspulse_story_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['newspulse_story_nonce'] ) ), 'newspulse_submit_story' ) ) {
        return;
    }
    // Honeypot field: silently reject likely automated spam.
    if ( ! empty( $_POST['np_website'] ) ) { return; }

    $title   = sanitize_text_field( wp_unslash( $_POST['np_story_title'] ?? '' ) );
    $name    = sanitize_text_field( wp_unslash( $_POST['np_author_name'] ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['np_author_email'] ?? '' ) );
    $content = wp_kses_post( wp_unslash( $_POST['np_story_content'] ?? '' ) );
    $errors  = array();

    if ( '' === $title ) { $errors[] = __( 'Please enter a story headline.', 'newspulse' ); }
    if ( '' === $name ) { $errors[] = __( 'Please enter your name.', 'newspulse' ); }
    if ( ! is_email( $email ) ) { $errors[] = __( 'Please enter a valid email address.', 'newspulse' ); }
    if ( '' === trim( wp_strip_all_tags( $content ) ) ) { $errors[] = __( 'Please write your story before submitting.', 'newspulse' ); }

    if ( ! empty( $errors ) ) {
        $GLOBALS['newspulse_story_form_errors'] = $errors;
        return;
    }

    $post_id = wp_insert_post(
        array(
            'post_type'      => 'post',
            'post_status'    => 'pending',
            'post_title'     => $title,
            'post_content'   => $content,
            'post_author'    => get_current_user_id(),
            'comment_status' => 'closed',
        ),
        true
    );

    if ( is_wp_error( $post_id ) ) {
        $GLOBALS['newspulse_story_form_errors'] = array( __( 'We could not submit your story right now. Please try again.', 'newspulse' ) );
        return;
    }

    update_post_meta( $post_id, '_newspulse_submitter_name', $name );
    update_post_meta( $post_id, '_newspulse_submitter_email', $email );

    $admin_email = get_option( 'admin_email' );
    wp_mail(
        $admin_email,
        sprintf( __( '[Newspulse] Story awaiting review: %s', 'newspulse' ), $title ),
        sprintf( __( "A visitor has submitted a story for review.\n\nHeadline: %1$s\nSubmitted by: %2$s\nEmail: %3$s\n\nReview it in WordPress under Posts > All Posts > Pending.", 'newspulse' ), $title, $name, $email )
    );

    $redirect = add_query_arg( 'story-submitted', '1', get_permalink() );
    wp_safe_redirect( $redirect );
    exit;
}
add_action( 'template_redirect', 'newspulse_handle_story_submission' );

/** Display the public story submission form. */
function newspulse_story_submission_form() {
    $output = '<div class="np-story-submit">';
    if ( isset( $_GET['story-submitted'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['story-submitted'] ) ) ) {
        $output .= '<div class="np-story-success" role="status">' . esc_html__( 'Thank you! Your story has been sent to our editorial team. It will be published only after admin approval.', 'newspulse' ) . '</div>';
    }

    if ( ! empty( $GLOBALS['newspulse_story_form_errors'] ) && is_array( $GLOBALS['newspulse_story_form_errors'] ) ) {
        $output .= '<div class="np-story-errors" role="alert"><ul>';
        foreach ( $GLOBALS['newspulse_story_form_errors'] as $error ) {
            $output .= '<li>' . esc_html( $error ) . '</li>';
        }
        $output .= '</ul></div>';
    }

    $output .= '<p class="np-story-intro">' . esc_html__( 'Have a news tip, report, opinion or community story? Send it to our editorial team. All submissions are reviewed before publication.', 'newspulse' ) . '</p>';
    $output .= '<form class="np-story-form" method="post" action="' . esc_url( get_permalink() ) . '">';
    $output .= wp_nonce_field( 'newspulse_submit_story', 'newspulse_story_nonce', true, false );
    $output .= '<p><label for="np-story-title">' . esc_html__( 'Story Headline', 'newspulse' ) . ' <span>*</span></label><input id="np-story-title" name="np_story_title" type="text" maxlength="180" required></p>';
    $output .= '<p><label for="np-author-name">' . esc_html__( 'Your Name', 'newspulse' ) . ' <span>*</span></label><input id="np-author-name" name="np_author_name" type="text" maxlength="100" required></p>';
    $output .= '<p><label for="np-author-email">' . esc_html__( 'Email Address', 'newspulse' ) . ' <span>*</span></label><input id="np-author-email" name="np_author_email" type="email" maxlength="190" required></p>';
    $output .= '<p><label for="np-story-content">' . esc_html__( 'Your Story', 'newspulse' ) . ' <span>*</span></label><textarea id="np-story-content" name="np_story_content" rows="10" required></textarea></p>';
    $output .= '<p class="np-story-honeypot" aria-hidden="true"><label for="np-website">Website</label><input id="np-website" name="np_website" type="text" tabindex="-1" autocomplete="off"></p>';
    $output .= '<p class="np-story-submit-button"><button type="submit" name="newspulse_story_submit" value="1">' . esc_html__( 'Submit Story for Review', 'newspulse' ) . '</button></p>';
    $output .= '<p class="np-story-notice">' . esc_html__( 'Please note: sending a story does not guarantee publication. Our admin team must review and approve it first.', 'newspulse' ) . '</p>';
    $output .= '</form></div>';
    return $output;
}
add_shortcode( 'newspulse_submit_story', 'newspulse_story_submission_form' );

/** Create the Submit a Story page automatically if it does not exist. */
function newspulse_create_story_submission_page() {
    $page = get_page_by_path( 'submit-story' );
    if ( ! $page ) {
        wp_insert_post(
            array(
                'post_type'      => 'page',
                'post_status'    => 'publish',
                'post_title'     => __( 'Submit a Story', 'newspulse' ),
                'post_name'      => 'submit-story',
                'post_content'   => '[newspulse_submit_story]',
                'comment_status' => 'closed',
            )
        );
    }
}
add_action( 'init', 'newspulse_create_story_submission_page', 20 );
