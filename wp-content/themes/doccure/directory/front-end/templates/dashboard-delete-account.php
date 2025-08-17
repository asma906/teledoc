<?php 
/**
 *
 * The template part for displaying the template to delete account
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
$reasons		 = doccure_get_account_delete_reasons();
?>
 

 <div class="border-bottom pb-3 mb-3">
   <h5 class="mb-0"><?php esc_html_e('Delete Account', 'doccure'); ?></h5>
 </div>

 		<fieldset>
			<div class="form-group form-group-half">
				<input type="password" name="delete[password]" class="form-control" placeholder="<?php esc_attr_e('Enter Password','doccure');?>">
			</div>
			<div class="form-group form-group-half">
				<input type="password" name="delete[retype]" class="form-control" placeholder="<?php esc_attr_e('Retype Password','doccure');?>">
			</div>
			<div class="form-group">
				<span class="dc-select">
					<select name="delete[reason]">
						<option value=""><?php esc_html_e('Select Reason to Leave','doccure');?></option>
						<?php foreach( $reasons as $key => $value ){?>
							<option value="<?php echo esc_attr($key);?>"><?php echo esc_html($value);?></option>
						<?php }?>
					</select>
				</span>
			</div>
			<div class="form-group">
				<textarea name="delete[description]" class="form-control" placeholder="<?php esc_attr_e('Description (Optional)','doccure');?>"></textarea>
			</div>
		</fieldset>
 
