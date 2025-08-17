<?php 
/**
 *
 * The template part for displaying the articles
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user, $wp_roles, $userdata, $post;
$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$add_schedule		= doccure_Profile_Menu::doccure_profile_menu_link('manage-schedule', $user_identity, true,'add-schedule');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'schedule-listings';
?>
  

<?php
  if( !empty( $mode ) && $mode =='add-schedule' ) {
get_template_part('directory/front-end/templates/doctors_staff/dashboard', 'schedule-add'); 
} else if (!empty( $mode ) && $mode =='schedule-listings') {
 	get_template_part('directory/front-end/templates/doctors_staff/dashboard', 'schedule-list'); 
} else if (!empty( $mode ) && $mode =='edit-schedule') {
	get_template_part('directory/front-end/templates/doctors_staff/dashboard', 'schedule-edit'); 
} 
?>
 

