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
global $current_user, $wp_roles, $userdata, $post;
$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 = $linked_profile;
  $post_id;
$am_specialities = doccure_get_post_meta( $post_id,'am_specialities');
 
$specialities	= doccure_get_taxonomy_array('specialities');
$specialities_json	= array();

if( !empty( $specialities ) ){
	foreach( $specialities as $speciality ) {
		$services_array				= doccure_list_service_by_specialities($speciality->term_id);
		$json[$speciality->term_id] = $services_array;
	}
	
	$specialities_json['categories'] = $json;
}
?>
<form class="dc-user-profile-specialities" method="post">	
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-10 col-xl-12">
		<div class="dc-dashboardbox dc-offered-holder">
			<div class="dc-dashboardboxtitle">
				<h2><?php esc_html_e('Manage Services','doccure');?></h2>
			</div>
			<div class="dc-dashboardboxcontent">
				<div class="dc-tabscontenttitle dc-addnew">
					<h3><?php esc_html_e('Offered Services','doccure');?></h3>
					<a href="javascript:;" class="dc-add_service btn btn-primary prime-btn add-speciality"><?php esc_html_e('Add New Specialities','doccure');?></a>
				</div>
 
							
				<div class="dc-specilities-items_new ">
  
					<?php
						if( !empty( $am_specialities ) ){
							foreach( $am_specialities as $keys => $item ) {
								$specialities_title = doccure_get_term_name($keys, 'specialities');
								?>
								<div class="repeater-wrap-inner user-accordion-item specialities_parents doc-specility-<?php echo intval($keys);?>" id="<?php echo intval($keys);?>">

								
								<a href="#" class="accordion-wrap" data-bs-toggle="collapse" data-bs-target="#cardiology<?php echo intval($keys);?>" aria-expanded="true"> <?php echo esc_html($specialities_title); ?> <span class="remove-repeater delete"><?php echo esc_html_e('Delete', 'doccure'); ?></span></a>


								<div class="accordion-collapse collapse show" id="cardiology<?php echo intval($keys);?>" data-bs-parent="#list-accord" style="">
								<div class="content-collapse">
 									<div class="add-service-info">
								<div class="add-info">
												<div class="row">
													<div class="col-md-4">
													<div class="form-wrap">
 
									<label class="form-label"><?php echo esc_html_e('Speciality', 'doccure'); ?></label>
									<div class="am_field dropdown-style">
											<span class="dc-select">
												<?php echo apply_filters('doccure_get_specialities_list','am_specialities['.$keys.'][speciality_id]',$keys,0);?>
											</span>
										</div>
										</div>
								 </div>
							</div>
								
<div class="services-wrap">
<?php

if( !empty( $item )) {
	$sp_services	= doccure_list_service_by_specialities($keys);
	foreach ( $item as $service_key => $service ){ 
		$service_title	= doccure_get_term_name($service_key ,'services');
		$service_title	= !empty( $service_title ) ? $service_title : '';
		$service_price	= !empty( $service['price'] ) ? $service['price'] : '';
	?>
<div class=" service-cont services-item" id="<?php echo intval($service_key);?>">
	<div class="service-info_new row">
 <div class="col-md-3">
 <div class="form-wrap">
 <label class="form-label"><?php echo esc_html_e('Service', 'doccure'); ?></label>

 
																		<div class="am_field dropdown-style related-services">
																			<span class="dc-select">
																				<select name="am_specialities[<?php echo intval( $keys );?>][services][<?php echo intval( $service_key );?>][service]" class="sp_services">
																					<?php 
																					foreach ( $sp_services as $sp_service ){ 
																						if (isset($service['service']) and $service['service'] <> '') { 
																							$selected_value = $service['service']; 
																						}else{
																							$selected_value = '';
																						}
																						
																						if( $selected_value == $sp_service->term_id ) {
																							$selected = 'selected="selected"';
																						} else {
																							$selected = '';
																						}?>
																						<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr( $sp_service->term_id );?>"><?php echo esc_html( $sp_service->name);?></option>
																					<?php }?>
																				</select>
																			</span>
 </div>
															 

 </div>
 </div>
 <div class="col-md-2">
 <div class="form-wrap">
 <label class="form-label"><?php echo esc_html_e('Price', 'doccure'); ?></label>
 <input type="text" name="am_specialities[<?php echo intval( $keys );?>][services][<?php echo intval( $service_key );?>][price]" class="form-control" placeholder="<?php esc_attr_e('Price','doccure');?>" value="<?php echo esc_attr( $service_price );?>">
 </div>
 </div>

 <div class="col-md-6">
 <div class="form-wrap">
 <label class="form-label"><?php echo esc_html_e('About Service', 'doccure'); ?></label>
 <input type="text" name="am_specialities[<?php echo intval( $keys );?>][services][<?php echo intval( $service_key );?>][description]" placeholder="<?php esc_attr_e('Description','doccure');?>" class="form-control" value="<?php echo esc_html( $service['description'] );?>"> 

 </div>
 </div>

 <div class="col-md-1">
 <div class="form-wrap ms-2">
																<label class="col-form-label d-block">&nbsp;</label>
																<a href="javascript:;" class="trash-icon trash dc-deleteinfo bg-transparent"><?php esc_attr_e('Delete','doccure');?></a>
															</div>
</div>
</div>

</div>

<?php }  } ?>
</div>
</div> 
 
</div>
 <div class="text-end">						 
 <a href="javascript:;" id="add-service-<?php echo intval($keys);?>" data-id="<?php echo intval($keys);?>" class="add-repeater-services more-item mb-0"><?php echo esc_html__('Add Services','doccure');?></a>
</div>
</div>

									
 </div>
 </div>
 <?php
 }
 }
 ?>
 </div>

				</div>
			</div>
		</div>
		<div class="dc-updatall text-end">
 			<a class="dc-btn-theme btn  dc-update-services" data-id="<?php echo esc_attr( $user_identity ); ?>" data-post="<?php echo esc_attr( $post_id ); ?>" href="javascript:;"><?php esc_html_e('Update Services','doccure');?></a>
		</div>
	</div>
</form>          
<?php
	wp_add_inline_script('doccure-callback', "
			var DT_Editor = {};
			DT_Editor.elements = {};
			window.DT_Editor = DT_Editor;
			DT_Editor.elements = jQuery.parseJSON( '" . addslashes(json_encode($specialities_json['categories'])) . "' );
		", 'after');
	?>
            
<script type="text/template" id="tmpl-load-specialities">
	<div class="repeater-wrap-inner user-accordion-item specialities_parents doc-specility-{{data.counter}}" id="{{data.counter}}">

	<a href="#" class="accordion-wrap" data-bs-toggle="collapse" data-bs-target="#cardiology{{data.counter}}" aria-expanded="true"> <?php echo esc_html__('Specialities','doccure');?> <span class="remove-repeater delete"><?php echo esc_html_e('Delete', 'doccure'); ?></span></a>




	<div class="accordion-collapse collapse show" id="cardiology<?php echo intval($keys);?>" data-bs-parent="#list-accord" style="">
								<div class="content-collapse">
 									<div class="add-service-info">
								<div class="add-info">
												<div class="row">
													<div class="col-md-4">
													<div class="form-wrap">
 
									<label class="form-label"><?php echo esc_html_e('Speciality', 'doccure'); ?></label>
									<div class="am_field dropdown-style">
											<span class="dc-select">
											<?php doccure_get_specialities_list('am_specialities[{{data.counter}}][speciality_id]');?>

											</span>
										</div>
										</div>
								 </div>

 </div>
 <div class="services-wrap"></div>
 </div>
 </div>
 <div class="text-end">						 
 <a href="javascript:;" id="add-service-{{data.counter}}" data-id="{{data.counter}}" class="add-repeater-services more-item mb-0"><?php echo esc_html__('Add Services','doccure');?></a>
</div>
 </div>
 </div>

  
	</div>
</script>

<script type="text/template" id="tmpl-load-services">
	<div class="repeater-wrap-inner   service-cont services-item services-item" id="{{data.counter}}">
		 
	<div class="service-info_new row">
	<div class="col-md-3">
 <div class="form-wrap">
 <label class="form-label"><?php esc_attr_e('Service','doccure');?></label>

 <span class="dc-select">
								<select name="am_specialities[{{data.id}}][services][{{data.counter}}][service]" class="sp_services">
									<#if( !_.isEmpty(data['options']) ) {#>
										<#
											var _option	= '';
											_.each( data['options'] , function(element, index, attr) {
												var _checked	= '';

											#>
												<option value="{{element["term_id"]}}" data-id="{{element["term_id"]}}">{{element["name"]}}</option>
											<#	
											});
										#>
									<# } #>
								</select>
 </span>
</div>
</div>


<div class="col-md-2">
 <div class="form-wrap">
 <label class="form-label"><?php esc_attr_e('Price','doccure');?></label>
 <input type="text" class="form-control" name="am_specialities[{{data.id}}][services][{{data.counter}}][price]" placeholder="<?php esc_attr_e('Price','doccure');?>">

</div>
</div>


<div class="col-md-6">
 <div class="form-wrap">
 <label class="form-label"><?php esc_attr_e('About Service','doccure');?></label>
 <input type="text" name="am_specialities[{{data.id}}][services][{{data.counter}}][description]" class="form-control" placeholder="<?php esc_attr_e('Description','doccure');?>"> 

</div>
</div>

<div class="col-md-1">
 <div class="form-wrap ms-2">
																<label class="col-form-label d-block">&nbsp;</label>
																<a href="javascript:;" class="trash-icon trash dc-deleteinfo bg-transparent"><?php esc_attr_e('Delete','doccure');?></a>
															</div>
</div>
</div>
</div>	 
 </div>
</script>
<script type="text/template" id="tmpl-load-services-options">
	<# if( !_.isEmpty(data['options']) ) {#>
		<# _.each( data['options'] , function(element, index, attr) {#>
				<option value="{{index}}" data-id="{{index}}">{{element["name"]}}</option>
			<#	});
		#>
	<# } #>
</script>

