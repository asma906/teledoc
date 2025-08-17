<?php 
/**
 *
 * The template part for displaying doctors in listing
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $post,$current_user;
 	$user_identity   = $current_user->ID;
	$link_id		 = doccure_get_linked_profile_id( $user_identity );
	$custom = get_post_custom( get_the_ID() );
          $url = wp_get_attachment_url( get_post_thumbnail_id(get_the_ID()), 'thumbnail' );
          $feedback			= get_post_meta(get_the_ID(),'review_data',true);
          $feedback			= !empty( $feedback ) ? $feedback : array();
          $total_rating		= !empty( $feedback['dc_total_rating'] ) ? $feedback['dc_total_rating'] : 0 ;
          $total_percentage	= !empty( $feedback['dc_total_percentage'] ) ? $feedback['dc_total_percentage'] : 0 ;
          $name			= doccure_full_name(get_the_ID() );
          $name			= !empty( $name ) ? $name : '';
	$starting_price	= doccure_get_post_meta( get_the_ID(), 'am_starting_price');

?>

<div class="col-md-6 col-lg-4 d-flex">
<div class="profile-widget patient-favour flex-fill">
										<div class="fav-head">
										 
	 	

										<a href="javascript:void(0)" class="fav-btn favourite-btn remove-doctor-btn"  data-doctor-id="<?php echo esc_attr(get_the_ID()); ?>">
												<span class="favourite-icon favourite"><i class="isax isax-trash"></i></span>
											</a>

											<div class="doc-img">
                         <?php do_action('doccure_get_doctor_thumnail',$post->ID);?>
 											</div>
											<div class="pro-content">
												<h3 class="title">
													<a href="<?php echo get_permalink(get_the_ID())?>"><?php echo esc_html($name);?></a> 
													<i class="isax isax-tick-circle5 verified"></i>
												</h3>
 											 


                        <div class="rating">
    <?php
    $total_percentage = !empty($feedback['dc_total_percentage']) ? $feedback['dc_total_percentage'] : 0; // Default percentage is 0 if not set.
    $max_stars = 5; // Maximum number of stars.
    $star_rating = round(($total_percentage / 100) * $max_stars); // Convert percentage to star rating (0-5).

    for ($i = 1; $i <= $max_stars; $i++) {
        if ($i <= $star_rating) {
            echo '<i class="fas fa-star filled"></i>'; // Filled star for calculated rating.
        } else {
            echo '<i class="fas fa-star"></i>'; // Empty star for the rest.
        }
    }
    ?>
    <span class="d-inline-block average-rating"></span>
</div>



                        <!-- <div class="ratings">
              <div class="empty-stars"></div>
              <div class="full-stars" style="width: <?php echo intval( $total_percentage );?>%"></div>
            </div> -->
												<ul class="available-info">
												 
													<li>
														<i class="isax isax-location5 me-1"></i><span><?php esc_html_e('Location', 'doccure'); ?> :</span> <?php $first_category = wp_get_post_terms( get_the_ID(), 'locations' )[0]->name;
              echo esc_html($first_category);
            ?>
													</li>

													<?php if( !empty( $starting_price ) ) { ?>

														
													<li>
														<i class="fa-solid fa-money-bill-1"></i><span><?php esc_html_e('Starting Price', 'doccure'); ?> :</span> <?php doccure_price_format($starting_price);?></li>

					 
				<?php } ?>

												</ul>
												 
											</div>
										</div>
										<div class="fav-footer">
											<div class="row row-sm">
												<div class="col-6">
													<a href="<?php echo get_permalink(get_the_ID())?>" class="btn btn-md btn-light w-100"><?php esc_html_e('View Details', 'doccure'); ?></a>
												</div>
												<div class="col-6">
													<a href="<?php echo get_permalink(get_the_ID())?>" class="btn btn-md btn-outline-primary w-100"><?php esc_html_e('Book Now', 'doccure'); ?></a>
												</div>
											</div>
										</div>
									</div>
</div> 
