<?php
/**
 * Awesomesauce class.
 *
 * @category   Class
 * @package    ElementorAwesomesauce
 * @subpackage WordPress
 * @author     Ben Marshall <me@benmarshall.me>
 * @copyright  2020 Ben Marshall
 * @license    https://opensource.org/licenses/GPL-3.0 GPL-3.0-only
 * @link       link(https://www.benmarshall.me/build-custom-elementor-widgets/,
 *             Build Custom Elementor Widgets)
 * @since      1.0.0
 * php version 7.3.9
 */

namespace ElementorDoccure\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Scheme_Color;

if ( ! defined( 'ABSPATH' ) ) {
	// Exit if accessed directly.
	exit;
}

/**
 * Awesomesauce widget class.
 *
 * @since 1.0.0
 */
class IconBoxListTwo extends Widget_Base {

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'doccure-iconboxlitingtwp';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Icon Box List 2', 'doccure_elementor' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-slides';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'doccure' );
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls() {
   


		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'doccure_elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		
  
		$this->add_control(
			'style',
			[
				'label' => __( 'Style ', 'plugin-domain' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'style1',
				'options' => [
 					'style1' =>  __( 'Style 1', 'doccure_elementor' ),
					//'style2' =>  __(  'Style 2 ', 'doccure_elementor' ),
   				],
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Compelling Reasons to Choose', 'doccure_elementor' ),
				'label_block' => true,
				 'condition' => [
					'style' => [ 'style1'], 
				],
			]
		);

		$this->add_control(
			'sub_title',
			[
				'label' => esc_html__( 'Sub-Title', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Appliance', 'doccure_elementor' ),
				'label_block' => true,
				'condition' => [
					'style' => [ 'style1'], 
				],
			]
		);


		$this->end_controls_section();
		 
		$this->start_controls_section(
			'section_toggle',
			[
				'label' => esc_html__( 'Toggle', 'doccure_elementor' ),
			]
		);
 		$repeater = new \Elementor\Repeater();
 

		 $repeater->add_control(
			'tab_title',
			[
				'label' => esc_html__( 'Title', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Appliance', 'doccure_elementor' ),
				'label_block' => true,
				 
			]
		);


		$repeater->add_control(
			'tab_content',
			array(
				'label'   => __( 'Content', 'doccure_elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'content here', 'doccure_elementor' ),
			)
		);	

		$repeater->add_control(
			'tab_iconclass',
			[
				'label' => esc_html__( 'Icon Class', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'isax isax-tag-user5 text-orange me-2', 'doccure_elementor' ),
				'label_block' => true,
				'description' => esc_html__( 'Enter the CSS class for the icon. For example: "isax isax-tag-user5 text-orange".', 'doccure_elementor' ),
			]
		);

		$repeater->add_control(
			'tab_url',
			array(
				'label'   => __( 'URL', 'doccure_elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( '#', 'doccure_elementor' ),
			)
		);	
 		
 		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Toggle Items', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => 	[
 					'tab_title' => esc_html__( 'Appliance', 'doccure_elementor' ),
				   ],
 				'title_field' => '{{{ tab_title }}}',
			]
		);
		

	 
		
		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$id_int = substr( $this->get_id_int(), 0, 3 );
		$this->add_inline_editing_attributes( 'title', 'none' );
		$this->add_inline_editing_attributes( 'sub_title', 'none' );
  		?>
 
 
				 
  
 


 <section class="reason-section">
				<div class="container">
					<div class="section-header sec-header-one text-center aos" data-aos="fade-up">
						<span class="badge badge-primary"><?php echo $settings['title']; ?></span>
						<h2><?php echo $settings['sub_title']; ?></h2>
					</div>
					<div class="row row-gap-4 justify-content-center">
				<?php
			foreach ( $settings['tabs'] as $index => $item ) :
				$tab_count = $index + 1;

				$tab_title_setting_key = $this->get_repeater_setting_key( 'tab_title', 'tabs', $index );

				$tab_content_setting_key = $this->get_repeater_setting_key( 'tab_content', 'tabs', $index );
 
  				?>


<div class="col-lg-4 col-md-6">
							<div class="reason-item aos" data-aos="fade-up">
								<h6 class="mb-2"><i class="<?php echo $item['tab_iconclass']; ?>"></i><?php echo $item['tab_title']; ?></h6>
								<p class="fs-14 mb-0"><?php echo $item['tab_content']; ?></p>
							</div>
						</div>
  
   
 				 
			<?php endforeach; ?>

			</div>
				</div>
			</section>
            
		<?php
	}
}