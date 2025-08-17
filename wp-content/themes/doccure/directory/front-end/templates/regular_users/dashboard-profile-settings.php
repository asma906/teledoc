<?php
/**
 *
 * The template part for displaying the dashboard menu
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user, $wp_roles, $userdata, $post;
$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 = $linked_profile;
?>
 
<div class="">	
 	
	<form class="dc-user-profile" method="post">	
	<?php get_template_part('directory/front-end/templates/regular_users/dashboard', 'profile-settings-tabs'); ?>
 

				<div class="card">
	<div class="card-body">
	<div class="border-bottom pb-3 mb-3">
 <h5 class="mb-0"><?php esc_html_e('Profile Settings', 'doccure'); ?></h5>
 </div>

 <?php get_template_part('directory/front-end/templates/regular_users/dashboard', 'basics'); ?>
					<?php get_template_part('directory/front-end/templates/regular_users/dashboard', 'avatar'); ?>	

					<div class="dc-updatall-old modal-btn profile_save_button border-top pt-3 mt-3 text-end">
			<i class="ti-announcement"></i>
			<a class=" btn btn-md btn-primary-gradient rounded-pill dc-update-profile-patient" data-id="<?php echo esc_attr( $user_identity ); ?>" data-post="<?php echo esc_attr( $post_id ); ?>" href="javascript:;"><?php esc_html_e('Save Changes', 'doccure'); ?></a>
		</div>	
		
	</div>
	
</div>

		 
		
	</form>		
</div>
