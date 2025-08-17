 
<?php 
/**
 *
 * The template part for displaying the user profile avatar
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user, $wp_roles, $userdata, $post, $wpdb, $doccure_options;
 
$edit_id = !empty($_GET['edit_id']) ? esc_html( $_GET['edit_id'] ) : '';


$order 	 			= 'ASC';
$sorting 			= 'ID';

$user_identity_new 	 = $current_user->ID;
$args = array(
	'posts_per_page' 	=> -1, // Display all posts
    'post_type' 		=> 'doctors',
    'orderby' 			=> $sorting,
    'order' 			=> $order,
	'post_status' 		=> array('publish'),
    'author' 			=> $user_identity_new,
    //'suppress_filters'  => false
);



$query = new WP_Query($args);


// First query ($args_new)
$args_new = array(
    'posts_per_page'    => -1, 
    'post_type'         => 'doctors',
    'orderby'           => $sorting,
    'order'             => $order,
    'post_status'       => array('publish'),
     'meta_query'        => array(
        array(
            'key'     => 'parent_id',
            'value'   => $user_identity_new,
            'compare' => '='
        )
    )
);

$query_new = new WP_Query($args_new);

?>



<?php 
 

$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 = $linked_profile;
$location_id	= get_post_meta($post_id, '_doctor_location', true);
$id				= !empty( $location_id ) ? intval( $location_id ) : '';
if ( FALSE === get_post_status( $id ) ) {
	$id	= '';	
}

$times		= doccure_get_time();
$intervals	= doccure_get_padding_time();
$durations	= doccure_get_meeting_time();
$days		= doccure_get_week_array();

$time_format = get_option('time_format');

 

 $table_name = $wpdb->prefix . "dc_schedule";
$existing_schedule = $wpdb->get_var($wpdb->prepare(
	"SELECT doctor_schedule FROM $table_name WHERE id = %d",
	$edit_id
));

$get_team_services = $wpdb->get_var($wpdb->prepare(
	"SELECT team_services FROM $table_name WHERE id = %d",
	$edit_id
));

$get_doctor_id = $wpdb->get_var($wpdb->prepare(
	"SELECT doctor_id FROM $table_name WHERE id = %d",
	$edit_id
));

$get_parent_doctor_id = $wpdb->get_var($wpdb->prepare(
	"SELECT parent_doctor_id FROM $table_name WHERE id = %d",
	$edit_id
));

$get_doctor_location = $wpdb->get_var($wpdb->prepare(
	"SELECT doctor_location FROM $table_name WHERE id = %d",
	$edit_id
));

$existing_get_id = $wpdb->get_var( $wpdb->prepare(
	"SELECT id FROM $table_name WHERE id = %d", $edit_id
) );


$am_slots_data = !empty($existing_schedule) ? maybe_unserialize($existing_schedule) : array();
$hospital_name		= !empty( $hospital_name ) ? $hospital_name : '';
$am_consultant_fee	= get_post_meta( $id ,'_consultant_fee',true);
$am_consultant_fee	= !empty( $am_consultant_fee ) ? $am_consultant_fee : '';
?>

 <!-- <form class=" dc-user-profile-clientadd dashboard_form dc-formtheme dc-userform dc-form-appointment" method="post"> -->
 <form method="post" action="" class="dc-userform dc_form_appointment_new_edit" enctype="multipart/form-data">
<input type="hidden"  name="edit_id" value="<?php echo esc_attr($edit_id); ?>" > 
<div class="card">
<div class="card-body">
    <h3 class="mb-3 setting-title"><i class="isax isax-hospital me-2 color-orange"></i><?php esc_html_e('Schedule Info', 'doccure'); ?></h3>
  <div class="row">
   			<div class="col-md-6">		
 			<label><?php esc_html_e('Select Doctor', 'doccure'); ?></label>
 			<select name="doctors_schdule" class="form-control" required="" disabled>
			<?php if ($query->have_posts()) :  ?>
            <?php while ($query->have_posts()) : $query->the_post(); 

$post_id = get_the_ID(); // Get current post ID
$selected = ($post_id == $get_doctor_id) ? 'selected' : ''; // Compare and set selected

		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
		 $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 		?>
               <option value="<?php echo get_the_ID(); ?>" <?php echo esc_attr($selected); ?>> <?php echo get_the_title(); ?></option>
            <?php 
 		endwhile; ?>
            <?php wp_reset_postdata(); ?>
        
        <?php endif; ?>


		<?php if ($query_new->have_posts()) :
			$sn_no = 2; 
			 ?>
            <?php while ($query_new->have_posts()) : $query_new->the_post(); 

$post_id = get_the_ID(); // Get current post ID
$selected = ($post_id == $get_doctor_id) ? 'selected' : ''; // Compare and set selected

         $author_id = get_the_author_meta('ID');
		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
		 $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 		 ?>
<option value="<?php echo get_the_ID(); ?>" <?php echo esc_attr($selected); ?>> <?php echo get_the_title(); ?></option>

			<?php 
 		endwhile; ?>
            <?php wp_reset_postdata(); ?>
        
        <?php endif; ?>

			</select>
 			</div>
  
 <div class="col-md-6">		
 <label><?php esc_html_e('Select Location', 'doccure'); ?></label>
 <?php 

 $args_location = array(
	'posts_per_page' 	=> -1, // Display all posts
    'post_type' 		=> 'dc_locations',
    'orderby' 			=> $sorting,
    'order' 			=> $order,
	'post_status' 		=> array('publish'),
    'author' 			=> $user_identity_new,
    //'suppress_filters'  => false
);

$query_location = new WP_Query($args_location);
?>
<select name="location_schdule" class="form-control" id="location_schdule_edit_one" required="" disabled>
<?php if ($query->have_posts()) : ?>
            <?php while ($query_location->have_posts()) : $query_location->the_post(); 
		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
		 $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 
		  $post_id = get_the_ID(); // Get current post ID
		  $selected = ($post_id == $get_doctor_location) ? 'selected' : ''; // Compare and set selected

		?>
			<option value="<?php echo get_the_ID(); ?>" <?php echo esc_attr($selected); ?>> <?php echo get_the_title(); ?></option>

<?php 
 		endwhile; ?>
            <?php wp_reset_postdata(); ?>
        
        <?php endif; ?>
</select>
 
		 
 </div>



 <div class="row">
	<div class="col-md-12">

	
<div class="dc-tabscontenttitle ">
					<div class="row mt-3">
						<div class="col-xl-6">
						<h3 class="mb-3 setting-title"><i class="isax isax-clipboard-text me-2 color-purple"></i><?php esc_html_e('Specialities &amp; Services', 'doccure'); ?></h3>
					</div>

<?php 

 
global $current_user, $wp_roles, $userdata, $post;
 $url_identity 	 = $current_user->ID;
$user_type		 = apply_filters('doccure_get_user_type', $url_identity );
 if($get_parent_doctor_id !='0') {
	$get_parent_doctor_id  = $get_parent_doctor_id;
	$post_id	= get_user_meta( $get_parent_doctor_id, '_linked_profile', true );
 } else {
	$post_id  = $get_doctor_id;
 }

  
if( !empty( $user_type ) && $user_type === 'regular_users' ){ } else {
?>
<div class="col-xl-6 text-end">
 <a class="dc-btn-new btn mb-2 mt-0" href="<?php doccure_Profile_Menu::doccure_profile_menu_link('specialities', $url_identity); ?>">
	 
 <span><?php esc_html_e('Add Specialities &amp; Services','doccure');?></span>
		</a>
		</div>
		<?php } ?>
						
					</div>
					
				</div>
				<?php 
				 if( !empty( $post_id )){ ?>
					<div class="dc-providingservices dashboard_servies">
						<?php 
 

							if( !empty($post_id) ){
								$selected = !empty($get_team_services) ? maybe_unserialize($get_team_services) : array();
								
								$am_specialities 		= doccure_get_post_meta( $post_id,'am_specialities');
								if( empty($am_specialities) ){
 								}
 					
								if(!empty($doctor_id)){
									$doc_specialities = get_the_terms($doctor_id,'specialities');
									
									if(!empty($doc_specialities)){
										$doc_specialities	= wp_list_pluck($doc_specialities, 'term_id');
									}
								}
					
								if( !empty( $am_specialities ) ) {
									ob_start(); 
									?>
					
					<div class="accordion " id="dcAccordion">
						<?php 
							foreach( $am_specialities as $key => $values ) { 
								$specialities_title = doccure_get_term_name($key, 'specialities');
								$services = !empty($specialities['services']) ? $specialities['services'] : '';
								$logo = get_term_meta($key, 'logo', true);
								$current_logo = !empty($logo['url']) ? $logo['url'] : '';
								
								if (!empty($doc_specialities) && is_array($doc_specialities) && !in_array($key, $doc_specialities)) {
									continue;
								}
								
								// Generate a unique ID for each accordion item
								$accordionId = 'accordion-' . intval($key);
								$headingId = 'heading-' . intval($key);
								$collapseId = 'collapse-' . intval($key);
							?>
							<div class="accordion-item">
								<h2 class="accordion-header" id="<?php echo esc_attr($headingId); ?>">
									<button class="accordion-button <?php echo esc_attr( ($key !== array_key_first($am_specialities)) ? 'collapsed' : '' ); ?>" type="button" 
											data-bs-toggle="collapse" 
											data-bs-target="#<?php echo esc_attr($collapseId); ?>" 
											aria-expanded="<?php echo esc_attr($key === array_key_first($am_specialities)) ? 'true' : 'false'; ?>" 
											aria-controls="<?php echo esc_attr($collapseId); ?>">
									 
										<?php if (!empty($specialities_title)) { ?>
											<span><?php echo esc_html($specialities_title); ?></span>
										<?php } ?>
									</button>
								</h2>
								<div id="<?php echo esc_attr($collapseId); ?>" 
									 class="accordion-collapse collapse <?php echo esc_attr($key === array_key_first($am_specialities)) ? 'show' : ''; ?>" 
									 aria-labelledby="<?php echo esc_attr($headingId); ?>" 
									 data-bs-parent="#dcAccordion">
									<div class="accordion-body">
										<div class="dc-subtitle">
											<h4><?php esc_html_e('Services', 'doccure'); ?></h4>
										</div>
										<?php if (!empty($values)) { ?>
											<div class="dc-checkbox-holder">
												<?php foreach ($values as $index => $val) {
													$service_title = doccure_get_term_name($index, 'services');
													$checked = (!empty($selected) && !empty($selected[$key][$index]) && $selected[$key][$index] == $index) ? 'checked' : '';
													
 														  $price = !empty($val['price']) ? $val['price'] : 0;
													 
													
													$service_fee = !empty($price) ? doccure_price_format($price, 'return') : '';
													?>
													<span class="dc-checkbox">
														<input <?php echo esc_attr($checked); ?> 
															   id="dc-mo-<?php echo intval($index); ?>" 
															   type="checkbox" 
															   name="service[<?php echo intval($key); ?>][<?php echo intval($index); ?>]" 
															   data-price-formate="<?php doccure_price_format($price); ?>" 
															   data-title="<?php echo esc_attr($service_title); ?>" 
															   data-price="<?php echo esc_attr($price); ?>" 
															   value="<?php echo intval($index); ?>" 
															   class="form-check-input dc-checkbox-service">
														<label class="form-check-label" for="dc-mo-<?php echo intval($index); ?>">
															<?php echo esc_html($service_title); ?>
															<?php if (!empty($service_fee)) { ?>
																(<?php echo esc_html($service_fee); ?>)
															<?php } ?>
														</label>
													</span>
												<?php } ?>
											</div>
										<?php } ?>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
					 
								<?php
								} 		
							}

						?>
						
					</div>
				<?php } ?>
	</div>
  </div>

  <div id="available_days">
	
  
 
 <h3 class="mt-5 setting-title"><i class="isax isax-layer me-2 color-green"></i><?php esc_html_e('Available Days', 'doccure'); ?></h3>
 <?php 
 
   if( !empty( $days ) ){?>
 <div class="dc-childaccordion_2" role="tablist" aria-multiselectable="true">
    <?php 
        foreach( $days as $key => $day ) { 
            $day_slots = !empty( $am_slots_data[$key] ) ? $am_slots_data[$key] : array();
            $day_start = !empty( $day_slots['start_time'] ) ? $day_slots['start_time'] : '';
            $day_end = !empty( $day_slots['end_time'] ) ? $day_slots['end_time'] : '';
            $slots = !empty( $day_slots['slots'] ) ? $day_slots['slots'] : '';						
            ?>
			<div class="card schedule_card">

			<div class="card-header dc-subpaneltitle_2" id="heading-<?php echo esc_attr($key);?>" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo esc_attr($key);?>" aria-expanded="true" aria-controls="collapse-<?php echo esc_attr($key);?>">
                    <h5 class="mb-0">
                         
                            <?php if( !empty( $day ) ) {?><span><?php echo esc_html( $day );?></span><?php } ?>
                         <!-- Toggle Switch for Enabling Slots -->
						
                    </h5>
					<label class="switch ">
                            <input type="checkbox" class="">
                            <span class="slider round"></span>
                        </label>
                </div>
				
            
            <div class="dc-subpanelcontent_2  card-body dc-subpanelcontent-<?php echo esc_attr($key); ?>">
                 
                <div class="dc-<?php echo esc_attr( $key );?>">
                </div>
<div class="row">
	<div class="col-md-2">
	
	<a href="javascript:;" data-day="<?php echo esc_attr($key);?>" class="dc-btn-new btn mb-0 dc-add-appointment"><?php esc_html_e('Add New Slot','doccure');?></a>
 
 

	</div>
	<div class="col-md-4">
	
  
 	<a data-id="<?php echo intval($id);?>" data-day="<?php echo esc_attr( $key );?>" href="javascript:;" class=" dc_update_appointment_new_edit dcgenarate-<?php echo esc_attr( $key );?>" style='display:none;'><?php esc_html_e('Generate Slot','doccure');?></a> 


	</div>
	<div class="col-md-6 text-end dcgenaratedel-<?php echo esc_attr( $key );?>" style='display:none;'>
	<a href="javascript:;" data-id="<?php echo intval( $existing_get_id );?>" data-day="<?php echo esc_attr( $key );?>" class="dc-btn-new btn mb-0 dc-btn-del dc-remove-appointment-all " ><?php esc_html_e('Delete All','doccure');?></a>
	</div>
</div>
				
 


				<ul class="mb-0 dc_spaces d-flex flex-wrap <?php if( !empty( $slots ) ){ ?> display_spaces <?php } ?> dc-spaces-ul-<?php echo esc_html( $key );?>">
				<?php if( !empty( $slots ) ){ ?>
                     <?php foreach( $slots as $slot_key => $slot_val ) { 
                        $slot_key_val = explode('-', $slot_key);
                        ?>
                        <li class="dc-space-item">
                        <a href="javascript:;" class="dc-spaces">
                            <span><?php echo date_i18n($time_format, strtotime('2016-01-01' . $slot_key_val[0]));?></span>
							<span><?php esc_html_e('Spaces','doccure');?>: <?php echo esc_html( $slot_val['spaces'] );?></span>
							<i class="fa fa-close" data-id="<?php echo intval( $existing_get_id );?>" data-day="<?php echo esc_attr( $key );?>" data-key="<?php echo esc_attr( $slot_key );?>"></i>
                        </a>
                        </li>
 <?php } ?>
 <?php } ?>
                        </ul>
 
						
            </div>
			</div>
    <?php } ?>
</div>
</div>
 <?php }?>
	 

 



<script type="text/template" id="tmpl-load-appointment">
 			<div class="row">
			<div  class="col-md-3 ">
			<label><?php esc_html_e('Start Time', 'doccure'); ?> <span class="text-danger">*</span></label>
 			<select name="start_time" required="">
						<option value=""><?php esc_html_e( 'Start Time','doccure' );?></option>
						<?php 
							if( !empty( $times ) ) {
								foreach( $times as $key => $val ) {
							?>
							<option value="<?php echo esc_attr( $key );?>"><?php echo esc_html( $val );?></option>
						<?php } ?>
					<?php } ?>
					</select>

		 
			</div>
			<div  class="col-md-3">
			<label><?php esc_html_e('End Time', 'doccure'); ?> <span class="text-danger">*</span></label>

			<select name="end_time" required="">
						<option value=""><?php  esc_html_e( 'End Time','doccure' );?></option>
						<?php 
							if( !empty( $times ) ) {
								foreach( $times as $key => $val ) {
							?>
							<option value="<?php echo esc_attr( $key );?>"><?php echo esc_html( $val );?></option>
						<?php } ?>
					<?php } ?>
					</select>

			</div>
			<div  class="col-md-3">
			<label><?php esc_html_e('Interval', 'doccure'); ?> <span class="text-danger">*</span></label>
			<select name="intervals" required="">
						<?php 
							if( !empty( $intervals ) ) {
								foreach( $intervals as $key => $val ) {
							?>
							<option value="<?php echo esc_attr( $key );?>"><?php echo esc_html( $val );?></option>
						<?php } ?>
					<?php } ?>
					</select>
					</div>
			<div  class="col-md-3">
			<label><?php esc_html_e('Duration', 'doccure'); ?> <span class="text-danger">*</span></label>
			<select name="durations" required="">
						<?php 
							if( !empty( $durations ) ) {
								foreach( $durations as $key => $val ) {
							?>
							<option value="<?php echo esc_attr( $key );?>"><?php echo esc_html( $val );?></option>
						<?php } ?>
					<?php } ?>
					</select>

			</div>

			<div  class="col-md-6  mt-3 mb-3">
			 
			<label><?php esc_html_e('Assign Appointment Spaces', 'doccure'); ?> <span class="text-danger">*</span></label>
			<div class="form-group form-group-half dc-radio-holder dc-radio-holdertest">
				<span class="dc-radio">
					<input id="dc-spaces-{{data.day}}-1" class="dc-spaces" type="radio" name="spaces" value="<?php echo intval(1);?>">
					<label for="dc-spaces-{{data.day}}-1">01</label>
				</span>
				<span class="dc-radio">
					<input id="dc-spaces-{{data.day}}-2" class="dc-spaces" type="radio" name="spaces" value="<?php echo intval(2);?>">
					<label for="dc-spaces-{{data.day}}-2">02</label>
				</span>
				<span class="dc-radio">
					<input id="dc-spaces-{{data.day}}-3" class="dc-spaces" type="radio" name="spaces" value="<?php echo intval(3);?>">
					<label for="dc-spaces-{{data.day}}-3">03</label>
				</span>
				<span class="dc-radio">
					<input id="dc-spaces-{{data.day}}-4" class="dc-spaces" type="radio" name="spaces" value="<?php echo intval(4);?>">
					<label for="dc-spaces-{{data.day}}-4">04</label>
				</span>
				
			</div>
			</div>
			<!-- <div  class="col-md-3 mt-3 mb-3">
				<label class="d-block"> &nbsp; </label>
			<a data-id="<?php echo intval($id);?>" data-day="{{data.day}}" href="javascript:;" class=" dc_update_appointment_new dc-btn-new btn"><?php esc_html_e('Generate Slot','doccure');?></a> 
          </div> -->



	 </div>
		 
</script>

 
<?php
	$script = "
 		childAccordion_one();
	";
	wp_add_inline_script('doccure-dashboard', $script, 'after');
	?>
  


  
 
				
 </div>	
 
 </div>	
 </div>	
 <div class="text-end mt-3">
  <button type="submit" class="mt-0  dc-btn-theme  btndc-btn add-doctor-location add-doctor-location-edit" data-id="<?php echo esc_attr( $user_identity ); ?>" data-post="<?php echo esc_attr( $post_id ); ?>" ><?php esc_html_e('Save Changes', 'doccure'); ?></button>   
 <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
 </div>
 </form>

 
 