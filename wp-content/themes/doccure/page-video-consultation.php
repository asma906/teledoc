<?php
/*
Template Name: Video Consultation
*/

get_header();

// Load Composer autoloader
require_once ABSPATH . 'vendor/autoload.php';
use Firebase\JWT\JWT;

// --- 1. Get booking ID from URL
$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
if (!$booking_id) { 
    echo '<p>No booking selected.</p>'; 
    get_footer(); 
    exit; 
}

// --- 2. Get doctor and patient info from booking
$doctor_id  = get_post_meta($booking_id, '_doctor_user', true);
$patient_id = get_post_meta($booking_id, '_patient_user', true);
if (!$doctor_id || !$patient_id) { 
    echo '<p>Invalid booking or missing doctor/patient info.</p>'; 
    get_footer(); 
    exit; 
}

// Get current logged-in user
$current_user_id = get_current_user_id();
$is_doctor = ($current_user_id == $doctor_id);
$is_patient = ($current_user_id == $patient_id);

// Determine display name and email for JWT context
if ($is_doctor) {
    $user_name  = get_the_author_meta('display_name', $doctor_id);
    $user_email = get_the_author_meta('user_email', $doctor_id);
    $moderator  = true;
} elseif ($is_patient) {
    $user_name  = get_the_author_meta('display_name', $patient_id);
    $user_email = get_the_author_meta('user_email', $patient_id);
    $moderator  = false;
} else {
    echo '<p>You are not authorized to join this meeting.</p>'; 
    get_footer(); 
    exit;
}

// --- 3. JaaS credentials
$appID    = 'vpaas-magic-cookie-ebb15d6c93094567846d7319c75b8cb9';
$apiKeyID = 'vpaas-magic-cookie-ebb15d6c93094567846d7319c75b8cb9/f9b58f';
$privateKeyPath = WP_CONTENT_DIR . '/secure_keys/jaas_private_key.pem';

if (!file_exists($privateKeyPath)) { 
    echo '❌ Private key file not found.'; 
    get_footer(); 
    exit; 
}
$privateKey = file_get_contents($privateKeyPath);

// --- 4. Determine meeting room
$room_name = get_post_meta($booking_id, '_meeting_room', true);
if (!$room_name && !empty($_GET['room'])) {
    $room_name = preg_replace('/[^A-Za-z0-9_-]/', '', $_GET['room']); // sanitize
}
if (!$room_name) {
    $room_name = 'booking_'.$booking_id; // fallback
    update_post_meta($booking_id, '_meeting_room', $room_name);
}

// --- 5. Generate JWT
$now = time();
$payload = [
    'aud' => 'jitsi',
    'iss' => 'chat',
    'sub' => $appID,
    'room'=> $room_name,
    'nbf' => $now,
    'iat' => $now,
    'exp' => $now + 7200, // 2 hours
    'context' => [
        'user' => [
            'moderator' => $moderator,
            'name'      => $user_name,
            'id'        => $current_user_id,
            'email'     => $user_email,
        ],
    ],
];
$jwt = JWT::encode($payload, $privateKey, 'RS256', $apiKeyID);

?>

<!-- --- 6. Meeting container -->
<div id="jaas-container" style="height:100vh;width:100%"></div>

<!-- --- 7. Load JaaS API -->
<script src="https://8x8.vc/external_api.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new JitsiMeetExternalAPI('8x8.vc', {
        roomName: '<?= $room_name ?>',
        parentNode: document.querySelector('#jaas-container'),
        jwt: '<?= $jwt ?>',
        configOverwrite: {
            startWithAudioMuted: true,
            startWithVideoMuted: true
        },
        interfaceConfigOverwrite: {
            TOOLBAR_BUTTONS: [
                'microphone', 'camera', 'desktop', 'fullscreen', 
                'hangup', 'chat', 'participants'
            ]
        }
    });
});
</script>

<?php get_footer(); ?>
