<?php 
/**
 *
 * The template part for displaying the template to display email settings
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user;
$user_identity 	 = $current_user->ID;
?>

<div class="border-bottom pb-3 mb-3">
										<h5 class="mb-0"><?php esc_html_e('Manage Email Notifications', 'doccure'); ?></h5>
 </div>
 
 
			<div class="dc-description">
				<p><?php esc_html_e('All the emails will be sent to the below email address','doccure');?></p>
			</div>
			<div class="dc-formtheme dc-userform mb-0">
				<fieldset>
					<div class="form-group form-disabeld1">
						<input type="text" name="useremail" class="form-control" placeholder="<?php echo esc_attr($current_user->user_email);?>">
					</div>
				</fieldset>
			</div>
	 
