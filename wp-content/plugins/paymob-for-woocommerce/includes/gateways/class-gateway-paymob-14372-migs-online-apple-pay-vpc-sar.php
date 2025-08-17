<?php
class Paymob_14372_MIGS_online_APPLE_PAY_VPC_SAR_Gateway extends Paymob_Payment {

	public $id;
	public $method_title;
	public $method_description;
	public $has_fields;
	public function __construct() {
		$this->id                 = 'paymob-14372-migs-online-apple-pay-vpc-sar';
		$this->method_title       = $this->title = __( 'Apple Pay', 'paymob-woocommerce' );
		$this->method_description = $this->description = __( 'Secure Payment Via Paymob Checkout', 'paymob-woocommerce' );
		parent::__construct();
		// config
		$this->init_settings();
	}
	public function admin_options() {
		PaymobAutoGenerate::gateways_method_title( $this->method_title, $this, $this->get_option( 'single_integration_id' ) );
	}
}
