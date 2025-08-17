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
$profile_details_url 		= doccure_Profile_Menu::doccure_profile_menu_link('profile', $user_identity, true,'settings');

$manage_url 		= doccure_Profile_Menu::doccure_profile_menu_link('account-settings', $user_identity, true,'manage');
$password_url		= doccure_Profile_Menu::doccure_profile_menu_link('account-settings', $user_identity, true,'password');
$remove_account_url			= doccure_Profile_Menu::doccure_profile_menu_link('account-settings', $user_identity, true,'delete');
$emails_notification_url	= doccure_Profile_Menu::doccure_profile_menu_link('account-settings', $user_identity, true,'emails');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'settings';

?>
<!-- <div class="dc-dashboardboxtitle">
	<h2><?php esc_html_e('Profile Settings Patient','doccure');?></h2>
</div> -->

<nav class="settings-tab mb-1">
								<ul class="nav nav-tabs-bottom" role="tablist">
									 <li class="nav-item" role="presentation">
									 <a class="nav-link <?php echo !empty( $mode ) && $mode === 'settings' ? 'active' : '';?>" href="<?php echo esc_url( $profile_details_url );?>"><?php esc_html_e('Profile', 'doccure'); ?></a>
									 </li>
									  <li class="nav-item" role="presentation">
										<a class="nav-link <?php echo !empty( $mode ) && $mode === 'password' ? 'active' : '';?>" href="<?php echo esc_url( $password_url );?>"><?php esc_html_e('Change Password', 'doccure'); ?></a>
									 </li>
									 <li class="nav-item" role="presentation">
										 <a class="nav-link <?php echo !empty( $mode ) && $mode === 'emails' ? 'active' : '';?>" href="<?php echo esc_url( $emails_notification_url );?>"><?php esc_html_e('Email Notification', 'doccure'); ?></a>
									 </li>
									 <li class="nav-item" role="presentation">
										 <a class="nav-link <?php echo !empty( $mode ) && $mode === 'delete' ? 'active' : '';?>" href="<?php echo esc_url( $remove_account_url );?>"><?php esc_html_e('Delete Account', 'doccure'); ?></a>
									 </li>
								</ul>
							</nav>

<!-- <div class="dc-dashboardtabs">
	<ul class="dc-tabstitle nav navbar-nav">
		<li class="nav-item">
			<a class="<?php echo !empty( $mode ) && $mode === 'settings' ? 'active' : '';?>" href="<?php echo esc_url( $profile_details_url );?>">
				<?php esc_html_e('Personal Details', 'doccure'); ?>
			</a>
		</li>
	</ul>
</div> -->

