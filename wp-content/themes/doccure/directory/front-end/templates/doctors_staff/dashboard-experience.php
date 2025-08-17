<?php
/**
 *
 * The template part for displaying the dashboard experience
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

$am_experiences	= doccure_get_post_meta( $post_id,'am_experiences_data');

?>

<div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
        
	<h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Experience', 'doccure'); ?></h3>

		<a href="javascript:;" class="btn btn-primary prime-btn dc-add_experience"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	 
	<ul class="dc-experienceaccordion accordion dc-experiences dc_educations_profile">

		<?php 
			if( !empty( $am_experiences ) ) {
				$count_edu	= 1;
				foreach( $am_experiences as $key => $val ) {
					if( $count_edu === 1 ) { $show = 'show'; }else { $show = '';}
					$count_edu ++;
					$institute_name		= !empty( $val['institute_name'] ) ? $val['institute_name'] : '';
					$company_name		= !empty( $val['company_name'] ) ? $val['company_name'] : '';
					$start_date			= !empty( $val['start_date'] ) ? $val['start_date'] : '';
					$ending_date		= !empty( $val['ending_date'] ) ? $val['ending_date'] : '';
					$job_title			= !empty( $val['job_title'] ) ? $val['job_title'] : '';
					$total_exp			= !empty( $val['total_exp'] ) ? $val['total_exp'] : '';
					$pstart_date		= !empty( $val['start_date'] ) ? date_i18n('F Y', strtotime($val['start_date'])) : '';
					$pending_date		= !empty( $val['ending_date'] ) ? date_i18n('F Y', strtotime($val['ending_date'])) : '';
					$job_description	= !empty( $val['job_description'] ) ? $val['job_description'] : '';
					$location			= !empty( $val['location'] ) ? $val['location'] : '';
					$employement			= !empty( $val['employement'] ) ? $val['employement'] : '';
					$cwork			= !empty( $val['cwork'] ) ? $val['cwork'] : '';
					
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
					<li class='user-accordion-item'>

<div id="accordioninnertitle<?php echo intval( $key );?>" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle<?php echo intval( $key );?>">
 <h3 class="mb-0"><?php echo esc_html( $company_name );?> (<?php echo esc_html( $period);?>)</h3>
   <span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
</div> 

	 
	<div class="dc-collapseexp collapse" id="innertitle<?php echo intval( $key );?>" aria-labelledby="accordioninnertitle<?php echo intval( $key );?>" data-parent="#accordion">
	<div class="row">

	<div class="col-md-4">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Title', 'doccure'); ?> <span class="text-danger">*</span></label>
			<input type="text" name="am_experiences[<?php echo intval($key);?>][job_title]" class="form-control" placeholder="<?php esc_attr_e('Job Title','doccure');?>" value="<?php echo esc_attr($job_title);?>" required>
			</div>
</div> 

		  <div class="col-md-4">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Hospital ', 'doccure'); ?> <span class="text-danger">*</span></label>
			<input type="text" name="am_experiences[<?php echo intval($key);?>][company_name]" class="form-control" placeholder="<?php esc_attr_e('Hospital ','doccure');?>" value="<?php echo esc_attr( $company_name );?>" required>
			</div>
</div>  


 
<div class="col-md-4">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Year of Experience', 'doccure'); ?> <span class="text-danger">*</span></label>
			<input type="text" name="am_experiences[<?php echo intval($key);?>][total_exp]" class="form-control" placeholder="<?php esc_attr_e('Total Experiance','doccure');?>" value="<?php echo esc_attr($total_exp);?>" required>
			</div>
</div>  

<div class="col-md-6">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Location', 'doccure'); ?> <span class="text-danger">*</span></label>
			<input type="text" name="am_experiences[<?php echo intval($key);?>][location]" class="form-control" placeholder="<?php esc_attr_e('Location','doccure');?>" value="<?php echo esc_attr($location);?>" required>
			  
</div>  
</div>



<div class="col-md-6">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Employement', 'doccure'); ?> <span class="text-danger">*</span></label>
			 <select class="select" name="am_experiences[<?php echo intval($key);?>][employement]">
				<option value="fulltime" <?php if($employement == 'fulltime') { ?> <?php esc_attr_e('selected','doccure');?><?php } ?>><?php esc_html_e('Full Time', 'doccure'); ?></option>
				<option value="part_time" <?php if($employement == 'part_time') { ?> <?php esc_attr_e('selected','doccure');?><?php } ?>><?php esc_html_e('Part Time', 'doccure'); ?></option>
			</select>
												
			</div>
</div>  





<div class="col-md-12">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Job Description', 'doccure'); ?> <span class="text-danger">*</span></label>
			<textarea name="am_experiences[<?php echo intval($key);?>][job_description]" class="form-control" placeholder="<?php esc_attr_e('Job Description','doccure');?>" required><?php echo esc_html($job_description);?></textarea>
			</div>
</div>  


<div class="col-md-4">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('Start Date', 'doccure'); ?> <span class="text-danger">*</span></label>
			<div class="form-icon">
			<input type="text" name="am_experiences[<?php echo intval($key);?>][start_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Start Date','doccure');?>" value="<?php echo esc_attr($start_date);?>" required>
			<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
</div>
			</div>
</div>  

<div class="col-md-4">
		 <div class="mb-3">
			<label for="institute_name" class="form-label"><?php esc_html_e('End Date', 'doccure'); ?> <span class="text-danger">*</span></label>
			<div class="form-icon">
			<input type="text" name="am_experiences[<?php echo intval($key);?>][ending_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('End Date','doccure');?>" value="<?php echo esc_attr($ending_date);?>" required>
			<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
			</div>
			</div>
</div> 


<div class="col-md-4">
		 <div class="mb-3">
		  
		 <div class="form-wrap">
												<label class="col-form-label">&nbsp;</label>
												<div class="form-check">
													   <label class="form-check-label">
<input class="form-check-input" type="checkbox" name="am_experiences[<?php echo intval($key);?>][cwork]" <?php if($cwork ) { ?> <?php esc_attr_e('checked','doccure');?><?php } ?> > <?php esc_html_e('Currently Working Here', 'doccure'); ?>
													   </label>
												   </div>
											</div>	

			</div>
</div> 

	</div>	
	
	 
	</div>
</li>
			<?php } ?>
		<?php } ?>		
	</ul>
</div>

<script type="text/template" id="tmpl-load-experience">
	<li class='user-accordion-item'>

	<div id="accordioninnertitle{{data.counter}}" class="d-flex accordion-wrap" data-bs-toggle="collapse" data-bs-target="#innertitle{{data.counter}}">
                     <h3 class="mb-0"><?php esc_html_e('Experience', 'doccure'); ?></h3>
  				     <span class="delete dc-deleteinfo bg-transparent"><?php esc_html_e('Delete', 'doccure'); ?></span> 
                   </div> 
 
		 
		<div class="dc-collapseexp collapse show" id="innertitle{{data.counter}}" aria-labelledby="accordioninnertitle{{data.counter}}" data-parent="#accordion">


		<div class="row">

		<div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Title ', 'doccure'); ?></label>
					<input type="text" name="am_experiences[{{data.counter}}][job_title]" class="form-control" placeholder="<?php esc_attr_e('Job Title','doccure');?>"  >
					</div>
            </div> 

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Hospital ', 'doccure'); ?> </label>
					<input type="text" name="am_experiences[{{data.counter}}][company_name]" class="form-control" placeholder="<?php esc_attr_e('Hospital','doccure');?>"  >
				</div>
            </div> 
			
 
			<div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Year of Experience ', 'doccure'); ?></label>
					<input type="text" name="am_experiences[{{data.counter}}][total_exp]" class="form-control" placeholder="<?php esc_attr_e('Year of Experience','doccure');?>">
					</div>
            </div> 


			
			<div class="col-md-6">
                             <div class="mb-3">
                                <label for="institute_name" class="form-label"><?php esc_html_e('Location', 'doccure'); ?></label>
								<input type="text" name="am_experiences[{{data.counter}}][location]" class="form-control" placeholder="<?php esc_attr_e('Location','doccure');?>">
 								 
                    </div>  
					</div>


					
					<div class="col-md-6">
                             <div class="mb-3">
                                <label for="institute_name" class="form-label"><?php esc_html_e('Employement', 'doccure'); ?></label>
 								<select class="select" name="am_experiences[{{data.counter}}][employement]">
                                    <option value="fulltime"><?php esc_html_e('Full Time', 'doccure'); ?></option>
                                    <option value="part_time"><?php esc_html_e('Part Time', 'doccure'); ?></option>
                                </select>
																	
								</div>
                    </div>  

			

			<div class="col-md-12">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Job Description ', 'doccure'); ?></label>
					<textarea name="am_experiences[{{data.counter}}][job_description]" class="form-control" placeholder="<?php esc_attr_e('Job Description','doccure');?>"></textarea>
					</div>
            </div>


			<div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('Start Date ', 'doccure'); ?></label>
					<input type="text" name="am_experiences[{{data.counter}}][start_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Start Date','doccure');?>">
				</div>
            </div> 

			<div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('End Date ', 'doccure'); ?> </label>
					<input type="text" name="am_experiences[{{data.counter}}][ending_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('End Date','doccure');?>">
					</div>
            </div>

			<div class="col-md-4">
                             <div class="mb-3">
                              
							 <div class="form-wrap">
																	<label class="col-form-label">&nbsp;</label>
																	<div class="form-check">
	   																	<label class="form-check-label">
	   																		<input class="form-check-input" type="checkbox" name="am_experiences[{{data.counter}}][cwork]" > <?php esc_html_e('Currently Working Here', 'doccure'); ?>
	   																	</label>
	   																</div>
																</div>	

								</div>
                    </div> 

  		</div> 
		</div>
	</li>
</script>

 