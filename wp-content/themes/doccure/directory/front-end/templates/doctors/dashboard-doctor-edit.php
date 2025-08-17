 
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

 $edit_id = !empty($_GET['edit_id']) ? esc_html( $_GET['edit_id'] ) : '';

 $user_id_get = !empty($_GET['user_id']) ? esc_html( $_GET['user_id'] ) : '';
 $clinicadmin_get = !empty($_GET['clinicadmin']) ? esc_html( $_GET['clinicadmin'] ) : '';


global $current_user, $wp_roles, $userdata, $post, $doccure_options;


$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 =   $edit_id;
$location_title		= !empty($post_id) ? get_the_title($post_id) : '';

$location_id	= get_post_meta( $post_id, '_doctor_location', true );
$location_id	= !empty($location_id) ? $location_id : 0;

if ( 'publish' !== get_post_status ( $location_id ) ) {
	$location_id = '';
}
 
$rand 				= rand(9999, 999);
$address		= get_post_meta( $post_id , '_address',true );
$address		= !empty( $address ) ? $address : '';

?>
<div class="card">
   
   <div class="card-body">
 
   <h3 class="mb-3 setting-title"><i class="isax isax-mask me-2 color-orange"></i><?php esc_html_e('Profile Information', 'doccure'); ?></h3>
 
<form method="post" action="" class=" dc-user-doctorsedit" enctype="multipart/form-data">
 <input type="hidden" value="<?php echo esc_html($user_id_get); ?>" name="doc_user_id">
 <input type="hidden" value="<?php echo esc_html($edit_id); ?>" name="doc_post_id">
 <input type="hidden" value="<?php echo esc_html($clinicadmin_get); ?>" name="clinicadmin_get">
 <!-- Display Error Messages -->
<?php if (!empty($errors)): ?>
 <div class="mb-3">
	 <?php echo wp_kses_post($errors); ?>
 </div>
<?php endif; ?>

<?php 
$order 	 			= 'DESC';
$sorting 			= 'ID';
$user_identity_new 	 = $current_user->ID;
$args = array(
'posts_per_page' 	=> -1, // Display all posts
'post_type' 		=> 'dc_locations',
'orderby' 			=> $sorting,
'order' 			=> $order,
'post_status' 		=> array('publish'),
'author' 			=> $user_identity_new,
//'suppress_filters'  => false
);

$query = new WP_Query($args);
$user_info = get_userdata($user_id_get);

$username = $user_info->user_login;
$email = $user_info->user_email;
$first_name = $user_info->first_name;
$last_name = $user_info->last_name;
$display_name = $user_info->display_name;
$password = $user_info->user_pass;
?>

<div class="row">
<div class="col-md-3">
	 <div class="mb-3">
	 <label for="clinic_location" class="form-label"><?php esc_html_e('Clinic Location', 'doccure'); ?> <span class="text-danger">*</span></label>
	 <?php 
  $clinic_location_id = get_user_meta($user_id_get, 'clinic_location', true); 
?>

<select name="clinic_location" class="form-control"> 
    <?php if ($query->have_posts()) : 
        while ($query->have_posts()) : $query->the_post();  
            $selected = (get_the_ID() == $clinic_location_id) ? 'selected' : ''; 
    ?>
            <option value="<?php echo get_the_ID(); ?>" <?php echo $selected; ?>>
                <?php the_title(); ?>
            </option>
    <?php 
        endwhile; 
        wp_reset_postdata(); 
    endif; 
    ?>
</select>

		</div>
 </div>


 <div class="col-md-3">
	 <div class="mb-3">
	 <label for="spe_service" class="form-label"><?php esc_html_e('Services / Treatments', 'doccure'); ?> <span class="text-danger">*</span></label>
<?php
$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$user_id_post 		 = $linked_profile;

$am_specialities = doccure_get_post_meta($user_id_post, 'am_specialities');
$allowed_specialities = array_keys($am_specialities); 
// Extract term_ids from $am_specialities
$spe_service_id = get_user_meta($user_id_get, 'spe_service', true); 
?> 
 <?php  
   $specialities = get_terms(array(
	'taxonomy'   => 'specialities',
	'hide_empty' => false,
	'orderby'    => 'name',
	'order'      => 'ASC',
));
 ?>

<select name="spe_service" id="spe_service" class="form-control"> 
    <option value=""><?php esc_html_e('Select Speciality', 'doccure'); ?></option>
    <?php
    
    if (!empty($specialities) && !is_wp_error($specialities)) {
        foreach ($specialities as $speciality) {
            if (in_array($speciality->term_id, $allowed_specialities)) { // Show only allowed specialities
                $selected = ($speciality->term_id == $spe_service_id) ? 'selected' : '';
                echo '<option value="' . esc_attr($speciality->term_id) . '" ' . $selected . '>' . esc_html($speciality->name) . '</option>';
            }
        }
    }
    ?>
</select>


</div>
</div>

 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="position" class="form-label"><?php esc_html_e('Designation', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="text" name="position" class="form-control" value="<?php echo get_user_meta($user_id_get, 'position', true); ?>" required>
	 </div>
 </div>

 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="consultation_fee" class="form-label"><?php esc_html_e('Price for Consultation', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="text" name="consultation_fee" class="form-control" value="<?php echo get_user_meta($user_id_get, 'consultation_fee', true); ?>" required>
	 </div>
 </div>


<div class="col-md-12 mb-3">
<hr>
</div>
</div>


<h3 class="mb-3 setting-title"><i class="isax isax-information me-2 color-purple"></i><?php esc_html_e('Basic Information', 'doccure'); ?></h3>

<div class="row d-flex profile-upload align-items-center mb-3">



<div class="col-md-1 d-none" id="image_container">
<span 
 class="d-flex image_container x justify-content-center align-items-center p-1 bg-light rounded me-2" 
  
 style="cursor: pointer; min-height:40px;">
 <!-- <i class="ti ti-photo"></i> -->
 <img id="image_preview" src="" alt="Image Preview" 
	  style="max-width: 100%; height: auto; display: none; border: 1px solid #ccc; padding: 5px;">
</span>
<input type="file" name="profile_image" id="profile_image" class="form-control d-none" accept="image/*" onchange="previewImage(event)">
</div>
<div class="col-md-11">
<div>
 <h6 class="fs-16 mb-0"><?php echo esc_html('Profile','truelysell_core'); ?></h6>
 <span class="fs-14 mb-0"><?php echo esc_html('Image size does not exceed 5MB','truelysell_core'); ?></span>
</div>
<div class="img-upload btn btn-sm btn-dark me-2 mb-0 mt-2" onclick="document.getElementById('profile_image').click();" ><i class="feather-upload-cloud me-1"></i> <?php echo esc_html('Upload','truelysell_core'); ?> </div>
</div>
</div>

<script>
function previewImage(event) {
const input = event.target;
const imagePreview = document.getElementById('image_preview');
const imageContainer = document.getElementById('image_container');

if (input.files && input.files[0]) {
 const reader = new FileReader();

 reader.onload = function (e) {
	 imagePreview.src = e.target.result;
	 imagePreview.style.display = 'block';
	 imageContainer.classList.remove('d-none');

 };

 reader.readAsDataURL(input.files[0]);
}
}
</script>

<div class="row">
<div class="col-md-3">
	 <div class="mb-3">
		 <label for="first_name" class="form-label"><?php esc_html_e('First Name', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="text" name="first_name" class="form-control" value="<?php echo esc_html($first_name,'doccure'); ?>" required>
	 </div>
</div>

<div class="col-md-3">
    <div class="mb-3">
        <label for="dob" class="form-label">
            <?php esc_html_e('Last Name', 'doccure'); ?> 
        </label>
        <input type="text" name="last_name" class="form-control" value="<?php echo esc_html($last_name,'doccure'); ?>" required>
        
    </div>
</div>

<div class="col-md-3">
	 <div class="mb-3">
		 <label for="email" class="form-label"><?php esc_html_e('Email ID', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="email" name="email" class="form-control" value="<?php echo esc_html($email,'doccure'); ?>" required>
	 </div>
</div> 

<div class="col-md-3">


	 <div class="mb-3">
		 <label for="phone" class="form-label"><?php esc_html_e('Phone', 'doccure'); ?> </label>
		 <input type="text" name="phone" class="form-control" value="<?php echo get_user_meta($user_id_get, 'phone', true); ?>"  >
	 </div>
</div>    
 




</div>
<div class="row">
<div class="col-md-3">
	 <div class="mb-3">
		 <label for="gender" class="form-label"><?php esc_html_e('Gender', 'doccure'); ?> <span class="text-danger">*</span></label>

 <?php

$gender_sel = get_user_meta($user_id_get, 'gender', true); 
if($gender_sel ) {
	$selected_gender = get_user_meta($user_id_get, 'gender', true); 
} else {
	$selected_gender = 'male'; // Example, you can set this dynamically
}

?>

<div class="btn-group" role="group" aria-label="Gender Selection">
<input type="radio" class="btn-check" name="gender" id="male" value="male" autocomplete="off" 
<?php echo ($selected_gender === 'male') ? 'checked' : ''; ?>>
<label class="btn btn-outline-primary" for="male"><?php esc_html_e('Male', 'doccure'); ?></label>

<input type="radio" class="btn-check" name="gender" id="female" value="female" autocomplete="off" 
<?php echo ($selected_gender === 'female') ? 'checked' : ''; ?>>
<label class="btn btn-outline-primary" for="female"><?php esc_html_e('Female', 'doccure'); ?></label>

<input type="radio" class="btn-check" name="gender" id="others" value="others" autocomplete="off" 
<?php echo ($selected_gender === 'others') ? 'checked' : ''; ?>>
<label class="btn btn-outline-primary" for="others"><?php esc_html_e('Others', 'doccure'); ?></label>
</div>


	  </div>
</div> 

<div class="col-md-3">
	 <div class="mb-3">
		 <label for="blood_group" class="form-label"><?php esc_html_e('Blood Group', 'doccure'); ?></label>
		 <input type="text" name="blood_group" class="form-control" value="<?php echo get_user_meta($user_id_get, 'blood_group', true); ?>"  >
	 </div>
</div>

<div class="col-md-3">
	 <div class="mb-3">
		 <label for="experience" class="form-label"><?php esc_html_e('Year of Experience', 'doccure'); ?></label>
		 <input type="text" name="experience" class="form-control" value="<?php echo get_user_meta($user_id_get, 'experience', true); ?>" >
	 </div>
</div> 
<div class="col-md-3">
	 <div class="mb-3">
		 <label for="status" class="form-label"><?php esc_html_e('Status', 'doccure'); ?> <span class="text-danger">*</span></label>

<?php
  $status_sel = get_user_meta($user_id_get, 'status', true); 
if($status_sel ) {
	$selected_status = get_user_meta($user_id_get, 'status', true); 
} else {
	$selected_status = 'active'; // Example, you can set this dynamically
}
?>

		 <select name="status" class="form-control">
			  <option value="active" <?php echo ($selected_status === 'active') ? 'selected' : ''; ?>><?php esc_html_e('Active', 'doccure'); ?></option>
			  <option value="de-active" <?php echo ($selected_status === 'de-active') ? 'selected' : ''; ?>><?php esc_html_e('De-active', 'doccure'); ?></option>
		 </select>
	  </div>
</div> 

<div class="col-md-12">
	 <div class="mb-3">
		 <label for="about_doctor" class="form-label"><?php esc_html_e('About Doctor', 'doccure'); ?> <span class="text-danger">*</span></label>

		  <textarea name="about_doctor" class="form-control" required><?php echo get_user_meta($user_id_get, 'about_doctor', true); ?></textarea>
	  </div>
</div> 

<div class="col-md-12 mb-3">
<hr>
</div>
</div>	
<h3 class="mb-3 setting-title"><i class="isax isax-layer me-2 color-green"></i><?php esc_html_e('Document', 'doccure'); ?></h3>
<div class="row">
 
<div class="col-md-3">
<div class="mb-3">
<label for="doc_number" class="form-label"><?php esc_html_e('Document Number', 'doccure'); ?></label>
<input type="text" name="doc_number" class="form-control" value="<?php echo get_user_meta($user_id_get, 'doc_number', true); ?>"  >
</div>
</div>

<div class="col-md-3">
<div class="mb-3">
<label for="doc_doc" class="form-label"><?php esc_html_e('Document', 'doccure'); ?></label>
<input type="file" name="doc_doc" class="form-control" value="">
</div>
</div>
</div>
<div class="col-md-12 mb-3">
<hr>
</div>
<h3 class="mb-3 setting-title"><i class="isax isax-menu-board me-2 color-pink"></i><?php esc_html_e('Account Information', 'doccure'); ?></h3>
<div class="row">
 <div class="col-md-4">
	 <div class="mb-3">
		 <label for="username" class="form-label"><?php esc_html_e('Username', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="text" name="username" class="form-control" value="<?php echo esc_html($username,'doccure'); ?>" required='' disabled>
	 </div>
 </div>
   
 <div class="col-md-4">
	 <div class="mb-3">
		 <label for="display_name" class="form-label"><?php esc_html_e('Display Name', 'doccure'); ?> <span class="text-danger">*</span></label>
		 <input type="text" name="display_name" value="<?php echo esc_html($display_name,'doccure'); ?>" class="form-control" required>
	 </div>
 </div>    
 
 <div class="col-md-4">
	 <div class="mb-3">
		 <label for="display_name" class="form-label"><?php esc_html_e('Languages', 'doccure'); ?> </label>
<div lang="min_height_mselect">
		 <select data-placeholder="<?php esc_attr_e('Languages', 'doccure'); ?>" name="languages[]" multiple class="chosen-select form-control ">
					<?php
					$languages 		= doccure_get_taxonomy_array('languages');
					 if( !empty( $languages ) ){
						foreach( $languages as $key => $item ){
							$selected = '';
							if( has_term( $item->term_id, 'languages', $post_id )  ){
								$selected = 'selected';
							}
						?>
						<option <?php echo esc_attr($selected);?> value="<?php echo intval( $item->term_id );?>"><?php echo esc_html( $item->name );?></option>
					<?php }}?>
				</select>	
				</div>
			 </div>
 </div>    

</div>


<div class="col-md-12 mb-3">
<hr>
</div>


 
 <div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
 
        <h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Education', 'doccure'); ?></h3>

		<a href="javascript:;" class="dc-add_education btn btn-primary prime-btn add-educations"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	<ul class=" dc-educations dc_educations_profile">
		<?php 

$am_education = get_post_meta( $post_id , 'am_education_data',true );
			if( !empty( $am_education ) ) {
				$count_edu	= 1;
				foreach( $am_education as $key => $val ) {
					if( $count_edu === 1 ) { $show = 'show'; }else { $show = '';}
					$count_edu ++;
					$institute_name		= !empty( $val['institute_name'] ) ? $val['institute_name'] : '';
					$start_date			= !empty( $val['start_date'] ) ? $val['start_date'] : '';
					$ending_date		= !empty( $val['ending_date'] ) ? $val['ending_date'] : '';
					$degree_title		= !empty( $val['degree_title'] ) ? $val['degree_title'] : '';
					$degree_no_of_Years		= !empty( $val['degree_no_of_Years'] ) ? $val['degree_no_of_Years'] : '';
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



<div class="col-md-12 mb-3">
<hr>
</div>


 
 <div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
        
	<h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Experience', 'doccure'); ?></h3>

		<a href="javascript:;" class="btn btn-primary prime-btn dc-add_experience"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	 
	<ul class="dc-experienceaccordion accordion dc-experiences dc_educations_profile">

	<?php 

$am_experiences		= get_post_meta( $post_id , 'am_experiences_data',true );
			if( !empty( $am_experiences ) ) {
				$count_edu	= 1;
				foreach( $am_experiences as $key => $val ) {
					if( $count_edu === 1 ) { $show = 'show'; }else { $show = '';}
					$count_edu ++;
					$company_name		= !empty( $val['company_name'] ) ? $val['company_name'] : '';
					$start_date			= !empty( $val['start_date'] ) ? $val['start_date'] : '';
					$ending_date		= !empty( $val['ending_date'] ) ? $val['ending_date'] : '';
					$job_title			= !empty( $val['job_title'] ) ? $val['job_title'] : '';
					$total_exp			= !empty( $val['total_exp'] ) ? $val['total_exp'] : '';
					$location			= !empty( $val['location'] ) ? $val['location'] : '';
					$employement			= !empty( $val['employement'] ) ? $val['employement'] : '';
					$cwork			= !empty( $val['cwork'] ) ? $val['cwork'] : '';

					
					$pstart_date		= !empty( $val['start_date'] ) ? date_i18n('F Y', strtotime($val['start_date'])) : '';
					$pending_date		= !empty( $val['ending_date'] ) ? date_i18n('F Y', strtotime($val['ending_date'])) : '';
					$job_description	= !empty( $val['job_description'] ) ? $val['job_description'] : '';
					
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
                     <h3 class="mb-0"><?php echo esc_html( $job_title );?> (<?php echo esc_html( $period);?>)</h3>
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
					<div class="form-icon">
					<input type="text" name="am_experiences[{{data.counter}}][start_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('Start Date','doccure');?>">
					<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
</div>
				</div>
            </div> 

			<div class="col-md-4">
                <div class="mb-3">
                    <label for="institute_name" class="form-label"><?php esc_html_e('End Date ', 'doccure'); ?> </label>
					<div class="form-icon">
					<input type="text" name="am_experiences[{{data.counter}}][ending_date]" class="form-control datetimepicker_new" placeholder="<?php esc_attr_e('End Date','doccure');?>">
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





<div class="col-md-12 mb-3">
<hr>
</div>


 
 <div class="dc-usereducation_1 dc-tabsinfo_1">
	<div class="dc-tabscontenttitle dc-addnew mt-0">
        
	<h3 class="mb-3 setting-title"><i class="isax isax-archive-book me-2 color-purple"></i><?php esc_html_e('Awards', 'doccure'); ?></h3>

		<a href="javascript:;" class="btn btn-primary prime-btn dc-add_award"><?php esc_html_e('Add New','doccure');?></a>
	</div>
	 
	<ul class="dc-awardaccordion accordion dc-award dc_educations_profile">

	<?php 
	$am_awards		= get_post_meta( $post_id , 'am_awards_data',true );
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


<div class="col-md-12 mb-3">
<hr>
</div>
<h3 class="mb-3 setting-title"><i class="isax isax-location me-2 color-blue"></i><?php esc_html_e('Address Information', 'doccure'); ?></h3>
<div class="row">
 <div class="col-md-12">
	 <div class="mb-3">
		 <label for="address" class="form-label"><?php esc_html_e('Address', 'doccure'); ?></label>
		  <textarea name="address" class="form-control"><?php echo get_user_meta($user_id_get, 'address', true); ?></textarea>
	 </div>
 </div>

 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="city" class="form-label"><?php esc_html_e('City', 'doccure'); ?></label>
		 <input type="text" name="city" class="form-control" value="<?php echo get_user_meta($user_id_get, 'city', true); ?>"  >
	  </div>
 </div>

 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="state" class="form-label"><?php esc_html_e('State', 'doccure'); ?></label>
		 <input type="text" name="state" class="form-control" value="<?php echo get_user_meta($user_id_get, 'state', true); ?>">
	  </div>
 </div>
 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="country" class="form-label"><?php esc_html_e('Country', 'doccure'); ?></label>
		 <input type="text" name="country" class="form-control" value="<?php echo get_user_meta($user_id_get, 'country', true); ?>">
	  </div>
 </div>

 <div class="col-md-3">
	 <div class="mb-3">
		 <label for="postal_code" class="form-label"><?php esc_html_e('Postal Code', 'doccure'); ?></label>
		 <input type="text" name="postal_code" class="form-control"value="<?php echo get_user_meta($user_id_get, 'postal_code', true); ?>">
	  </div>
 </div>
</div>
<div class="text-end mt-3">
<input type="submit" value="Update Doctor" class="dc-btn-theme btn btn-dark btn submit-btn mb-0">
</div>
</form>

</div>
</div> 