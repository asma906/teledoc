<?php
/**
 *
 * The template part for displaying the dashboard statistics
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user,$doccure_options,$post;

$user_identity 	 	= $current_user->ID;
$linked_profile  	= doccure_get_linked_profile_id($user_identity);
$icon				= 'lnr lnr-bubble';

$new_messages_img	= !empty( $doccure_options['new_messages']['url'] ) ? $doccure_options['new_messages']['url'] : '';
$user_type	= apply_filters('doccure_get_user_type', $user_identity );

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

//consulation fee
$starting_price	= doccure_get_post_meta( $post->ID, 'am_starting_price');
$starting_price		= !empty( $starting_price ) ? $starting_price : '' ;

$args = array(
	'posts_per_page' 	=> 8,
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


if( ( !empty( $user_type ) 
	 && ( $user_type === 'doctors' && apply_filters('doccure_is_feature_allowed', 'dc_chat', $user_identity) === true ) ) 
	|| $user_type === 'hospitals' 
    || $user_type === 'regular_users'
) {?>

<?php } ?>

<div class="row">
								<div class="col-xl-12 d-flex">
									<div class="dashboard-card w-100">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5><?php esc_html_e('Patient Appointments','doccure');?></h5>
											</div>											
										</div>
										<div class="dashboard-card-body">
											<div class="account-detail-table">
										 
											  
												   
													<div class="custom-new-table">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th><?php echo esc_html('ID','doccure'); ?></th>
																		<th><?php echo esc_html('Doctor','doccure'); ?></th>
																		<th><?php echo esc_html('Date','doccure'); ?></th>
  																		<th><?php echo esc_html('Status','doccure'); ?></th>
																	</tr>
																</thead>
																<tbody>

																<?php if( $query->have_posts() ){ ?>


																	<?php
																	while ($query->have_posts()) : $query->the_post(); 
																		global $post;
																		$post_auter	= get_post_field( 'post_author',$post->ID );
																		$link_id	= doccure_get_linked_profile_id( $post_auter );

																		$doctor_id	= get_post_meta( $post->ID,'_doctor_id',true);


																		$name		= doccure_full_name( $doctor_id );
																		$name		= !empty( $name ) ? $name : ''; 
												
																		$width = 300;
																		$height = 300;
																		$thumbnail      = doccure_prepare_thumbnail($doctor_id, $width, $height);
																		$post_status	= get_post_status( $post->ID );
																		if($post_status === 'pending'){
																			$post_status	= esc_html__('Pending','doccure');
																			$post_status_class = "badge-soft-purple";
																		} elseif($post_status === 'publish'){
																			$post_status	= esc_html__('Confirmed','doccure');
																			$post_status_class = "badge-soft-success";
																		} elseif($post_status === 'draft'){
																			$post_status	= esc_html__('Pending','doccure');
																			$post_status_class = "badge-soft-purple";
																		} elseif($post_status === 'cancelled'){
																			$post_status	= esc_html__('Cancelled','doccure');
																			$post_status_class = "badge-soft-danger";
																		}  else {
																			$post_status	= esc_html__('Pending','doccure');
																			$post_status_class = "badge-soft-purple";
																		}

																		
																		$ap_date		= get_post_meta( $post->ID,'_appointment_date',true);
																		$ap_date		= !empty( $ap_date ) ? strtotime($ap_date) : '';
																		?>
 
																	<tr>
																		<td>
																			<a href="javascript:void(0);"><span class="link-primary">#AP<?php echo $post->ID; ?></span></a>
																		</td>
																		<td>
																			<h2 class="table-avatar">
																				<a href="<?php doccure_Profile_Menu::doccure_profile_menu_link('appointment', $user_identity,'','listing',$post->ID); ?>" class="avatar avatar-sm me-2">
																				<?php if( !empty( $thumbnail ) ){?>
																					<img class="avatar-img rounded-3" src="<?php echo esc_url( $thumbnail );?>" alt="User Image">
																					<?php } else{ ?>

																						<img class="avatar-img rounded-3" src="<?php echo esc_url(get_template_directory_uri());?>/assets/images/dravatar-40x40.jpg" alt="User Image">
																						<?php } ?>
																					 

																				</a>
																				<a href="<?php doccure_Profile_Menu::doccure_profile_menu_link('appointment', $user_identity,'','listing',$post->ID); ?>"><?php echo esc_html( $name );?></a>
																			</h2>
																		</td>
																		<td><?php if( !empty( $ap_date ) ){?>
																					 <?php echo date_i18n('d M Y',$ap_date);?> 
																			<?php } ?>
 																		<td>
																			<span class="badge badge-xs p-2  <?php echo esc_html($post_status_class, 'doccure'); ?> inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i><?php echo esc_html( $post_status );?></span>
																		</td>
																	</tr>

																	<?php
																		endwhile;
																		wp_reset_postdata();
																	?>

																	<?php 
															} 
															else{  ?>
																<tr><td colspan="3"> <?php do_action('doccure_empty_records_html','dc-empty-booking dc-emptyholder-sm',esc_html__( 'There are no appointments.', 'doccure' )); ?></td></tr>
															<?php } 
															
														?> 
																 
 																  
																</tbody>
															</table>
														</div>
													</div>
 												   <!-- /Appointments Tab -->
											 
										   </div>
										</div>
									</div>
								</div>
							</div>
							
 