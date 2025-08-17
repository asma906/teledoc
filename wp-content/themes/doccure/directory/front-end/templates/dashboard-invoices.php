<?php
global $current_user, $wp_roles, $userdata, $post, $paged, $woocommerce;
global $wpdb;

$identity       = !empty($_GET['identity']) ? $_GET['identity'] : "";
$ref            = !empty($_GET['ref']) ? $_GET['ref'] : "";

$show_posts     = get_option('posts_per_page');
$date_formate   = get_option('date_format');

$pg_page        = get_query_var('page') ? get_query_var('page') : 1; //rewrite the global var
$pg_paged       = get_query_var('paged') ? get_query_var('paged') : 1; //rewrite the global var

//paged works on single pages, page - works on homepage
$paged          = max($pg_page, $pg_paged);
$current_page   = $paged;
$price_symbol   = doccure_get_current_currency();
?>

<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 float-right">

<div class="dashboard-header">
     <h3><?php esc_html_e('Invoices', 'doccure'); ?></h3>
 
 </div>

    <div class="custom-new-table">
        
        <div class="table-responsive">
            <table class="table table-hover table-center mb-0">
                <?php
                if (class_exists('WooCommerce')) { 


                    $customer_orders = wc_get_orders( apply_filters( 'woocommerce_my_account_my_orders_query', 
													array( 
															'customer' 	=> $current_user->ID, 
														  	'page' 		=> $current_page, 
														  	'paginate' 	=> true,
														   'limit' 		=> $show_posts,
														 ) 
												   ) 
												);
					?>
					<thead>
						<tr>
							<th><?php esc_html_e( 'Order ID', 'doccure' ); ?></th>
							<th><?php esc_html_e( 'Created date', 'doccure' ); ?></th>
							<th><?php esc_html_e( 'Amount', 'doccure' ); ?></th>
							<th><?php esc_html_e( 'Action', 'doccure' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php 
						if ( !empty(  $customer_orders->orders ) ) {
							$count_post 	= count($customer_orders->orders); 
							foreach ( $customer_orders->orders as $customer_order ){
								$order      	= wc_get_order( $customer_order );
								$data_created	= $order->get_date_created();
								$actions 		= wc_get_account_orders_actions( $order ); ?>
								<tr>
									<td><?php echo intval($order->get_id());?></td>
									<td><?php echo date_i18n($date_formate,strtotime($data_created));?></td>
									<td><?php echo esc_html($price_symbol['symbol'].$order->get_total());?></td>
									<td>
                                    <div class="action-item">
                                    <a href="javascript:void(0);" class="view-invoice" data-order-id="<?php echo intval($order->get_id()); ?>" data-bs-toggle="modal" data-bs-target="#invoice_view">
                                    <i class="isax isax-link-2"></i>
</a>

<?php
												if ( ! empty( $actions ) ) {
													foreach ( $actions as $key => $action ) {
                                                        if($key!='view') { 
														echo '<a target="_blank" href="' . esc_url( $action['url'] ) . '" class="btn btn-sm btn-primary-gradient rounded-pill ms-2 ' . sanitize_html_class( $key ) . '">' . esc_html( $action['name'] ) . '</a>';
													} }
												}
											?>

                                    </div>

										 
									</td>
								</tr>
							<?php } ?>
						<?php } ?>
					</tbody>
				</table>
                
                <?php } else {
                    do_action('doccure_empty_records_html', '', esc_html('WooCommerce should be installed for payments. Please contact the administrator.', 'doccure'), true);
                } 

                if (empty($customer_orders->orders)) {
                    do_action('doccure_empty_records_html', 'dc-empty-invoices', esc_html__('No order has been made yet.', 'doccure'), true);
                }

                ?>
        </div>
    </div>

   <?php  if (1 < $customer_orders->max_num_pages) { ?>
                    <nav class="dc-pagination_old pagination dashboard-pagination">
    <ul>
        <?php
        global $wp_query;

        $big = 999999999; // An unlikely number to replace for the `base`
        $pagination_links = paginate_links(array(
            'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format'    => '?paged=%#%',
            'current'   => max(1, get_query_var('paged')),
            'total'     => $customer_orders->max_num_pages,
            'prev_text' => 'Prev',
            'next_text' => 'Next',
            'type'      => 'array', // Generates the pagination as an array for more control
        ));

        if ($pagination_links) {
            foreach ($pagination_links as $link) {
                // Check for 'current' class to add `dc-active`
                if (strpos($link, 'current') !== false) {
                    echo '<li class="dc-active">' . str_replace('current', '', $link) . '</li>';
                } elseif (strpos($link, 'prev') !== false) {
                    echo '<li class="dc-prevpage">' . $link . '</li>';
                } elseif (strpos($link, 'next') !== false) {
                    echo '<li class="dc-nextpage">' . $link . '</li>';
                } else {
                    echo '<li>' . $link . '</li>';
                }
            }
        }
        ?>
    </ul>
</nav>

 

                <?php } ?>

</div>

<div class="modal fade custom-modals" id="invoice_view">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><?php echo esc_html('View Invoice','doccure'); ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>				
            <div class="modal-body pb-0" id="invoice-modal-body">
             </div>
        </div>
    </div>
</div>
 




<?php
$script = "
     jQuery('.dc-tablecategories').basictable({
        breakpoint: 767
    });
";
wp_add_inline_script('doccure_basictable_js', $script, 'after');
?>
 