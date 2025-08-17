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
$add_doctor_link		= doccure_Profile_Menu::doccure_profile_menu_link('manage-doctors', $user_identity, true,'add-doctor');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'doctors-listings';
?>
  
 
<?php
 
if( !empty( $mode ) && $mode =='add-doctor' ) {
get_template_part('directory/front-end/templates/doctors/dashboard', 'doctor-add'); 
} else if (!empty( $mode ) && $mode =='doctors-listings') {
 	get_template_part('directory/front-end/templates/doctors/dashboard', 'doctor-list'); 
} else if (!empty( $mode ) && $mode =='edit-doctor') {
 	get_template_part('directory/front-end/templates/doctors/dashboard', 'doctor-edit'); 
} 
?>