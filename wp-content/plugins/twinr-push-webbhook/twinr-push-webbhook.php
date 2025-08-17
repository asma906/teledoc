<?php
/*
Plugin Name: Twinr Push Token Webhook
Description: Stores Twinr device tokens for personalized push notifications.
Version: 1.0
Author: Your Name
*/

add_action('rest_api_init', function () {
    register_rest_route('twinr/v1', '/push-token', array(
        'methods' => 'POST',
        'callback' => 'handle_twinr_push_token',
        'permission_callback' => '__return_true',
    ));
});

function handle_twinr_push_token($request) {
    $data = $request->get_json_params();
    $token = sanitize_text_field($data['token']);
    $email = sanitize_email($data['email_address']);
    $platform = sanitize_text_field($data['platform']);

    if ($email && $token) {
        $user = get_user_by('email', $email);
        if ($user) {
            update_user_meta($user->ID, 'twinr_device_token', $token);
            update_user_meta($user->ID, 'twinr_device_platform', $platform);
        }
    }

    return new WP_REST_Response(['status' => 'success'], 200);
}
