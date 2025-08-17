<?php 
/**
 *
 * The template part for displaying the articles
 *
 * @package   doccure
 * @author    Dreams Technologies
 * @link     https://dreamstechnologies.com/
 * @since 1.0
 */
global $current_user, $wp_roles, $userdata, $post, $doccure_options;
  $user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$add_doctor		= doccure_Profile_Menu::doccure_profile_menu_link('manage-doctors', $user_identity, true,'add-doctor');
$edit_doctor 		= doccure_Profile_Menu::doccure_profile_menu_link('manage-doctors', $user_identity, true,'edit-doctor');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : '';
$post_id			= $post->ID;
$user_identity  	= doccure_get_linked_profile_id( $post_id,'post' );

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
    //'author'            => $user_identity_new,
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

<a class="dc-btn-addnew btn mb-3" href="<?php echo esc_html($add_doctor); ?>"><?php echo esc_html__('Add Doctor', 'doccure'); ?></a>
<div class="card-body_1 ">	
 
 
 <div class="custom-new-table">

 <div class="d-flex align-items-center  justify-content-between p-3 pb-0">
<div class="">
<div id="custom-search" class="dataTables_filter"></div> 
        
 </div>

     <div class="">
	<label class="me-2"><?php echo esc_html__('Sort By', 'doccure'); ?>:</label>
        <select id="sortby" class="form-select d-inline-block w-auto">
            <option value="recent"><?php echo esc_html__('Recently Added', 'doccure'); ?></option>
            <option value="oldest"><?php echo esc_html__('Oldest First', 'doccure'); ?></option>
            <option value="asc"><?php echo esc_html__('Ascending (A-Z)', 'doccure'); ?></option>
            <option value="desc"><?php echo esc_html__('Descending (Z-A)', 'doccure'); ?></option>
        </select>
    </div>
</div>  

 <div class="table-responsive dashboard-table">							
 <table class="table datatable table-bordered">
    <thead class="thead-light">
        <tr class="table-active">
            <th scope="col"><?php echo esc_html__('Sn.No', 'doccure'); ?></th>
            <th scope="col" class="w-auto"><?php echo esc_html__('Name', 'doccure'); ?></th>
            <th scope="col" class="w-auto"><?php echo esc_html__('Clinic Location', 'doccure'); ?></th>
            <th scope="col"><?php echo esc_html__('Fees', 'doccure'); ?></th>
 			<th scope="col"><?php echo esc_html__('Action', 'doccure'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($query->have_posts()) :
			$sn_no = 1; 
			 ?>
            <?php while ($query->have_posts()) : $query->the_post(); 
  $author_id = get_the_author_meta('ID');
 		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
        $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 		 //$location_new 		= !empty( $location[0]->term_id ) ? $location[0]->term_id : '';

          $position = get_user_meta($author_id, 'position', true);
          $consultation_fee = get_user_meta($author_id, 'consultation_fee', true);
          
          $clinic_location_get = get_user_meta($author_id, '_clinic_location', true);

			?>
                <tr scope="row">
                    <td><?php echo esc_html($sn_no); ?></td>
                    <td>
                    <div class="d-flex">
                    <div class="me-2">
                        <?php 
                        
                            $clinic_logo = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                            if ($clinic_logo) {
                                echo '<img class="doctor_profile_image"  src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            } else {
                                $clinic_logo = get_stylesheet_directory_uri() . '/assets/images/user_placeholder.jpg';

                                echo '<img class="doctor_profile_image" src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            }
                        ?>
                    </div>

                    <div>
                        <b><?php echo esc_html__('Dr.', 'doccure'); ?><?php the_title(); ?></b> <br>
                   <?php if (!is_wp_error($position) && $position) { ?> 
                         <?php echo  esc_html( $position); ?> 
                         <?php }?>
                    </div>

                    </div>
                    </td>
                    <td> <?php echo get_the_title($clinic_location_get);?> </td>
					
				 
                    <td><?php $consultation_fee = get_user_meta($author_id, 'consultation_fee', true); ?>
                
                    <?php doccure_price_format($consultation_fee);?>
                </td>
  <td>
  <a class="doctor_btn_icon" href="<?php echo esc_html($edit_doctor); ?>&edit_id=<?php echo get_the_ID(); ?>&user_id=<?php echo get_the_author_meta('ID'); ?>&clinicadmin=1" ><i class="isax isax-edit"></i></a>

  </td>
                </tr>
            <?php 
		 $sn_no++; // Increment Serial Number
		endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <tr scope="row">
                <td colspan="5"><?php echo esc_html__('No doctors found.', 'doccure'); ?></td>
            </tr>
        <?php endif; ?>



        <?php if ($query_new->have_posts()) :
			$sn_no = 2; 
			 ?>
            <?php while ($query_new->have_posts()) : $query_new->the_post(); 
          
         $author_id = get_the_author_meta('ID');
		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
		 $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 		 //$location_new 		= !empty( $location[0]->term_id ) ? $location[0]->term_id : '';

          $position = get_user_meta($author_id, 'position', true);
        $consultation_fee = get_user_meta($author_id, 'consultation_fee', true);
        $clinic_location_get = get_user_meta($author_id, '_clinic_location', true);
			?>
                <tr scope="row">
                    <td><?php echo esc_html($sn_no); ?></td>
                    <td>
                    <?php $user_image  = get_user_meta($author_id, 'profile_image', true); 
                    $user_image_url = wp_get_attachment_url($user_image);
                    ?>
                     <div class="d-flex">
                     <div class="me-2">
                        
                        <?php 
                           
                            $clinic_logo = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                            if ($clinic_logo) {
                                echo '<img class="doctor_profile_image"  src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            } else if ($user_image){
                                echo '<img class="doctor_profile_image"  src="' . esc_url($user_image_url) . '" width="50" height="50" />';
                             } else {
                                $clinic_logo = get_stylesheet_directory_uri() . '/assets/images/user_placeholder.jpg';

                                echo '<img class="doctor_profile_image" src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            }
                        ?>
                     </div>

                     <div>
                        <b><?php echo esc_html__('Dr.', 'doccure'); ?><?php the_title(); ?></b> <br>
                   <?php if (!is_wp_error($position) && $position) { ?> 
                         <?php echo  esc_html( $position); ?> 
                         <?php }?>
                    </div>

                     </div>

                    </td>

                    <td> <?php echo get_the_title($clinic_location_get);?> </td>
					
			
                    <td><?php $consultation_fee = get_user_meta($author_id, 'consultation_fee', true); ?>
                
                <?php doccure_price_format($consultation_fee);?>
            </td> 
            <td>
  <a class="doctor_btn_icon" href="<?php echo esc_html($edit_doctor); ?>&edit_id=<?php echo get_the_ID(); ?>&user_id=<?php echo get_the_author_meta('ID'); ?>" ><i class="isax isax-edit"></i></a>
  <a class="doctor_btn_icon delete-doctor" href="javascript:;" data-uid="<?php echo $author_id; ?>" data-id="<?php echo get_the_ID(); ?>" ><i class="isax isax-trash"></i></a>
  </td>
                </tr>
            <?php 
		 $sn_no++; // Increment Serial Number
		endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            
        <?php endif; ?>

    </tbody>
</table>

 </div>
 </div>
 <div id="custom-pagination" class="mt-3 text-end float-end"></div> <!-- Pagination Moved Here -->

 
 



 