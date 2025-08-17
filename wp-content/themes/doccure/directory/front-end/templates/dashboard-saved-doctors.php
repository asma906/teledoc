<?php
/**
 *
 * The template part for displaying saved doctors
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user;
$user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$post_id 		 = $linked_profile;

if (!empty($_GET['identity'])) {
    $url_identity = $_GET['identity'];
}

$show_posts 	= get_option('posts_per_page') ? 6 : 1;
$pg_page 		= get_query_var('page') ? get_query_var('page') : 1; //rewrite the global var
$pg_paged 		= get_query_var('paged') ? get_query_var('paged') : 1; //rewrite the global var
$paged 			= max($pg_page, $pg_paged);
$order 			= 'DESC';
$sorting 		= 'ID';

$save_doctors_ids	= get_post_meta( $post_id, '_saved_doctors', true);
$post_array_ids		= !empty($save_doctors_ids) ? $save_doctors_ids : array(0);
$args = array(
	'posts_per_page' 	=> $show_posts,
    'post_type' 		=> 'doctors',
    'orderby' 			=> $sorting,
    'order' 			=> $order,
    'paged' 			=> $paged,
	'post__in' 			=> $post_array_ids,
    'suppress_filters' 	=> false
);
$query = new WP_Query($args);
$count_post = $query->found_posts;

 
?>


<div class="dashboard-header">
								<h3><?php esc_html_e('Favourites','doccure');?></h3>
 								<?php if( $query->have_posts() ) { ?>
				<a href="javascript:;" data-post-id="<?php echo intval($post_id);?>" data-itme-type="_saved_doctors" class="dc-clicksave btn btn-md btn-outline-primary dc-clickremoveall">
					<i class="fa fa-close"></i>
					<?php esc_html_e('Remove all saved doctors','doccure');?>
				</a>
			<?php } ?>

							</div>
 <div class="row">
 <?php
					if ($query->have_posts()) {
						
						while ($query->have_posts()) { 
							$query->the_post();
							global $post;
							
							get_template_part('directory/front-end/templates/doctors/doctors-listing-saved');	
						} 
						
						wp_reset_postdata(); 
					} else {
						do_action('doccure_empty_records_html','dc-empty-saved-doctors',esc_html__( 'No saved doctors yet.', 'doccure' ));
					} 

					if ( !empty($count_post) && $count_post > $show_posts ) {
						doccure_prepare_pagination_dashboard($count_post, $show_posts ); 
					}
				?>
 </div>