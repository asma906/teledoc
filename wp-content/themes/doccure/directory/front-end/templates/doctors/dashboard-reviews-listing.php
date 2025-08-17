 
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
   

 
 

 
<?php
/**
 *
 * The template used for displaying feedback
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link      https://themeforest.net/user/dreamstechnologies/portfolio
 * @version 1.0
 * @since 1.0
 */

global $post;
  $post_id 	= $post->ID;
 // $user_id	= doccure_get_linked_profile_id( $post_id ,'post');
  $user_id = $user_identity;
$name		= doccure_full_name( $post_id );
$name		= !empty( $name ) ? $name : ''; 

$date_formate	= get_option('date_format');
$show_posts 	= get_option('posts_per_page') ? get_option('posts_per_page') : 10;
$pg_page 		= get_query_var('page') ? get_query_var('page') : 1; 
$pg_paged 		= get_query_var('paged') ? get_query_var('paged') : 1;
$paged 			= max($pg_page, $pg_paged);
$order 	 		= 'DESC';
$sorting 		= 'ID';

$args = array(
	'posts_per_page' 	=> $show_posts,
    'post_type' 		=> 'reviews',
    'orderby' 			=> $sorting,
    'order' 			=> $order,
	'post_status' 		=> array('publish','pending'),
    'author' 			=> $user_id,
    'paged' 			=> $paged,
    'suppress_filters'  => false
);

$query 		= new WP_Query($args);
$count_post = $query->found_posts;

$width	= 40;
$height	= 40;
?>
 
			<?php if( $query->have_posts() ){ ?>
 					<?php				
						while ($query->have_posts()) : $query->the_post(); 
							global $post;
							$user_id			= get_post_meta($post->ID, '_user_id', true);
 
							$user_profile_id	= doccure_get_linked_profile_id( $user_id);
							$feedbackpublicly	= get_post_meta($post->ID, '_feedbackpublicly', true);
							$feedbackpublicly	= !empty( $feedbackpublicly ) ? $feedbackpublicly : '';
							$name				= doccure_full_name( $user_profile_id );
							$name				= !empty( $name ) ? $name : ''; 
							$tag_line			= doccure_get_tagline($user_profile_id);
							$tag_line			= !empty( $tag_line ) ? $tag_line : '';
							$post_date			= !empty($post->ID) ? get_post_field('post_date',$post->ID) : "";
							?>
   <div class="card">

							<?php if( !empty( $feedbackpublicly ) && $feedbackpublicly	=== 'yes' ){?>
								<?php
									$avatar_url 	= apply_filters(
														'doccure_doctor_avatar_fallback', doccure_get_doctor_avatar(array('width' => $width, 'height' => $height), $user_profile_id), array('width' => $width, 'height' => $height) 
													); ?>




                                 
  <div class="card-header">
  <?php if( !empty( $avatar_url ) ){ ?>
										<figure class="dc-consultation-img">
											<img src="<?php echo esc_url( $avatar_url );?>" alt="<?php echo esc_attr( $name );?>">
										</figure>
									<?php } ?>

                                    <div class="dc-consultation-title">
									<h5>
											<?php if( !empty( $tag_line ) ){?>
												<a href="javascript:;"><?php echo esc_html( $tag_line );?></a>
											<?php } ?>
											<?php if( !empty( $name ) ){?>
												<em>
												<?php echo esc_html( 'Anonymous','doccure'); ?>
													<?php do_action('doccure_get_verification_check',$user_profile_id,'');?>
												</em>
											<?php } ?>
										</h5>
									<span><?php echo date($date_formate,strtotime($post_date));?></span>
								</div>

   </div>


								
							<?php } else { ?>
								<?php
									$avatar_url 	= apply_filters(
														'doccure_doctor_avatar_fallback', doccure_get_doctor_avatar(array('width' => $width, 'height' => $height), $user_profile_id), array('width' => $width, 'height' => $height) 
													); ?>
									




<div class="card-header">
<div class="feedback_content">
<?php if( !empty( $avatar_url ) ){ ?>
										<figure class="dc-consultation-img">
											<img src="<?php echo esc_url( $avatar_url );?>" alt="<?php echo esc_attr( $name );?>">
										</figure>
									<?php } ?>

                                    <div class="dc-consultation-title">
									<?php if( !empty( $tag_line ) || !empty( $name )) { ?>
										<h5 class="mb-1">
											<?php if( !empty( $tag_line ) ){?>
												<a href="javascript:;"><?php echo esc_html( $tag_line );?></a>
											<?php } ?>
											<?php if( !empty( $name ) ){?>
												 
													<?php echo esc_html( $name); ?>
 											 
											<?php } ?>
										</h5>
									<?php } ?>
									<?php if( !empty( $post_date ) ){?>
										<span class="pt-0"><?php echo date($date_formate,strtotime($post_date));?></span>
									<?php } ?>
								</div>
                                
   </div>

   </div>
								
 <?php } ?>

 <div class="card-body">
 <?php the_content();?>
 </div>
  </div>


 <?php
						endwhile;
						wp_reset_postdata();			 

						if (!empty($count_post) && $count_post > $show_posts) {
							doccure_prepare_pagination($count_post, $show_posts);
						}
 ?>
				 
				<?php } else { ?>

<div class="card">
  <div class="card-header">
	<h3 class="mb-0"><?php esc_html_e('Reviews', 'doccure'); ?></h3>
  </div>
  <div class="card-body">
  <?php do_action('doccure_empty_records_html','dc-empty-articls dc-emptyholder-sm',esc_html__( 'No patient feedback yet now.', 'doccure' )); ?> 
</div>

</div>

						
					<?php }
				?>
	 
 	


 