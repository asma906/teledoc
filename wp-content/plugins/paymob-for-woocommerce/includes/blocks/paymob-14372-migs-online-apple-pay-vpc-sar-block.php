<?php
if ( ! class_exists( 'WC_Paymob_14372_MIGS_online_APPLE_PAY_VPC_SAR_Blocks' ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'gateway-blocks.php';

	final class WC_Paymob_14372_MIGS_online_APPLE_PAY_VPC_SAR_Blocks extends Paymob_Gateway_Blocks {

		public function __construct() {
			$this->name = 'paymob-14372-migs-online-apple-pay-vpc-sar';
		}
	}

}
