 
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
global $current_user, $wp_roles, $userdata, $post, $doccure_options;


$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 = $linked_profile;

$location_id	= get_post_meta( $post_id, '_doctor_location', true );
$location_id	= !empty($location_id) ? $location_id : 0;

if ( 'publish' !== get_post_status ( $location_id ) ) {
	$location_id = '';
}

// if( !empty($location_id) && has_post_thumbnail($location_id) ){
// 	$attachment_id 			= get_post_thumbnail_id($location_id);
// 	$image_url 				= !empty( $attachment_id ) ? wp_get_attachment_image_src( $attachment_id, 'doccure_doctors_type', true ) : '';
// 	$file_size 				= !empty( $attachment_id) ? filesize(get_attached_file($attachment_id)) : '';	
// 	$document_name   		= !empty( $attachment_id ) ? get_the_title( $attachment_id ) : '';
// 	$filetype        		= !empty( $image_url[0] ) ? wp_check_filetype( $image_url[0] ) : '';
// 	$extension       		= !empty( $filetype['ext'] ) ? $filetype['ext'] : '';
// }

$location_title		= !empty($location_id) ? get_the_title($location_id) : '';
$rand 				= rand(9999, 999);



$dir_latitude		= !empty($doccure_options['dir_latitude']) ? $doccure_options['dir_latitude'] : '-34';
$dir_longitude		= !empty($doccure_options['dir_longitude']) ? $doccure_options['dir_longitude'] : '51';


  
$address		= get_post_meta( $post_id , '_address',true );
$address		= !empty( $address ) ? $address : '';
$latitude		= get_post_meta( $post_id , '_latitude',true );
$latitude		= !empty( $latitude ) ? $latitude : $dir_latitude;
$longitude		= get_post_meta( $post_id , '_longitude',true );
$longitude		= !empty( $longitude ) ? $longitude : $dir_longitude;

$location 		= apply_filters('doccure_get_tax_query',array(),$post_id,'locations','');
$location 		= !empty( $location[0]->term_id ) ? $location[0]->term_id : '';
?>
	<form class=" dc-user-profile-clientadd dashboard_form" method="post">
  
<div class="card">
  <div class="card-header">
	<h3 class="mb-0"><?php esc_html_e('Location Name', 'doccure'); ?></h3>
  </div>
  <div class="card-body">
<div class="dc-profilephoto">
 	<div class="setting-title">
    <h4 class="mb-3"><?php esc_html_e('Clinic logo', 'doccure'); ?></h4>
 </div>

 
<div class="dc-formtheme dc-formprojectinfo dc-formcategory" id="dc-img-<?php echo esc_attr( $rand ); ?>">
			<fieldset>
				<div class="form-group form-group-label" id="dc-image-container-<?php echo esc_attr( $rand ); ?>">
					<div class="dc-labelgroup"  id="image-drag-<?php echo esc_attr( $rand ); ?>">
						<label for="file" class="dc-image-file">
							<span class="dc-btn" id="image-btn-<?php echo esc_attr( $rand ); ?>"><?php esc_html_e('Select File', 'doccure'); ?></span>								
						</label>
						<span><?php esc_html_e('Drop files here to upload', 'doccure'); ?></span>
						<em class="dc-fileuploading"><?php esc_html_e('Uploading', 'doccure'); ?><i class="fa fa-spinner fa-spin"></i></em>
					</div>
				</div>
				<div class="form-group uploaded-placeholder">
					<?php if( !empty( $image_url[0] ) ){ ?>
						<ul class="dc-attachfile dc-attachfilevtwo">						
							<li class="dc-uploadingholder dc-companyimg-user">
								<div class="dc-uploadingbox">
									<figure><img class="img-thumb" src="<?php echo esc_url( $image_url[0] ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id )); ?>"></figure>
									<div class="dc-uploadingbar">
										<span class="uploadprogressbar"></span>
										<span><?php echo esc_html( $document_name ); ?>.<?php echo esc_html( $extension ); ?></span>
										<em><?php esc_html_e('File size:', 'doccure'); ?> <?php echo esc_attr( size_format($file_size, 2) ); ?><a href="javascript:;" class="dc-remove-image fa fa-close"></a></em>
									</div>	
									<input type="hidden" name="basics[avatar][attachment_id]" value="<?php echo esc_attr( $attachment_id ); ?>">	
								</div>
							</li>						
						</ul>						
					<?php } ?>
				</div>	
			</fieldset>
</div>
	 
 
<?php
	$inline_script = 'jQuery(document).on("ready", function() { init_image_uploader_v2("' . esc_js( $rand ). '", "profile"); });';
	wp_add_inline_script( 'doccure-dashboard', $inline_script, 'after' );
?>
<script type="text/template" id="tmpl-load-default-image">
	<ul class="dc-attachfile dc-attachfilevtwo">
		<li class="award-new-item dc-uploadingholder dc-doc-parent" id="thumb-{{data.id}}">
			<div class="dc-uploadingbox">
				<figure><img class="img-thumb" src="<?php echo esc_url(get_template_directory_uri());?>/images/profile.jpg" alt="<?php echo esc_attr( get_the_title( $post_id )); ?>"></figure>
				<div class="dc-uploadingbar dc-uploading">
					<span class="uploadprogressbar" style="width:{{data.percentage}}%"></span>
					<span>{{data.name}}</span>
					<em><?php esc_html_e('File size:', 'doccure'); ?> {{data.size}}<a href="javascript:;" class="dc-remove-image fa fa-close"></a></em>	
				</div>	
			</div>
		</li>
	</ul>	
</script>
<script type="text/template" id="tmpl-load-profile-image">
	<div class="dc-uploadingbox">
		<figure><img class="img-thumb" src="{{data.url}}" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"></figure>
		<div class="dc-uploadingbar">
			<span class="uploadprogressbar"></span>
			<span>{{data.name}}</span>
			<em><?php esc_html_e('File size:', 'doccure'); ?> {{data.size}}<a href="javascript:;" class="dc-remove-image fa fa-close"></a></em>
			<input type="hidden" name="basics[avatar]" value="{{data.url}}">	
		</div>	
	</div>	
</script>

   
<div class="setting-title mt-5">
    <h4 class="mb-3"><?php esc_html_e('Clinic Info', 'doccure'); ?></h4>
 </div>
 <div class="row">

 
  			<div class="col-md-4">		
 
			<label><?php esc_html_e('Clinic Name', 'doccure'); ?></label>
 			<input type="text" name="location_title" class="form-control" value="" placeholder="<?php esc_attr_e('Vitalplus Clinic', 'doccure'); ?>" required="">
 			</div>

 
			<div class="col-md-4">		
 			<label><?php esc_html_e('Location', 'doccure'); ?></label>
 <input type="text" name="location_new" class="form-control" value="" placeholder="<?php esc_attr_e('Newyork', 'doccure'); ?>" required="">



				<!-- <span class="dc-select">
					<?php //do_action('doccure_get_locations_list','location',$location);?>
				</span> -->
		 
			</div>
			<div class="col-md-4">		
			<div class=" loc-icon ">
			<label><?php esc_html_e('Address', 'doccure'); ?></label>
				<input type="text" id="location-address-0" name="address" class="form-control" value="" placeholder="<?php esc_attr_e('2,Ander street, Lasvegas, USA - 12546', 'doccure'); ?>" required="">
			</div>
			</div>
			</div>
	 
 
 

  </div>
</div>

</div>
 
 

<div class="text-end mt-3">
			 
 <button type="submit" class="mt-0 dc-btn-theme btn add-doctor-location" data-id="<?php echo esc_attr( $user_identity ); ?>" data-post="<?php echo esc_attr( $post_id ); ?>" ><?php esc_html_e('Save Changes', 'doccure'); ?></button> 
 <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
</div>
 
 </form>		


 