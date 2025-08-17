 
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

$location_new		= get_post_meta( $post_id , '_location_new',true );
$location_new		= !empty( $location_new ) ? $location_new : '';
?>
<form class="dc-user-profile-clientedit dashboard_form" method="post">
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

<?php
$clinic_logo = get_the_post_thumbnail_url($post_id, 'thumbnail');  
$attachment_id = get_post_meta($post_id, '_thumbnail_id', true); // Replace 'your_attachment_meta_key' with the actual meta key

if (!empty($attachment_id)) {
    $file_path = get_attached_file($attachment_id); // Get full file path
    $file_size = !empty($file_path) ? filesize($file_path) : ''; // File size in bytes

    $document_name = get_the_title($attachment_id); // Get document title
    $image_url = wp_get_attachment_url($attachment_id); // Get full file URL

    $filetype = !empty($image_url) ? wp_check_filetype($image_url) : [];
    $extension = !empty($filetype['ext']) ? $filetype['ext'] : '';
  
}

?>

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
					<?php if( !empty( $clinic_logo ) ){ ?>
						<ul class="dc-attachfile dc-attachfilevtwo">						
							<li class="dc-uploadingholder dc-companyimg-user">
								<div class="dc-uploadingbox">
									<figure><img class="img-thumb" src="<?php echo esc_url( $clinic_logo ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id )); ?>"></figure>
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

   
<div class="setting-title mt-3">
    <h4 class="mb-3"><?php esc_html_e('Clinic Info', 'doccure'); ?></h4>
 </div>
 <div class="row">

 
  			<div class="col-md-4">		
 <input name="post_id" value="<?php echo esc_attr( $post_id ); ?>" type="hidden">
<?php echo get_post_meta($post_id, '_doctor_location', true); ?>
			<label><?php esc_html_e('Clinic Name', 'doccure'); ?></label>
 			<input type="text" name="location_title" class="form-control" value="<?php echo esc_attr($location_title); ?>" placeholder="<?php esc_attr_e('Vitalplus Clinic', 'doccure'); ?>" required="">
 			</div>

 
			<div class="col-md-4">		
 			<label><?php esc_html_e('Location', 'doccure'); ?></label>

			 <input type="text" name="location_new" class="form-control" value="<?php echo esc_attr($location_new); ?>" placeholder="<?php esc_attr_e('Newyork', 'doccure'); ?>" required="">


  
		 
			</div>
			<div class="col-md-4">		
			<div class=" loc-icon ">
			<label><?php esc_html_e('Address', 'doccure'); ?></label>
				<input type="text" id="location-address-0" name="address" class="form-control" value="<?php echo esc_attr( $address ); ?>" placeholder="<?php esc_attr_e('2,Ander street, Lasvegas, USA - 12546', 'doccure'); ?>" required="">
			</div>
			</div>
			</div>
  </div>
</div>

</div>
 
 

 
<div class="text-end mt-3">		 
 <button type="submit" class="mt-0 dc-btn-theme btn add-doctor-location" data-id="<?php echo esc_attr( $user_identity ); ?>" data-post="<?php echo esc_attr( $post_id ); ?>" ><?php esc_html_e('Update Changes', 'doccure'); ?></button> 
 <!-- <button type="submit" class="btn btn-primary">Submit</button> -->

</div>
 </form>		


 