<?php
/**
 *
 * The template part for displaying the dashboard education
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
$education 		 = array();
$am_awards		 = doccure_get_post_meta( $post_id,'am_award');
?>
 <div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
        
	<h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Awards', 'doccure'); ?></h3>

		<a href="javascript:;" class="btn btn-primary prime-btn dc-add_award"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	 
	<ul class="dc-awardaccordion accordion dc-award dc_educations_profile">
		<?php 
			if( !empty( $am_awards ) ) {
				$count_edu	= 1;
				foreach( $am_awards as $key => $val ) {
					if( $count_edu === 1 ) { $show = 'show'; }else { $show = '';}
					$count_edu ++;
					$title			= !empty( $val['title'] ) ? $val['title'] : '';
					$year			= !empty( $val['year'] ) ? $val['year'] : '';
					$description			= !empty( $val['description'] ) ? $val['description'] : ''; 
					 ?>
						<li class='user-accordion-item'>

<div id="accordioninnertitle<?php echo intval( $key );?>" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle<?php echo intval( $key );?>">
 <h3 class="mb-0"><?php echo esc_html( $title );?></h3>
   <span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
</div> 

	 
	<div class="dc-collapseexp collapse" id="innertitle<?php echo intval( $key );?>" aria-labelledby="accordioninnertitle<?php echo intval( $key );?>" data-parent="#accordion">
	<div class="row">

	<div class="col-md-6">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Award Name', 'doccure'); ?> <span class="text-danger">*</span></label>
			<input type="text" name="am_award[<?php echo intval($key);?>][title]" class="form-control" placeholder="<?php esc_attr_e('Award Name','doccure');?>" value="<?php echo esc_attr( $title );?>">
			</div>
</div> 


 

<div class="col-md-6">
		 <div class="mb-3">
			<label for="year" class="form-label"><?php esc_html_e('Year', 'doccure'); ?> <span class="text-danger">*</span></label>
			<div class="form-icon">
			<input type="text" name="am_award[<?php echo intval($key);?>][year]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Year','doccure');?>" value="<?php echo esc_attr($year);?>">
			<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>

			</div>
			</div>
</div> 
 <div class="col-md-12">
		 <div class="mb-3">
			<label for="description" class="form-label"><?php esc_html_e('Description ', 'doccure'); ?> <span class="text-danger">*</span></label>
			<textarea name="am_award[<?php echo intval($key);?>][description]" class="form-control" placeholder="<?php esc_attr_e('Description','doccure');?>" required><?php echo esc_html($description);?></textarea>
			</div>
</div>  

  

 


 

	</div>	
	
	 
	</div>
</li>
			<?php } ?>
		<?php } ?>		
	</ul>
</div>
<script type="text/template" id="tmpl-load-award">
	<li class='user-accordion-item'>

 	
	<div id="accordioninnertitle{{data.counter}}" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle{{data.counter}}">
                     <h3 class="mb-0"><?php esc_html_e('Award', 'doccure'); ?></h3>
  				     <span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
                   </div> 
 
		 
		<div class="dc-collapseexp collapse show" id="innertitle{{data.counter}}" aria-labelledby="accordioninnertitle{{data.counter}}" data-parent="#accordion">


		<div class="row">


		<div class="col-md-6">
                <div class="mb-3 ">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Award Name ', 'doccure'); ?></label>
					
					<input type="text" name="am_award[{{data.counter}}][title]" class="form-control" placeholder="<?php esc_attr_e('Award Name','doccure');?>">
					
					</div>
            </div> 

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Year ', 'doccure'); ?> </label>
					<div class="form-icon">
					<input type="text" name="am_award[{{data.counter}}][year]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Year','doccure');?>">
					<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
				</div>
					</div>
            </div> 
			 

			<div class="col-md-12">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Description ', 'doccure'); ?></label>
					<textarea name="am_award[{{data.counter}}][description]" class="form-control" placeholder="<?php esc_attr_e('Description','doccure');?>"></textarea>
					</div>
            </div>


	  
		 

  		</div> 
		</div>
	</li>
</script>
