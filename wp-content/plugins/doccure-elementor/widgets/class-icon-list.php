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
class IconBoxList extends Widget_Base {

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
		return 'doccure-iconboxliting';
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
		return __( 'Icon Box List', 'doccure_elementor' );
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
			'tab_url',
			array(
				'label'   => __( 'URL', 'doccure_elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( '#', 'doccure_elementor' ),
			)
		);	

		$repeater->add_control(
			'tab_image',
			[
				'label' => __( 'Left Image', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
 				 'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				]
			]
		);

        $repeater->add_control(
            'tab_iconback',
            [
                'label' => __( 'Icon Background', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ff0000', // Default color (red)
              ]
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
		$this->add_inline_editing_attributes( 'subtitle', 'none' );
  		?>
 
 
				 
  
 


 <div class="list-section">
				<div class="container">
					<div class="list-card card mb-0">
						<div class="card-body">
							<div class="d-flex align-items-center justify-content-center justify-content-xl-between flex-wrap gap-4 list-wraps">
								 
							

  

				<?php
			foreach ( $settings['tabs'] as $index => $item ) :
				$tab_count = $index + 1;

				$tab_title_setting_key = $this->get_repeater_setting_key( 'tab_title', 'tabs', $index );

				$tab_content_setting_key = $this->get_repeater_setting_key( 'tab_content', 'tabs', $index );
 
  				?>


<a href="<?php echo $item['tab_url']; ?>" class="list-item aos aos-init aos-animate" data-aos="fade-up">
									<div class="list-icon" style="background:<?php echo $item['tab_iconback']; ?>">
                                    <?php if($item['tab_image']['url']) { ?>
										<img src="<?php Utils::print_unescaped_internal_string( $this->parse_text_editor( $item['tab_image']['url']) ); ?>" alt="img">
                                        <?php } ?>
									</div>
									<h6 class="mb-0"><?php echo $item['tab_title']; ?></h6>
								</a>

   
 				 
			<?php endforeach; ?>

            </div>
						</div>		
					</div>
				</div>
			</div>

		<?php
	}
}