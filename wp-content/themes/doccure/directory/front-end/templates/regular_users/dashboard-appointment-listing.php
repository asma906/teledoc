<?php 
/**
 *
 * The template part for displaying appointment in listing
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */

global $current_user, $post;
$user_identity 	 	= $current_user->ID;
$linked_profile  	= doccure_get_linked_profile_id($user_identity);
$post_id 		 	= $linked_profile;
$meta_query_args	= array();
$date_format		= get_option('date_format');
$appointment_date 	= !empty( $_GET['appointment_date']) ? $_GET['appointment_date'] : '';
$show_posts 		= get_option('posts_per_page') ? get_option('posts_per_page') : 10;
$pg_page 			= get_query_var('page') ? get_query_var('page') : 1; 
$pg_paged 			= get_query_var('paged') ? get_query_var('paged') : 1;
$paged 				= max($pg_page, $pg_paged);
$order 	 			= 'DESC';
$sorting 			= 'ID';

$args = array(
	'posts_per_page' 	=> $show_posts,
    'post_type' 		=> 'booking',
    'orderby' 			=> $sorting,
    'order' 			=> $order,
	'author'			=> $user_identity,
	'post_status' 		=> array('publish','pending','cancelled'),
    'paged' 			=> $paged,
    'suppress_filters'  => false
);

if( !empty( $appointment_date ) ) {
	$meta_query_args[] = array(
							'key' 		=> '_appointment_date',
							'value' 	=> $appointment_date,
							'compare' 	=> '='
						);
	$query_relation 	= array('relation' => 'AND',);
	$args['meta_query'] = array_merge($query_relation, $meta_query_args);
}

$query 		= new WP_Query($args);
$count_post = $query->found_posts;

$width		= 40;
$height		= 40;
$flag 		= rand(9999, 999999);

?>
<div class="">
		<div class="dc-dashboardbox" id="dc-booking_service_details" style="display:none;">
			
		</div>
	<div class="dc-dashboardbox dc-apointments-wrap dc-apointments-wraptest">	
		<form method="get" id="search_booking" action="<?php doccure_Profile_Menu::doccure_profile_menu_link('appointment', $user_identity,'','listing');?>">
			<div class="dc-apointments-holder dc-apointments-holder-test">
				<div class="dc-appointment-calendar dc-appointment-calendartest">
					<div id="dc-calendar-app-<?php echo esc_attr( $flag );?>" class="dc-calendar"></div>
				</div>
				<div class="dc-appointment-border">
					<div class="dc-dashes">	
						<div class="dc-main-circle">
							<div class="dc-circle-raduis">
								<div class="rounded-circle dc-circle"></div>
							</div>
						</div>										
					</div>
				</div>
				<input type="hidden" id="search_appointment_date" name="appointment_date" value="<?php echo esc_attr($appointment_date);?>" >
				<input type="hidden" name="ref" value="appointment">
				<input type="hidden" name="mode" value="listing">
				<input type="hidden" name="identity" value="<?php echo intval($user_identity);?>">
				<div class="dc-recentapointdate-holder dc-recentapoint-test">
					<div class="dc-recentapointdate dc-recentapointdate-test">
						<h2><?php echo intval($count_post);?></h2>
						<span><?php esc_html_e('Appointments','doccure');?><em><?php echo date_i18n( $date_format,strtotime( $appointment_date ) );?></em></span>
					</div>
				</div>
			</div>
		</form>
		 

		<div class="dashboard-header">
								<h3><?php esc_html_e('Appointments','doccure');?></h3>
		</div>

		<?php if( $query->have_posts() ){ ?>
			<div class="appointments">

				<?php
					while ($query->have_posts()) : $query->the_post(); 
						global $post;

						$doctor_id	= get_post_meta( $post->ID,'_doctor_id',true);
						$doctor_id_new	= get_post_meta( $post->ID,'_doctor_id',true);
						$name		= doccure_full_name( $doctor_id );
						$name		= !empty( $name ) ? $name : ''; 

						$thumbnail   	= doccure_prepare_thumbnail($doctor_id, $width, $height);
						$post_status	= get_post_status( $post->ID );

						if($post_status === 'pending'){
							$post_status	= esc_html__('Pending','doccure');
						} elseif($post_status === 'publish'){
							$post_status	= esc_html__('Confirmed','doccure');
						} elseif($post_status === 'draft'){
							$post_status	= esc_html__('Pending','doccure');
						}

						$doctor_url		= get_the_permalink( $doctor_id );
						$doctor_url		= !empty( $doctor_url ) ? $doctor_url : '';
						$ap_date		= get_post_meta( $post->ID,'_appointment_date',true);
						$ap_date		= !empty( $ap_date ) ? strtotime($ap_date) : '';
						$email		= get_post_meta($post->ID,'bk_email', true);
						$phone		= get_post_meta($post->ID,'bk_phone', true);

						$location		= doccure_get_location($doctor_id);
						$country		= !empty( $location['_country'] ) ? $location['_country'] : '';


						$slots			= get_post_meta($post->ID,'_booking_slot', true);
			$slots			= !empty( $slots ) ? explode('-', $slots) : '';
			$tine_slot		= $slots;
			if( !empty( $slots ) ) {
				$time_format 	= get_option('time_format');
				$slots	= date( $time_format,strtotime('2016-01-01' . $slots[0]) );
			}
 

						?>


<div class="appointment-wrap">
	 
                        <ul class="mb-0 p-0">
                            <li>
                                <div class="patinet-information">
                                    <a href="<?php echo esc_url(get_permalink($doctor_id)); ?>">
                                        <?php if (!empty($thumbnail)) : ?>
                                            <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($name); ?>">
                                        <?php else : ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dravatar-255x250.jpg'); ?>" alt="Default Image">
                                        <?php endif; ?>
                                    </a>
                                    <div class="patient-info">
                                        <p>#<?php echo esc_html($post->ID); ?></p>
                                        <h6><a href="<?php echo esc_url(get_permalink($doctor_id)); ?>"><?php echo esc_html($name); ?></a></h6>
                                    </div>
                                </div>
                            </li>
                            <li class="appointment-info">
                                <p><i class="isax isax-clock5"></i><?php echo date_i18n('d M Y',$ap_date);?> <?php echo esc_html($slots);?></p>
                                <ul class="d-flex apponitment-types mb-0 p-0">
                                    <li><?php esc_html_e('General Visit', 'doccure'); ?></li>
                                    <li><?php esc_html_e('Video Call', 'doccure'); ?></li>
                                </ul>
                            </li>
                            <li class="mail-info-patient">
                                <ul class="mb-0 p-0">
                                    <li><i class="isax isax-sms5"></i><?php echo esc_html($email); ?></li>
                                    <li><i class="isax isax-call5"></i><?php echo esc_html($phone); ?></li>
                                </ul>
                            </li>
                                    <li>
            <?php 
            $post_status_reschedule = get_post_status($post->ID); 
            if ($post_status_reschedule == 'publish') { ?>
                <a href="#" class="dc-add-booking-reschedule-patient" data-postid="<?php echo intval($post->ID); ?>" data-doctor_id="<?php echo intval($doctor_id); ?>" data-hosid="<?php echo intval($location_id); ?>"><i class="isax isax-calendar-1"></i></a>
            <?php } ?>
        </li>
    </ul>
</li>

<!-- ✅ Appointment Action Buttons (View, Reschedule, Zoom Join Redirect) -->
<li class="appointment-action">
  <ul class="mb-0 p-0">
    
    <!-- 👁️ View Booking Details Button -->
    <li>
      <a href="javascript:;" id="dc-booking-service" data-type="patient" data-id="<?php echo esc_attr($post->ID); ?>">
        <i class="isax isax-eye4"></i>
      </a>
    </li>

    <!-- 📅 Reschedule Button (only if status is publish) -->
    <li>
      <?php 
        $post_status_reschedule = get_post_status($post->ID); 
        if ($post_status_reschedule == 'publish') { ?>
          <a href="#" class="dc-add-booking-reschedule-patient"
             data-postid="<?php echo intval($post->ID); ?>"
             data-doctor_id="<?php echo intval($doctor_id); ?>"
             data-hosid="<?php echo intval($location_id); ?>">
             <i class="isax isax-calendar-1"></i>
          </a>
      <?php } ?>
    </li>

    <!-- ✅ Zoom Meeting Button Redirects to Video Consultation Page -->
    <li>
     <?php
    // Only for confirmed appointments
    $post_status_reschedule = get_post_status($post->ID); 

    if ($post_status_reschedule == 'publish') {
        // Get doctor & patient linked to booking
        $patient_id = get_post_meta($post->ID, '_patient_user', true);
        $doctor_id  = get_post_meta($post->ID, '_doctor_user', true);

        // Get current logged-in user
        $current_user_id = get_current_user_id();

        // Only show if current user is the doctor or patient for this booking
        if ($current_user_id == $patient_id || $current_user_id == $doctor_id) {
            
            // Get or create unique Jitsi room name for this booking
            $room_name = get_post_meta($post->ID, '_jitsi_room', true);
            if (!$room_name) {
                $room_name = 'booking_' . $post->ID . '_' . wp_generate_password(8, false);
                update_post_meta($post->ID, '_jitsi_room', $room_name);
            }

            // Redirect to video consultation page with ?room= parameter
            $redirect_url = add_query_arg('room', urlencode($room_name), 'https://teledoc.com.sa/video-consultation');

            echo '<a href="' . esc_url($redirect_url) . '" class="btn btn-sm btn-success" target="_blank">
                    <i class="isax isax-video"></i> ' . esc_html__('Join Consultation', 'doccure') . '
                  </a>';
        }
    }
?>
    </li>

  </ul>
</li>

                                    <li>

									<?php 
 $location_id	= get_post_meta($post->ID, '_hospital_id', true);

						      	$post_status_reschedule	= get_post_status( $post->ID ); 
 								if($post_status_reschedule == 'publish'){ ?>
 
                                        <a href="#" class="dc-add-booking-reschedule-patient" data-postid="<?php echo intval($post->ID); ?>" data-doctor_id="<?php echo intval($doctor_id); ?>" data-hosid="<?php echo intval($location_id); ?>"><i class="isax isax-calendar-1"></i></a>
										<?php } ?>
                                    </li>
                                 </ul>
                            </li>
                             <!-- <li class="appointment-detail-btn">
                               <a href="#" class="btn btn-md btn-primary-gradient"><i class="isax isax-calendar-tick5 me-1"></i><?php esc_html_e('Attend', 'doccure'); ?></a>
                             </li> -->
                        </ul>
						</div>


  					<?php
						endwhile;
						wp_reset_postdata();
						if (!empty($count_post) && $count_post > $show_posts) {
							doccure_prepare_pagination_dashboard($count_post, $show_posts);
						}
					?>
		</div>
		<?php } else { ?>
			<?php do_action('doccure_empty_records_html','dc-empty-booking dc-emptyholder-sm',esc_html__( 'There are no appointments booked.', 'doccure' ));?>
		<?php } ?>
	</div>
</div>


<?php 
	$current_date		= date('Y-m-d');
	$appointment_date	= !empty($appointment_date) ? $appointment_date : $current_date;
	$array_date		= !empty($appointment_date) ?  array( 'title' => 'current', 'start'	=> $appointment_date ) : '';
	$inline_script = "
	jQuery(document).on('ready', function() {
		var calendar_locale  = scripts_vars.calendar_locale;
		var calendarEl = document.getElementById('dc-calendar-app-".esc_js($flag)."');
		var calendar = new FullCalendar.Calendar(calendarEl, {
			initialView: 'dayGridMonth',
			locale: calendar_locale,
			height: 'auto',
			headerToolbar:{
			  left:   'title',
			  center: '',
			  right:  'prev,next'
			},
			dateClick: function(date, jsEvent, view) {
				var _date			= date.dateStr;
				jQuery('#search_appointment_date').val(_date);
				jQuery('#search_booking').submit();
			},
			events:[".json_encode($array_date)."],
			eventDidMount : function(event, eventElement) {
				jQuery('#dc-calendar-app-".esc_js($flag)."').find(\"*[data-date='".$appointment_date."']\").addClass('fc-today-clicked');
			},
		});
		calendar.render();

	});";
	wp_add_inline_script( 'fullcalendar-lang', $inline_script, 'after' );
	//get_template_part('directory/front-end/templates/regular_users/add-bookings'); 
?>



	 
<?php
/**
 *
 * The template used for add doctors bookings
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link      https://themeforest.net/user/dreamstechnologies/portfolio
 * @version 1.0
 * @since 1.0
 */

global $post,$current_user,$doccure_options;
$user_id		= $current_user->ID;
$post_new = $post->ID;
$relationship	= doccure_patient_relationship();
$doctor_location	= !empty($doccure_options['doctor_location']) ? $doccure_options['doctor_location'] : '';
$post_id		= doccure_get_linked_profile_id($user_id);
$location_id	= get_post_meta($post_new, '_hospital_id', true);
$location_id	= !empty($location_id) ? $location_id : 0;
$timezone_string	= get_option('timezone_string');

?>
<div class="modal fade dc-appointmentpopup dc-feedbackpopup dc-bookappointment" role="dialog" id="appointment"> 
 	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="dc-modalcontent modal-content">	
			<div class="dc-popuptitle">
				<h3><?php 
				 
 				 esc_html_e('Reschedule Appointment','doccure');?></h3>
 				<a href="javascript:;" class="dc-closebtn close dc-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e('Close','doccure');?>"><i class="fas fa-times"></i></a>
			</div>
			<div id="dcModalBody" class="modal-body dc-modal-content-one dc-haslayout">
				<div id="dcModalBody1" class="dc-visitingdoctor">
					<form class="dc-booking-doctor dc-formfeedback">
  
						<input type="hidden" name="order_post_id" value="" >
						<input type="hidden" name="booking_hospitals" value="<?php echo esc_attr($post->ID); ?>"  data-doctor_id="<?php echo intval( $post_id );?>" class="dc-booking-hospitals_old" >
 
						<div class="dc-formtheme dc-vistingdocinfo">
							<fieldset>
  							<div class="form-group">
										<label><?php esc_html_e('Where to visit?','doccure');?></label>
										<?php $doctor_id = isset($_POST['doctor_id_resch']) ? intval($_POST['doctor_id_resch']) : 0;   ?>
 <span class="dc-select">
 <select name="booking_hospitals" data-doctor_id="<?php echo intval( $doctor_id_new );?>" class="dc-booking-hospitals">
  

  												</select>
											</span>
										</div>

								<div class="form-group reschedule_booking" id="booking_service_select"></div>
								<div class="form-group" id="booking_fee"></div>
 							</fieldset>
						</div>
						<div class="dc-appointment-holder">
						

 
							<div class="dc-appointment-content">
								<div class="dc-appointment-calendar">
								<div id="datetimepickershow_re" ></div>
								</div>
								<div class="dc-timeslots dc-update-timeslots"><?php do_action('doccure_empty_records_html','dc-empty-articls dc-emptyholder-sm',esc_html__( 'There are no any slot available.', 'doccure' ));?></div>
								<input type="hidden" value="<?php echo date('Y-m-d');?>" name="appointment_date" id="appointment_date">
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="modal-footer dc-modal-footer">
				<a href="javascript:;" id="dcbtn" class="btn dc-btn btn-primary dc-booking-doctor-reschedule" data-id="<?php echo intval($user_id);?>" data-toggle="modal" data-target="#appointment2"><?php esc_html_e('Continue','doccure');?></a>
			</div>			
		</div>
	</div>
</div> 



<?php
	do_action('doccure_booking_details');