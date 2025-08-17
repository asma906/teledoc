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
$add_clinic 		= doccure_Profile_Menu::doccure_profile_menu_link('manage-clinics', $user_identity, true,'add-clinic');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'clinics-listings';
?>
  

<?php
  if( !empty( $mode ) && $mode =='add-clinic' ) {
get_template_part('directory/front-end/templates/doctors/dashboard', 'clinics-add'); 
} else if (!empty( $mode ) && $mode =='clinics-listings') {
 
	get_template_part('directory/front-end/templates/doctors/dashboard', 'clinics-list'); 
} else if (!empty( $mode ) && $mode =='edit-clinic') {
 
	get_template_part('directory/front-end/templates/doctors/dashboard', 'clinics-edit'); 
} 
?>
 

