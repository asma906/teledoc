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
$post_id 		= $linked_profile;
$education 		= array();

$am_education	= get_post_meta( $post_id,'am_education_data',true);
//print_r($am_education);
?>
 <div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
 
        <h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Education', 'doccure'); ?></h3>

		<a href="javascript:;" class="dc-add_education btn btn-primary prime-btn add-educations"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	<ul class=" dc-educations dc_educations_profile">
		<?php 
			if( !empty( $am_education ) ) {
				$count_edu	= 1;
				foreach( $am_education as $key => $val ) {
					 
					if( $count_edu === 1 ) { $show = 'show'; }else { $show = '';}
					$count_edu ++;
					$institute_name		= !empty( $val['institute_name'] ) ? $val['institute_name'] : '';
					$start_date			= !empty( $val['start_date'] ) ? $val['start_date'] : '';
					$ending_date		= !empty( $val['ending_date'] ) ? $val['ending_date'] : '';
					$degree_no_of_Years		= !empty( $val['degree_no_of_Years'] ) ? $val['degree_no_of_Years'] : '';
					$degree_title		= !empty( $val['degree_title'] ) ? $val['degree_title'] : '';
					$pstart_date		= !empty( $val['start_date'] ) ? date_i18n('F Y', strtotime($val['start_date'])) : '';
					$pending_date		= !empty( $val['ending_date'] ) ? date_i18n('F Y', strtotime($val['ending_date'])) : '';
					$degree_description	= !empty( $val['degree_description'] ) ? $val['degree_description'] : '';
					
					$end_date	= '';
					if( empty( $pending_date ) ){
						$end_date = esc_html__('Current', 'doccure');
					}
					
					if( !empty( $pstart_date ) ){
						$period = $pstart_date . ' - ' .$pending_date;		
					}
					
					if( $end_date == 'Current' ){
						$period = $end_date;
					} ?>
						<li class="user-accordion-item">

<div id="accordioninnertitle<?php echo intval( $key );?>" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle<?php echo intval( $key );?>">
<h3 class="mb-0"><?php echo esc_html( $institute_name );?> (<?php echo esc_attr($degree_title);?>)</h3>
<span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
</div> 

	 
	<div class="dc-collapseexp collapse" id="innertitle<?php echo intval( $key );?>" aria-labelledby="accordioninnertitle<?php echo intval( $key );?>" data-parent="#accordion">
	<div class="row">

	
<div class="col-md-6">
<div class="mb-3">
<label for="institute_name" class="form-label"><?php esc_html_e('Name of the Institution', 'doccure'); ?> <span class="text-danger">*</span></label>
<input type="text" name="am_education[<?php echo intval($key);?>][institute_name]" class="form-control" value="<?php echo esc_attr( $institute_name );?>" placeholder="<?php esc_attr_e('Name of the Institution','doccure');?>" required>
</div>
</div>  

<div class="col-md-6">
<div class="mb-3">
<label for="degree_title" class="form-label"><?php esc_html_e('Course', 'doccure'); ?> <span class="text-danger">*</span></label>
<input type="text" name="am_education[<?php echo intval($key);?>][degree_title]" class="form-control" placeholder="<?php esc_attr_e('Course','doccure');?>" value="<?php echo esc_attr($degree_title);?>" required>
</div>
</div> 



<div class="col-md-4">
<div class="mb-3">
<label for="start_date" class="form-label"><?php esc_html_e('Start Date', 'doccure'); ?> <span class="text-danger">*</span></label>
<div class="form-icon">
<input type="text" name="am_education[<?php echo intval($key);?>][start_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Start Date','doccure');?>" value="<?php echo esc_attr($start_date);?>" required>
<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
</div>
</div>
</div> 

<div class="col-md-4">
<div class="mb-3">
<label for="ending_date" class="form-label"><?php esc_html_e('End Date', 'doccure'); ?> <span class="text-danger">*</span></label>

<div class="form-icon">
	<input type="text" name="am_education[<?php echo intval($key);?>][ending_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('End Date','doccure');?>" value="<?php echo esc_attr($ending_date);?>" required>
	<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
</div>
</div>
</div> 

<div class="col-md-4">
<div class="mb-3">
<label for="degree_no_of_Years" class="form-label"><?php esc_html_e('No of Years', 'doccure'); ?> <span class="text-danger">*</span></label>
<input type="text" name="am_education[<?php echo intval($key);?>][degree_no_of_Years]" class="form-control" placeholder="<?php esc_attr_e('No of Years','doccure');?>" value="<?php echo esc_attr($degree_no_of_Years);?>" required>
</div>
</div>

<div class="col-md-12">
<div class="mb-3">
<label for="degree_description" class="form-label"><?php esc_html_e('Description', 'doccure'); ?> <span class="text-danger">*</span></label>
<textarea name="am_education[<?php echo intval($key);?>][degree_description]" class="form-control" placeholder="<?php esc_attr_e('Description','doccure');?>" required><?php echo esc_attr($degree_description);?></textarea>
</div>
 
</div> 


</div>	
	

	</div>
</li>
			<?php } ?>
		<?php } ?>		
	</ul>
</div>

<script type="text/template" id="tmpl-load-education">
	<li class='user-accordion-item'>
		 
			<div id="accordioninnertitle{{data.counter}}" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle{{data.counter}}">
                <h3 class="mb-0"><?php esc_html_e('Education', 'doccure'); ?></h3>
  				 <span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
             </div>  
	 
		<div class="dc-collapseexp collapse show" id="innertitle{{data.counter}}" aria-labelledby="accordioninnertitle{{data.counter}}" data-parent="#accordion">
			<div class="row">

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Name of the Institution', 'doccure'); ?></label>
                    <input type="text" name="am_education[{{data.counter}}][institute_name]" class="form-control" placeholder="<?php esc_attr_e('Name of the Institution','doccure');?>"  >
                    </div>
            </div>  

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="degree_title" class="form-label"><?php esc_html_e('Course', 'doccure'); ?></label>
                    <input type="text" name="am_education[{{data.counter}}][degree_title]" class="form-control" placeholder="<?php esc_attr_e('Course','doccure');?>">
                    </div>
            </div> 

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="start_date" class="form-label"><?php esc_html_e('Start Date', 'doccure'); ?></label>
                    <div class="form-icon">
					<input type="text" name="am_education[{{data.counter}}][start_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Start Date','doccure');?>">
					<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
</div>
                    </div>
            </div> 

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="ending_date" class="form-label"><?php esc_html_e('End Date', 'doccure'); ?></label>
					<div class="form-icon">
                    <input type="text" name="am_education[{{data.counter}}][ending_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('End Date','doccure');?>">
					<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
					</div>
                    </div>
            </div>
			
			<div class="col-md-4">
                <div class="mb-3">
                    <label for="degree_no_of_Years" class="form-label"><?php esc_html_e('No of Years', 'doccure'); ?></label>
                    <input type="text" name="am_education[{{data.counter}}][degree_no_of_Years]" class="form-control" placeholder="<?php esc_attr_e('No of Years','doccure');?>"  >
                    </div>
            </div>


            <div class="col-md-12">
                <div class="mb-3">
                    <label for="degree_description" class="form-label"><?php esc_html_e('Description', 'doccure'); ?></label>
                    <textarea name="am_education[{{data.counter}}][degree_description]" class="form-control" placeholder="<?php esc_attr_e('Description','doccure');?>"></textarea>
                    </div>
                    
            </div> 

 
			</div>
		</div>
	</li>
</script>
