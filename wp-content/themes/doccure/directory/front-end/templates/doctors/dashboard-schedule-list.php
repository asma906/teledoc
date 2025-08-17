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
global $current_user, $wp_roles, $userdata, $post,$wpdb, $doccure_options;
  $user_identity 	 = $current_user->ID;
$linked_profile  = doccure_get_linked_profile_id($user_identity);
$add_schedule		= doccure_Profile_Menu::doccure_profile_menu_link('manage-schedule', $user_identity, true,'add-schedule');
$edit_schedule 		= doccure_Profile_Menu::doccure_profile_menu_link('manage-schedule', $user_identity, true,'edit-schedule');
$mode 			 			= !empty($_GET['mode']) ? esc_html( $_GET['mode'] ) : 'schedule-listings';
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


global $wpdb;
$table_name = $wpdb->prefix . "dc_schedule";
$current_user_id = get_current_user_id(); // Get the logged-in user ID

$results = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table_name WHERE parent_doctor_id = %d OR doctor_user_id = %d",
        $current_user_id, $current_user_id
    ),
    ARRAY_A
);
?>

<a class="dc-btn-addnew btn mb-3" href="<?php echo esc_html($add_schedule); ?>"><?php echo esc_html__('Add Schedule', 'doccure'); ?></a>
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
            <th  scope="col"><?php echo esc_html__('Sn.No', 'doccure'); ?></th>
            <th scope="col" class="w-auto"><?php echo esc_html__('Doctor Name', 'doccure'); ?></th>
            <th  scope="col"><?php echo esc_html__('Your Location', 'doccure'); ?></th>
            <th  scope="col " class="w-auto"><?php echo esc_html__('Price for Consultation ', 'doccure'); ?></th>
			<th  scope="col"><?php echo esc_html__('Action', 'doccure'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($results) :
			$sn_no = 1; 
			 ?>
            <?php  foreach ($results as $row) {
		// $location_id	= get_post_meta( get_the_ID(), '_doctor_location', true );
		 //$location_one	= get_post_meta( get_the_ID(), 'locations', true );

           $position = get_user_meta($row['doctor_user_id'], 'position', true);
           $consultation_fee = get_user_meta($row['doctor_user_id'], 'consultation_fee', true);
   			?>
                <tr scope="row">
                    <td><?php echo esc_html('#D'); ?><?php echo esc_html($row['doctor_id']); ?></td>
                    <td>
                        <div class="d-flex">
                    <div class="me-2">
                    <?php 
                            $clinic_logo = get_the_post_thumbnail_url($row['doctor_id'], 'thumbnail');
                            if ($clinic_logo) {
                                echo '<img class="doctor_profile_image" src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            } else {
                                $clinic_logo = get_stylesheet_directory_uri() . '/assets/images/user_placeholder.jpg';

                                echo '<img class="doctor_profile_image" src="' . esc_url($clinic_logo) . '" width="50" height="50" />';
                            }
                        ?>
                    </div>
                    <div>
                        <b><?php echo esc_html__('Dr.', 'doccure'); ?><?php echo get_the_title($row['doctor_id']);?></b> <br>
                   <?php if (!is_wp_error($position) && $position) { ?> 
                         <?php echo  esc_html( $position); ?> 
                         <?php }?>
                    </div>
                        </div>
                </td>
 					<td><?php echo get_the_title($row['doctor_location']);?></td>
                     <td> 
                     <?php if (!is_wp_error($consultation_fee) && $consultation_fee) { ?> 
                          <?php doccure_price_format($consultation_fee);?>
                         <?php }?>

                    </td>
  <td>

  <a class="doctor_btn_icon" href="<?php echo esc_html($edit_schedule); ?>&edit_id=<?php echo esc_html($row['id']); ?>" ><i class="isax isax-edit"></i></a>
  <a class="doctor_btn_icon doccure_delete_schedule" href="javascript:;" data-id="<?php echo esc_html($row['id']); ?>" ><i class="isax isax-trash"></i></a>
  </td>
                </tr>
            <?php 
		 $sn_no++; 
            } ?>
         <?php else : ?>
            
        <?php endif; ?>
    </tbody>
</table>

 </div>
 </div>
 <div id="custom-pagination" class="mt-3 text-end float-end"></div> <!-- Pagination Moved Here -->

 
 



 