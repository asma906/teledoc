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
 
global $post, $doccure_options, $current_user, $wpdb;

/*Doctor Basic Details*/
$doctorid = $_GET['doctor'] ?? 'default';
$post_id 	= $_GET['doctor'] ?? 0; 
$author_id = get_post_field( 'post_author', $_GET['doctor']);
$doctoruser_id	= doccure_get_linked_profile_id( $post_id,'post' );
$name			= doccure_full_name( $post_id );
$name			= !empty( $name ) ? $name : '';
 
 $sub_heading	= get_user_meta($author_id,'position',true);

$feedback			= get_post_meta($post_id,'review_data',true);
$feedback			= !empty( $feedback ) ? $feedback : array();
$total_rating		= !empty( $feedback['dc_total_rating'] ) ? $feedback['dc_total_rating'] : 0 ;
$total_percentage	= !empty( 	$feedback['dc_total_percentage'] ) ? $feedback['dc_total_percentage'] : 0 ;

$doctor_avatar = apply_filters(
	'doccure_doctor_avatar_fallback', doccure_get_doctor_avatar( array( 'width' => 255, 'height' => 250 ), $post_id ), array( 'width' => 255, 'height' => 250 )
);

$doctor_avatar_2x = apply_filters(
	'doccure_doctor_avatar_fallback', doccure_get_doctor_avatar( array( 'width' => 545, 'height' => 428 ), $post_id ), array( 'width' => 545, 'height' => 428 )
);

$user_meta = get_user_meta( $author_id );
$address_parts = [
    isset($user_meta['address'][0]) ? $user_meta['address'][0] : '',
    isset($user_meta['city'][0]) ? $user_meta['city'][0] : '',
    isset($user_meta['state'][0]) ? $user_meta['state'][0] : '',
    isset($user_meta['country'][0]) ? $user_meta['country'][0] : '',
    isset($user_meta['postal_code'][0]) ? $user_meta['postal_code'][0] : '',
];

// Remove empty parts and join with commas
$full_address = implode(', ', array_filter($address_parts));

/*Appointment Type*/
$table_name = $wpdb->prefix . "dc_schedule";
$resultsclininc = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table_name WHERE doctor_id = %d", $post_id
    ),
    ARRAY_A
);
 ?>
<div class="doctor-content mt-20">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 mx-auto">
			<!-- <div id="datetimepickershow"></div>  -->
				<div class="booking-wizard">
					<ul class="form-wizard-steps d-sm-flex align-items-center justify-content-center" id="progressbar2">
						<li class="progress-active">
							<div class="profile-step">
								<span class="multi-steps"><?php echo esc_html_e('1','doccure'); ?></span>
								<div class="step-section">
									<h6><?php echo esc_html_e('Appointment Type','doccure'); ?></h6>
								</div>
							</div>
						</li>
						
						<li>
							<div class="profile-step">
								<span class="multi-steps"><?php echo esc_html_e('2','doccure'); ?></span>
								<div class="step-section">
									<h6><?php echo esc_html_e('Specialty','doccure'); ?></h6>
								</div>
							</div>
						</li>
						
						<li>
							<div class="profile-step">
								<span class="multi-steps"><?php echo esc_html_e('3','doccure'); ?></span>
								<div class="step-section">
									<h6><?php echo esc_html_e('Date & Time','doccure'); ?></h6>
								</div>
							</div>
						</li>
						<li>
							<div class="profile-step">
								<span class="multi-steps"><?php echo esc_html_e('4','doccure'); ?></span>
								<div class="step-section">
									<h6><?php echo esc_html_e('Basic Information','doccure'); ?></h6>
								</div>
							</div>
						</li>
						 
					</ul>
				</div>
				
				<!-- Form Section Here -->
				<div class="booking-widget multistep-form mb-5">
				<form class="dc-booking-step1">
					<fieldset id="first">
						<div class="card booking-card mb-0">
							<div class="card-header">
								<div class="booking-header pb-0">
									<div class="card mb-0">
										<div class="card-body">
											<div class="d-flex align-items-center flex-wrap rpw-gap-2 flex-wrap row-gap-2">
												<span class="avatar avatar-xxxl avatar-rounded me-2 flex-shrink-0">
												<img src="<?php echo esc_url($doctor_avatar); ?>" alt="<?php echo esc_attr($name); ?>">
												</span>
												<div>
													<h4 class="mb-1"><?php echo esc_html_e('Dr.','doccure'); ?> <?php echo esc_attr($name); ?> </h4>
													<?php if( !empty( $sub_heading ) ){?>
													<p class="text-indigo mb-3 fw-medium"><?php echo esc_html( $sub_heading );?></p>
 													<?PHP } ?>
													<p class="mb-0"><i class="isax isax-location me-2"></i><?PHP echo esc_html($full_address); ?></p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="card-body booking-body">
								<div class="card mb-0">
									<div class="card-body pb-1">
 										<div class="clinics-path">
											<h6 class="mb-3"><?php echo esc_html_e('Select Clinics','doccure'); ?></h6>

 
											

											<div>
											<?php if ($resultsclininc){ 
											foreach ($resultsclininc as $rowclininc) {
											?>
											 
												<div class="service-item" data-slot_id="<?php echo intval( $rowclininc['id'] );?>" data-clinicname="<?php echo get_the_title($rowclininc['doctor_location']); ?>" data-clinic_id="<?php echo esc_attr($rowclininc['doctor_location']); ?>">
													<input class="form-check-input radio-select ms-0 mt-0" data-slot_id="<?php echo intval( $rowclininc['id'] );?>"
													 type="radio"  name="clinic"  id="service<?PHP echo $rowclininc['id']; ?>" value="<?php echo esc_attr($rowclininc['doctor_id']); ?>" />
													<label class="form-check-label m-0" for="service<?PHP echo $rowclininc['id']; ?>">
														<span class="d-flex align-items-center flex-wrap rpw-gap-2">
															

                            <?php 
                            $clinic_logo = get_the_post_thumbnail_url($rowclininc['doctor_id'], 'thumbnail');
                            if ($clinic_logo) { ?>
 
 <span class="d-inline-block me-2 booking_clinic_image"><img src="<?php echo esc_url($clinic_logo); ?>" class="rounded-circle" alt=""></span>
                          <?php  } else {   
                                $clinic_logo = get_stylesheet_directory_uri() . '/assets/images/user_placeholder.jpg';
                                  ?>
								<span class="d-inline-block me-2 booking_clinic_image"><img src="<?php echo esc_url($clinic_logo); ?>" class="rounded-circle" alt=""></span>
								<?php } ?>

															
															<span>
																<span class="service-title d-block mb-1"><?php echo get_the_title($rowclininc['doctor_location']); ?></span>
																<span class="fs-14"><?php echo get_post_meta( $rowclininc['doctor_location'] , '_address',true ); ?>,<?php echo get_post_meta( $rowclininc['doctor_location'] , '_location_new',true ); ?></span>
  															</span>
														</span>
													</label>
												</div>
											
											<?PHP } } else { ?>
												<div class="service-item"><?php echo esc_html__('No records found.', 'doccure'); ?></div>
											<?PHP } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="card-footer">
								<div class="d-flex align-items-center flex-wrap rpw-gap-2 justify-content-between">
									<a href="javascript:void(0);" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
										<i class="isax isax-arrow-left-2 me-1"></i>
										<?php echo esc_html_e('Back','doccure'); ?>
									</a>

									<?php
									
									$user_identity 	= $current_user->ID;
  $user_type		= apply_filters('doccure_get_user_type', $user_identity );

if ( is_user_logged_in() && ( $user_type === 'regular_users' ) ) { ?>
 <a href="javascript:void(0);" class="btn btn-md btn-primary-gradient  next_btns  inline-flex align-items-center rounded-pill specialityandservices" data-id="<?php echo esc_attr($post_id); ?>"> 
 <?php echo esc_html_e('Select Speciality & Services','doccure'); ?>
 <i class="isax isax-arrow-right-3 ms-1"></i>
 </a>
 <?php } else { ?> 
	<a href="javascript:void(0);" class="btn btn-md btn-primary-gradient  dc-booking-dc-booking-button  inline-flex align-items-center rounded-pill specialityandservices" data-doctor_id="<?php echo esc_attr($post_id); ?>"> 
 <?php echo esc_html_e('Select Speciality & Services','doccure'); ?>
 <i class="isax isax-arrow-right-3 ms-1"></i>
 </a>
	<?php } ?>
								</div>
							</div>	
						</div>
					</fieldset>
					<fieldset>
						<div class="card booking-card mb-0">
							<div class="card-header">
								<div class="booking-header pb-0">
									<div class="card mb-0">
										<div class="card-body">
 											<div class="d-flex align-items-center flex-wrap rpw-gap-2 flex-wrap row-gap-2">
												<span class="avatar avatar-xxxl avatar-rounded me-2  mb-4 flex-shrink-0">
												<img src="<?php echo esc_url($doctor_avatar); ?>" alt="<?php echo esc_attr($name); ?>">
												</span>
												<div>
													<h4 class="mb-1"><?php echo esc_html_e('Dr.','doccure'); ?> <?php echo esc_attr($name); ?> </h4>
													<?php if( !empty( $sub_heading ) ){?>
													<p class="text-indigo mb-3 fw-medium"><?php echo esc_html( $sub_heading );?></p>
 													<?PHP } ?>
													<p class="mb-0"><i class="isax isax-location me-2"></i><?PHP echo esc_html($full_address); ?></p>
												</div>
											</div>


											<h6 class="mb-2"><?php echo esc_html_e('Booking Info.','doccure'); ?></h6>
											<div class="row gx-2 gy-3">
															<div class="col-lg-3 col-sm-6">
																<div>
																	<h6 class="fs-14 fw-medium mb-1"><?php echo esc_html_e('Clinic Name','doccure'); ?></h6>
																	<p class="mb-0 clinicname_title"></p>
																</div>
															</div>
 														</div>

										</div>
									</div>
								</div>
							</div>
							
							<div class="card-body booking-body">
								<div class="card mb-2">
									<div class="card-body pb-2">
 										<div id="booking_service_select"></div>		
																		
									</div>
								</div>
								<input type="hidden" id="doctoruser_id" name="doctoruser_id" value="<?php echo esc_html($doctoruser_id); ?>">


								<div class="card mb-0">	
									<div class="card-body pb-1">										
 										<div class="row">
 											<div class="col-lg-12 d-flex">
												<div class="card_1 flex-fill mb-3" id="booking_fee" ></div>
 											</div>
										</div>
									</div>
									
								</div>
							</div>
							
							<div class="card-footer">
								<div class="d-flex align-items-center flex-wrap rpw-gap-2 justify-content-between">
									<a href="javascript:void(0);" class="btn btn-md btn-dark prev_btns inline-flex align-items-center rounded-pill">
										<i class="isax isax-arrow-left-2 me-1"></i>
										<?php echo esc_html_e('Back','doccure'); ?>
									</a>
									<a href="javascript:void(0);" class="btn btn-md btn-primary-gradient next_btns inline-flex align-items-center rounded-pill">
										<?php echo esc_html_e('Select Date & Time','doccure'); ?>
										<i class="isax isax-arrow-right-3 ms-1"></i>
									</a>
								</div>
							</div>
						</div>
					</fieldset>
					<fieldset>
						<div class="card booking-card mb-0">
						<div class="card-header">
								<div class="booking-header pb-0">
									<div class="card mb-0">
										<div class="card-body">
											<div class="d-flex align-items-center flex-wrap rpw-gap-2 mb-4 flex-wrap row-gap-2">
												<span class="avatar avatar-xxxl avatar-rounded me-2 flex-shrink-0">
												<img src="<?php echo esc_url($doctor_avatar); ?>" alt="<?php echo esc_attr($name); ?>">
												</span>
												<div>
													<h4 class="mb-1"><?php echo esc_html_e('Dr.','doccure'); ?> <?php echo esc_attr($name); ?> </h4>
													<?php if( !empty( $sub_heading ) ){?>
													<p class="text-indigo mb-3 fw-medium"><?php echo esc_html( $sub_heading );?></p>
 													<?PHP } ?>
													<p class="mb-0"><i class="isax isax-location me-2"></i><?PHP echo esc_html($full_address); ?></p>
												</div>
											</div>
 											<h6 class="mb-2"><?php echo esc_html_e('Booking Info.','doccure'); ?></h6>
											<div class="row gx-2 gy-3">
															<div class="col-lg-3 col-sm-6">
																<div>
																	<h6 class="fs-14 fw-medium mb-1"><?php echo esc_html_e('Clinic Name','doccure'); ?></h6>
																	<p class="mb-0 clinicname_title"></p>
																</div>
															</div>
															<div class="col-lg-3 col-sm-6">
																<div>
																	<h6 class="fs-14 fw-medium mb-1 speciality_title_top"> </h6>
																	<p class="mb-0 speciality_title"> </p>
																</div>
															</div>

															<div class="col-lg-3 col-sm-6">
																<div>
																	<h6 class="fs-14 fw-medium mb-1 service_title_top"> </h6>
																	<p class="mb-0 service_title"> </p>
																</div>
															</div>
															 
															 
														</div>

										</div>
									</div>
								</div>
							</div>
							<div class="card-body booking-body">
								<div class="card mb-0">
									<div class="card-body pb-1">
										<div class="row">
											<div class="col-lg-5">
												<div class="card">
													<div class="card-body p-2 pt-3">
 
								
														  <div id="datetimepickershow"></div> 
													</div>
												</div>
											</div>
											<div class="col-lg-7">	
												<div class="card booking-wizard-slots">
													<div class="card-body">
														<div class="dc-timeslots dc-update-timeslots">
															<?php do_action('doccure_empty_records_html','dc-empty-articls dc-emptyholder-sm',esc_html__( 'There are no any slot available.', 'doccure' ));?>
														</div>
														<input type="hidden" value="<?php echo date('Y-m-d');?>" name="appointment_date" id="appointment_date">
													</div>
												</div>
																								
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-footer">
								<div class="d-flex align-items-center flex-wrap rpw-gap-2 justify-content-between">
									<a href="javascript:void(0);" class="btn btn-md btn-dark prev_btns inline-flex align-items-center rounded-pill">
										<i class="isax isax-arrow-left-2 me-1"></i>
										<?php echo esc_html_e('Back','doccure'); ?>
									</a>
									<a href="javascript:void(0);" class="btn btn-md btn-primary-gradient next_btns inline-flex align-items-center rounded-pill">
										
										<?php echo esc_html_e('Add Basic Information','doccure'); ?>
										<i class="isax isax-arrow-right-3 ms-1"></i>
									</a>
								</div>
							</div>
						</div>
					</fieldset>
					<fieldset>
						<div class="card booking-card mb-0">
						<div class="card-header">
								<div class="booking-header pb-0">
									<div class="card mb-0">
										<div class="card-body">
											<div class="d-flex align-items-center flex-wrap rpw-gap-2 flex-wrap row-gap-2">
												<span class="avatar avatar-xxxl avatar-rounded me-2 flex-shrink-0">
												<img src="<?php echo esc_url($doctor_avatar); ?>" alt="<?php echo esc_attr($name); ?>">
												</span>
												<div>
													<h4 class="mb-1"><?php echo esc_html_e('Dr.','doccure'); ?> <?php echo esc_attr($name); ?> </h4>
													<?php if( !empty( $sub_heading ) ){?>
													<p class="text-indigo mb-3 fw-medium"><?php echo esc_html( $sub_heading );?></p>
 													<?PHP } ?>
													<p class="mb-0"><i class="isax isax-location me-2"></i><?PHP echo esc_html($full_address); ?></p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-body booking-body">
								<div class="card mb-0">
									<div class="card-body pb-1">
										
										<div class="row">

										<?php 
										$user_email = !empty($current_user->user_email) ? $current_user->user_email : ''; 
										$full_name				= !empty($current_user->ID) ? doccure_get_username($current_user->ID) : '';
										$mobile_number			= !empty($mobile_number) ? $mobile_number : '';

										$linked_profile  = doccure_get_linked_profile_id($current_user->ID);
										$post_userid 		= $linked_profile;
										$user_meta		= doccure_get_post_meta( $post_userid );
										$mobile_number	= !empty( $user_meta['am_mobile_number'] ) ? $user_meta['am_mobile_number'] : '';


										?>

											<div class="col-lg-6 col-md-6">

											<div class="mb-3">
													<label class="form-label"><?php echo esc_html_e('Select Patient','doccure'); ?></label>
													<div class="dc-select">
													<select class="form-control" id="myself" name="myself" required>
													<option value="myself" selected><?php echo esc_html_e('Myself','doccure'); ?></option>
														<option value="someelse"><?php echo esc_html_e('Someone Else','doccure'); ?></option>
													</select>
													</div>
												</div>
 											</div>

											<div class="col-lg-6 col-md-6">
  
												<div class="mb-3">
  													<label class="form-label"><?php esc_html_e('First Name','doccure');?></label>
													<input type="text" id="other_name" name="other_name"  value="<?php echo esc_attr($full_name);?>" class="form-control" required>
												</div>
											</div>
											<input type="hidden" value="<?php echo esc_html($post_id); ?>" name="booking_hospitals"> 
											<input type="hidden" id="get_hospital_name" value="<?php echo esc_html($post_id); ?>" name="get_hospital_name"> 

											 
											<div class="col-lg-6 col-md-6">
												<div class="mb-3">
													<label class="form-label"><?php esc_html_e('Phone Number','doccure');?></label>
													<input type="text" id="bk_phone" name="bk_phone" class="form-control" value="<?php echo esc_attr($mobile_number);?>" required >
												</div>
											</div>
											<div class="col-lg-6 col-md-6">
												<div class="mb-3">
													<label class="form-label"><?php esc_html_e('Email Address','doccure');?></label>
													<input type="text"  id="bk_email" name="bk_email" value="<?php echo esc_attr($user_email);?>" class="form-control" required>
												</div>
											</div>
 										</div>
 									</div>
								</div>
							</div>
							<div class="card-footer">
								<div class="d-flex align-items-center flex-wrap rpw-gap-2 justify-content-between">
									<a href="javascript:void(0);" class="btn btn-md btn-dark prev_btns inline-flex align-items-center rounded-pill">
										<i class="isax isax-arrow-left-2 me-1"></i>
										<?php echo esc_html_e('Back','doccure'); ?>
									</a>

									<?php 
					 if(get_post_meta($post_id,'parent_id',true)) {
						$doc_parent_id = get_post_meta($post_id,'parent_id',true);
					 } else {
						$doc_parent_id =  get_post_field('post_author', $post_id);
					 }
 					?>

									<a href="javascript:void(0);" class="btn btn-md btn-primary-gradient inline-flex align-items-center rounded-pill dc-booking-step1-btn" id="new_booing" data-id="<?php echo esc_html($post_id); ?>"  data-parentdoctor_id="<?php echo esc_html($doc_parent_id); ?>" >
										
										<?php echo esc_html_e('Select Payment','doccure'); ?>
										<i class="isax isax-arrow-right-3 ms-1"></i>
					</a>
								</div>
							</div>
						</div>
					</fieldset>	
				</form>
				</div>
			</div>
		</div>
	</div>
</div>