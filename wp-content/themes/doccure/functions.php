<?php
/**
 * doccure functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package doccure
 */

 
// Theme utility functions
require get_template_directory() . '/inc/scripts.php'; //Theme styles and scripts

require get_template_directory() . '/inc/functions-utilities.php';

// Theme Setup
require get_template_directory() . '/inc/functions-setup.php';

// Theme Scripts/Styles
require get_template_directory() . '/inc/functions-scripts.php';

// Custom template tags for this theme.
require get_template_directory() . '/inc/template-tags.php';

// Functions which enhance the theme by hooking into WordPress.
require get_template_directory() . '/inc/template-functions.php';

// Social Media Functions
require get_template_directory() . '/inc/functions-social.php';

// Dynamic Css
require get_template_directory() . '/inc/color-customizer.php';

// Subheader Functions
require get_template_directory() . '/inc/functions-subheader.php';

// Sidebar Functions
require get_template_directory() . '/inc/functions-sidebars.php';

// WooCommerce Functions
require get_template_directory() . '/inc/functions-woocommerce.php';

// Responsible for edd options
require get_template_directory() . '/inc/functions-edd.php';

// Load theme options.
require get_template_directory() . '/inc/redux-options/redux-config.php';

// TGM plugin activation.
require get_template_directory() . '/inc/tgm-plugin-activation/required-plugin.php';

// Responsible for post functions
require get_template_directory() . '/inc/classes/class-doccure-blog-functions.php';

// Responsible for portfolio functions
require get_template_directory() . '/inc/classes/class-doccure-portfolio-functions.php';

// Responsible for service functions
require get_template_directory() . '/inc/classes/class-doccure-service-functions.php';

// Responsible for lazy load functions
require get_template_directory() . '/inc/classes/class-doccure-lazy-load-functions.php';

require get_template_directory() . '/widgets/recent-posts-widgets.php';

// Responsible for bfi thumb functions
require get_template_directory() . '/inc/classes/BFI_Thumb.php';

// Subheader Functions
require get_template_directory() . '/inc/functions-popup.php';

/*========================
CUSTOM WALKERS
========================*/

// Comment walker.
require get_template_directory() . '/classes/class-doccure-walker-comment.php';

// Category Widget walker.
require get_template_directory() . '/classes/class-doccure-walker-category.php';

 

 

 


require_once ( get_template_directory() . '/inc/class-notifications.php'); //Theme notifications
require_once ( get_template_directory() . '/inc/sidebars.php'); //Theme sidebars
require_once ( get_template_directory() . '/directory/front-end/hooks.php');
require_once ( get_template_directory() . '/inc/functions.php'); //Theme functionalty

require_once doccure_override_templates('/inc/class-headers.php'); //headers
require_once doccure_override_templates('/inc/class-titlebars.php'); //Sub headers
require_once ( get_template_directory() . '/inc/constants.php'); //Constants
require_once ( get_template_directory() . '/inc/class-woocommerce.php'); //Woocommerce
require_once ( get_template_directory() . '/inc/languages.php');
require_once ( get_template_directory() . '/inc/typo.php');

require_once ( get_template_directory() . '/inc/google_fonts.php'); // goolge fonts
require_once ( get_template_directory() . '/inc/hooks.php'); //Hooks
require_once ( get_template_directory() . '/inc/template-tags.php'); //Tags
require_once ( get_template_directory() . '/directory/front-end/class-dashboard-menu.php');
require_once ( get_template_directory() . '/directory/front-end/functions.php');
require_once ( get_template_directory() . '/directory/front-end/functions-pdf.php');
require_once ( get_template_directory() . '/directory/front-end/woo-hooks.php');

require_once ( get_template_directory() . '/directory/back-end/dashboard.php');
require_once ( get_template_directory() . '/directory/back-end/functions.php');
require_once ( get_template_directory() . '/directory/front-end/ajax-hooks.php');
require_once ( get_template_directory() . '/directory/front-end/term_walkers.php'); //Term walkers
if( class_exists( 'doccureGlobalSettings' ) ) {
  require_once ( get_template_directory() . '/inc/class-pdf.php'); //Hooks
}

function my_custom_styles() {

  wp_register_style('custom-styles', get_template_directory_uri(). '/assets/css/dashboard.css');
  
  wp_enqueue_style('custom-styles');
}
add_action('wp_enqueue_scripts', 'my_custom_styles');

 

function doccure_paginationblog() {
  
  if( is_singular() )
      return;

  global $wp_query;

  /** Stop execution if there's only 1 page */
  if( $wp_query->max_num_pages <= 1 )
      return;

  $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
  $max   = intval( $wp_query->max_num_pages );

  /** Add current page to the array */
  if ( $paged >= 1 )
      $links[] = $paged;

  /** Add the pages around the current page to the array */
  if ( $paged >= 3 ) {
      $links[] = $paged - 1;
      $links[] = $paged - 2;
  }

  if ( ( $paged + 2 ) <= $max ) {
      $links[] = $paged + 2;
      $links[] = $paged + 1;
  }
if ( $paged >= 1 ){
  
  echo '
<div class="col-md-12 ">
<div class="post-pagination">
<ul class="paginations">' . "\n";

  /** Previous Post Link */
  if ( get_previous_posts_link() )
      printf( '<li class="arrow">%s</li>' . "\n", get_previous_posts_link( __( '<i class="fas fa-angle-double-left"></i>', 'doccure' ) ) );

  /** Link to first page, plus ellipses if necessary */
  if ( ! in_array( 1, $links ) ) {
      $class = 1 == $paged ? ' class="active"' : '';

      printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );

      if ( ! in_array( 2, $links ) )
          echo '<li>…</li>';
  }

  /** Link to current page, plus 2 pages in either direction if necessary */
  sort( $links );
  foreach ( (array) $links as $link ) {
      $class = $paged == $link ? ' class="active"' : '';
      printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
  }

  /** Link to last page, plus ellipses if necessary */
  if ( ! in_array( $max, $links ) ) {
      if ( ! in_array( $max - 1, $links ) )
          echo '<li>…</li>' . "\n";

      $class = $paged == $max ? ' class="active"' : '';
      printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
  }

  /** Next Post Link */
  if ( get_next_posts_link() )
      printf( '<li class="arrow">%s</li>' . "\n", get_next_posts_link( __( '<i class="fas fa-angle-double-right"></i>', 'doccure' ) ) );

  echo '</ul></div></div>' . "\n";
}

}

add_filter('wpcf7_autop_or_not', '__return_false');


// Remove `Payment Methods` from `woocommerce_checkout_order_review` hook
remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );

require_once get_template_directory(). '/inc/doccure-demo-content.php';



 


function enqueue_otp_scripts() {
    global $doccure_options;
    $otp_switch = isset($doccure_options['otp_switch']) ? $doccure_options['otp_switch'] : 0;

    wp_enqueue_script('otp-script', get_template_directory_uri() . '/assets/js/otp-script.js', array('jquery'), null, true);

    // Pass AJAX URL, nonce, and otp_switch value to the script
    wp_localize_script('otp-script', 'ajax_object', array(
        'ajax_url'   => admin_url('admin-ajax.php'),
        'nonce'      => wp_create_nonce('send_otp_nonce'),
        'otp_switch' => $otp_switch,
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_otp_scripts');



function doccure_custom_header_setup() {
  $args = array(
      'default-image' => '',
      'default-text-color' => '',
      'width' => 0,
      'height' => 0,
      'flex-width' => true,
      'flex-height' => true,
      'uploads' => true,
      'random-default' => false,
      'header-text' => true,
      'default-text-color' => '',
      'wp-head-callback' => '',
      'admin-head-callback' => '',
      'admin-preview-callback' => '',
  );
  add_theme_support( 'custom-header', $args );
}
add_action( 'after_setup_theme', 'doccure_custom_header_setup' );


function doccure_custom_block_styles() {
    add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'doccure_custom_block_styles' );

function doccure_register_block_patterns() {
    register_block_pattern(
        'doccure/hero',
        array(
            'title'       => __( 'Hero Section', 'doccure' ),
            'description' => __( 'A hero section with a background image and a heading.', 'doccure' ),
            'categories'  => array( 'featured' ),
            'content'     => '
                <!-- wp:cover {"url":"https://example.com/background-image.jpg","id":1,"dimRatio":50,"focalPoint":{"x":"0.50","y":"0.50"},"minHeight":100,"minHeightUnit":"vh","contentPosition":"center center","align":"full","className":"is-style-full-screen-hero"} -->
                <div class="wp-block-cover alignfull is-style-full-screen-hero" style="background-image:url(https://example.com/background-image.jpg);background-position:50% 50%;background-size:cover;height:100vh;min-height:100vh"><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1} -->
                <h1 class="has-text-align-center">Hero Section</h1>
                <!-- /wp:heading --></div></div>
                <!-- /wp:cover -->
            ',
        )
    );
}
add_action( 'init', 'doccure_register_block_patterns' );


register_block_style(
    'core/image',
    array(
        'name'  => 'doccure-rounded',
        'label' => __( 'Rounded', 'doccure' ),
    ),
    array(
        'selector' => '.wp-block-image.is-style-rounded',
        'styles'   => array(
            'borderRadius' => '10px',
        ),
    )
);

 

function doccure_enqueue_scripts() {
    wp_enqueue_script('doccure-ajax', get_template_directory_uri() . '/assets/js/doccure-ajax.js', ['jquery'], null, true);
    wp_localize_script('doccure-ajax', 'doccure_ajax_obj', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'security' => wp_create_nonce('remove_saved_doctor_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'doccure_enqueue_scripts');



add_action('wp_ajax_remove_saved_doctor', 'doccure_remove_saved_doctor');
add_action('wp_ajax_nopriv_remove_saved_doctor', 'doccure_remove_saved_doctor');

function doccure_remove_saved_doctor() {
    // Verify nonce for security
    check_ajax_referer('remove_saved_doctor_nonce', 'security');

    // Get doctor ID and user ID
    $doctor_id = isset($_POST['doctor_id']) ? intval($_POST['doctor_id']) : 0;
    $user_id = get_current_user_id();
    if (!$user_id || !$doctor_id) {
        wp_send_json_error(['message' => 'Invalid data']);
    }

    // Get the linked profile
    $linked_profile = doccure_get_linked_profile_id($user_id);
    if (!$linked_profile) {
        wp_send_json_error(['message' => 'Linked profile not found']);
    }

    // Get saved doctors and remove the selected one
    $saved_doctors = get_post_meta($linked_profile, '_saved_doctors', true);
    if (!is_array($saved_doctors)) {
        $saved_doctors = [];
    }

    if (($key = array_search($doctor_id, $saved_doctors)) !== false) {
        unset($saved_doctors[$key]);
        update_post_meta($linked_profile, '_saved_doctors', $saved_doctors);
        wp_send_json_success(['message' => 'Doctor removed successfully']);
    }

    wp_send_json_error(['message' => 'Doctor not found']);
}



add_action('wp_ajax_fetch_invoice_details', 'fetch_invoice_details');
add_action('wp_ajax_nopriv_fetch_invoice_details', 'fetch_invoice_details');

function fetch_invoice_details() {
    if (!isset($_POST['order_id'])) {
        wp_send_json_error('Invalid request');
    }

    $order_id = intval($_POST['order_id']);
    $order = wc_get_order($order_id);

    if (!$order) {
        wp_send_json_error('Order not found');
    }

    // Generate the invoice content dynamically
    ob_start(); ?>
    <div class="printable">
        <div class="prescribe-download">
             <h5><?php echo esc_html($order->get_date_created()->date('d M Y')); ?></h5>
            
        </div>
        <div class="view-prescribe invoice-content mb-0">
            <div class="invoice-item">
                <div class="row">
                    <div class="col-md-6">
                        <div class="invoice-logo">
                         <?php $logo_obj = doccure_get_option('site-logo');
  $logo_url = isset($logo_obj['url']) && !empty($logo_obj['url']) 
 ? $logo_obj['url'] 
 : get_template_directory_uri() . '/assets/images/logo.svg';
?><img src="<?php echo esc_url($logo_url); ?>"  alt="Logo"> 

                        </div>
                    </div>
                   
                </div>
            </div>
            <div class="invoice-item">
                <div class="row">
                    <div class="col-md-8">
                        <div class="invoice-info">
                            <h6 class="customer-text"><?php echo esc_html('Billing From','doccure'); ?></h6>
                            <p class="invoice-details invoice-details-two">
                                <?php echo esc_html($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()); ?><br>
                                <?php echo esc_html($order->get_billing_address_1()); ?><br>
                                <?php echo esc_html($order->get_billing_city() . ', ' . $order->get_billing_state() . ', ' . $order->get_billing_postcode()); ?>
                            </p>
                        </div>
                    </div>
                   

                    <div class="col-md-4">
                        <p class="invoice-details">
                            <?php echo esc_html_e('Invoice No','doccure'); ?>: <span>#<?php echo esc_attr($order->get_id()); ?></span><br>
                            <?php echo esc_html_e('Issued','doccure'); ?>: <span><?php echo esc_html($order->get_date_created()->date('d M Y')); ?></span>
                        </p>
                    </div>
                </div>
            </div>


            <div class="invoice-item invoice-table-wrap">
                <div class="row">
                    <div class="col-md-12">
                        <h6><?php echo esc_html__('Invoice Details', 'doccure'); ?></h6>
                        <div class="invoice-table">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><?php echo esc_html__('Product', 'doccure'); ?></th>
                                             <th><?php echo esc_html__('Total', 'doccure'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($order->get_items() as $item_id => $item) : 
                                                   $order_detail = wc_get_order_item_meta($item_id, 'cus_woo_product_data', true);
                                                   $payment_type = wc_get_order_item_meta($item_id, 'payment_type', true);
                                                   if ($order_detail) {
                                                    $order_detail = maybe_unserialize($order_detail); // U
                                                   }
                                                  
?>
                                            <tr>
                                                
                                                </tr>


                                            <?php
                                            foreach ($order_detail as $key => $value) {
                                              
                                                if (!empty($payment_type) && $payment_type === 'bookings') {
                                                     
                                                      if ($key === 'service') { }
                                                       else if ($key === 'merged_service') {
                                                        if ( !empty($order_detail['merged_service']) ) {
                                                      ?>
                                                         <tr>
                                                         
                                                        <td><?php echo doccure_get_booking_payment_title( $key );?></td>
                                                        <td> 
                                                         <?php 	
                                                        
										foreach( $value as $key => $vals ) { 
											foreach( $vals as $k => $v ) {
  											?>
										 
                                             
												<p class="p-0 mb-1"><span class="style-lable p-0"><?php echo doccure_get_term_name($k ,'services');?> -<?php echo get_woocommerce_currency_symbol(); ?><?php echo esc_html($v['price']);?></span></p>
											 
										<?php } ?>
									<?php } ?></td>
                                                     </tr>
                                                    <?php } } else { ?>
                                                        <tr>
                                                            <td><?php echo doccure_get_booking_payment_title($key); ?></td>
                                                            <td><?php echo doccure_get_booking_value($value, $key, $order_detail); ?></td>
                                                        </tr>
                                                    <?php }
                                                } else if (!empty($payment_type) && $payment_type === 'subscription') { ?>
                                                    <tr>
                                                        <td><?php echo doccure_get_package_features($key); ?></td>
                                                        <td><?php echo doccure_get_package_feature_value($value, $key); ?></td>
                                                    </tr>
                                                <?php }
                                            } ?>

                                           
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-4 ms-auto">
                        <div class="table-responsive">
                            <table class="invoice-table-two table">
                                <tbody>
                                    <tr>
                                        <th><?php echo esc_html__('Subtotal', 'doccure'); ?>:</th>
                                        <td><span><?php echo wc_price($order->get_subtotal()); ?></span></td>
                                    </tr>
                                    <tr>
                                        <th><?php echo esc_html__('Total', 'doccure'); ?>:</th>
                                        <td><span><?php echo wc_price($order->get_total()); ?></span></td>
                                    </tr>
                                    <tr>
                                        <th><?php echo esc_html__('Payment Method', 'doccure'); ?>:</th>
                                        <td><span><?php echo esc_html($order->get_payment_method_title()); ?></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
							<!-- /Invoice Item -->

        </div>
    </div>
    <?php
    $content = ob_get_clean();
    wp_send_json_success($content);
}


function custom_send_email($to, $subject, $message, $headers) {
    // Send the email using wp_mail
    wp_mail($to, $subject, $message, $headers);
}
 

function add_user_status_filter($views) {
    global $wpdb;

    $all_count = count_users();
    $prefix = $wpdb->prefix; // Get dynamic prefix

    // Count users where `_is_verified` is not 'yes' AND role is 'doctors'
    $pending_count = $wpdb->get_var($wpdb->prepare("
        SELECT COUNT(DISTINCT u.ID) 
        FROM {$wpdb->users} u
        INNER JOIN {$wpdb->usermeta} um1 ON u.ID = um1.user_id
        INNER JOIN {$wpdb->usermeta} um2 ON u.ID = um2.user_id
        WHERE um1.meta_key = '_is_verified' 
        AND um1.meta_value != %s
        AND um2.meta_key = %s
        AND um2.meta_value LIKE %s
    ", 'yes', $prefix . 'capabilities', '%doctors%'));

    $current = isset($_GET['user_status']) ? $_GET['user_status'] : '';

    $views['all'] = "<a href='users.php' class='" . ($current == '' ? 'current' : '') . "'>All ({$all_count['total_users']})</a>";
    $views['pending'] = "<a href='users.php?user_status=pending' class='" . ($current == 'pending' ? 'current' : '') . "'>Pending ({$pending_count})</a>";

    return $views;
}
add_filter('views_users', 'add_user_status_filter');

function filter_users_by_status($query) {
    global $pagenow, $wpdb;

    if (is_admin() && $pagenow == 'users.php' && isset($_GET['user_status'])) {
        $meta_query = [];
        $prefix = $wpdb->prefix; // Get dynamic prefix

        if ($_GET['user_status'] == 'pending') {
            $meta_query[] = [
                'key'     => '_is_verified',
                'value'   => 'yes',
                'compare' => '!=' // Only show users where _is_verified is NOT 'yes'
            ];

            // Ensure only users with the role 'doctors'
            $meta_query[] = [
                'key'     => $prefix . 'capabilities',
                'value'   => 'doctors',
                'compare' => 'LIKE'
            ];
        }

        if (!empty($meta_query)) {
            $query->set('meta_query', $meta_query);
        }
    }
}
add_action('pre_get_users', 'filter_users_by_status');

 

add_action('wp_ajax_get_doctor_id_info', 'get_doctor_id_info_callback');
add_action('wp_ajax_nopriv_get_doctor_id_info', 'get_doctor_id_info_callback'); // if not logged in


function get_doctor_id_info_callback() {
    global $wpdb;

      $doctor_id = isset($_POST['doctor_id_resch']) ? intval($_POST['doctor_id_resch']) : 0;
    $table_name = $wpdb->prefix . "dc_schedule";

    if (!$doctor_id) {
        echo '<option value="">' . esc_html__('No Doctor ID provided.', 'doccure') . '</option>';
        wp_die();
    }

    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $table_name WHERE doctor_id = %d",
            $doctor_id
        ),
        ARRAY_A
    );

    if ($results) {
        echo '<option value="">' . esc_html__('Where to visit?*', 'doccure') . '</option>';
        foreach ($results as $row) {
            $location_title = get_the_title($row['doctor_location']);
            echo '<option data-slot_id="' . intval($row['id']) . '" value="' . esc_attr($row['doctor_id']) . '">' . esc_html($location_title) . '</option>';
        }
    } else {
        echo '<option value="">' . esc_html__('No records found.', 'doccure') . '</option>';
    }

    wp_die();
}add_filter('woocommerce_checkout_redirect_empty_cart', '__return_false');

add_filter('woocommerce_checkout_redirect_empty_cart', '__return_false');

// ====== Jitsi Meeting Shortcode ======
function teledoc_jitsi_shortcode() {
    $room_name = isset($_GET['room']) ? sanitize_text_field($_GET['room']) : '';
    if (!$room_name) {
        return "<p style='text-align:center; font-size:18px; margin-top:50px;'>No meeting room specified.</p>";
    }

    ob_start();
    ?>
    <div id="meet"></div>
    <script src='https://meet.jit.si/external_api.js'></script>
    <script>
        const domain = "meet.jit.si";
        const options = {
            roomName: "<?php echo $room_name; ?>",
            width: "100%",
            height: 600,
            parentNode: document.querySelector('#meet'),
        };
        const api = new JitsiMeetExternalAPI(domain, options);
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('jitsi_meeting', 'teledoc_jitsi_shortcode');
