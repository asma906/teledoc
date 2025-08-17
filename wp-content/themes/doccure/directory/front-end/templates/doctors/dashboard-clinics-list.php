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
$add_clinic 		= doccure_Profile_Menu::doccure_profile_menu_link('manage-clinics', $user_identity, true,'add-clinic');
$edit_clinic 		= doccure_Profile_Menu::doccure_profile_menu_link('manage-clinics', $user_identity, true,'edit-clinic');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'clinics-listings';
$post_id			= $post->ID;
$user_identity  	= doccure_get_linked_profile_id( $post_id,'post' );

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

?>

<div class="card-body_1 ">	
 
<a class="dc-btn-addnew btn mb-3" href="<?php echo esc_html($add_clinic); ?>"><?php echo esc_html__('Add Clinic', 'doccure'); ?></a>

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
            <th  scope="col"><?php echo esc_html__('Sn.No', 'doccure'); ?></th>
            <th  scope="col" class="w-auto"><?php echo esc_html__('Clinic Logo', 'doccure'); ?></th>
            <th  scope="col" class="w-auto"><?php echo esc_html__('Clinic Name', 'doccure'); ?></th>
            <th  scope="col"><?php echo esc_html__('Your Location', 'doccure'); ?></th>
            <th  scope="col " class="w-auto"><?php echo esc_html__('Address', 'doccure'); ?></th>
			<th  scope="col"><?php echo esc_html__('Action', 'doccure'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($query->have_posts()) :
			$sn_no = 1; 
			 ?>
            <?php while ($query->have_posts()) : $query->the_post(); 
		 $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 $location_one	= get_post_meta( get_the_ID(), 'locations', true );
		 $location 		= apply_filters('doccure_get_tax_query',array(),get_the_ID(),'locations','');
 		 //$location_new 		= !empty( $location[0]->term_id ) ? $location[0]->term_id : '';
			?>
                <tr scope="row">
                    <td><?php echo esc_html($sn_no); ?></td>
                    <td>
                        <?php 
                            $clinic_logo = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                            if ($clinic_logo) {
                                echo '<img  class="doctor_profile_image"  src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            } else {

                                $clinic_logo = get_stylesheet_directory_uri() . '/assets/images/user_placeholder.jpg';

                                echo '<img class="doctor_profile_image" src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                              }
                        ?>
                    </td>
                    <td><?php the_title(); ?></td>
					
					<td>
   
<?php echo get_post_meta(get_the_ID(), '_location_new', true); ?>
<?php //   $selected_location = wp_get_object_terms(get_the_ID(), 'locations', array('fields' => 'ids'));
 
//     $locations = get_the_terms(get_the_ID(), 'locations'); // Force fetching
//      if (!empty($locations) && !is_wp_error($locations)) {
//         $location_names = wp_list_pluck($locations, 'name');
//         echo esc_html(implode(', ', $location_names));
//     } else {
//         echo esc_html__('No Location', 'doccure');
//     }
    ?>
</td>
  <td><?php echo get_post_meta(get_the_ID(), '_address', true); ?></td>
  <td>

  <a class="doctor_btn_icon" href="<?php echo esc_html($edit_clinic); ?>&edit_id=<?php echo get_the_ID(); ?>" ><i class="isax isax-edit"></i></a>
  <a class="doctor_btn_icon delete-clinic" href="javascript:;" data-id="<?php echo get_the_ID(); ?>" ><i class="isax isax-trash"></i></a>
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

 
 



 