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
class Doccure_DoctorsSpecialitiesNew extends Widget_Base {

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
		return 'Doccure_DoctorsSpecialitiesNew';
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
		return __( 'Doctors Specialities New', 'doccure_elementor' );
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
				'label' => __( 'Content', 'plugin-name' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Title', 'doccure_elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Top Specialties', 'doccure_elementor' ),
			)
		);	

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Sub-Title', 'doccure_elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Highlighting the Care & Support', 'doccure_elementor' ),
			)
		);

		$this->add_control(
			'items_count',
			[
				'label' => __('Items to Show', 'plugin-domain'),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 12,
				'default' => 4,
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
			'specialities',
			[
				'label' => __( 'Select Speciality', 'doccure_elementor' ),
				'type' => Controls_Manager::SELECT2,
				'multiple' => false,
				'options' => $this->get_taxonomy_terms( 'specialities' ),
				'default' => [],
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'backgroundimage',
			[
				'label' => __( 'Back Image', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
 				 'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				]
			]
		);

		
		$repeater->add_control(
			'iconimage',
			[
				'label' => __( 'Icons Image', 'doccure_elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
 				 'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				]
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



<section class="speciality-section">
				<div class="container">
					<div class="section-header sec-header-one text-center aos" data-aos="fade-up">
						<span class="badge badge-primary"><?php echo $settings['title']; ?> </span>
						<h2><?php echo $settings['subtitle']; ?></h2>
					</div>
					<div class="owl-carousel spciality-slider aos" data-aos="fade-up" data-items="<?php echo esc_attr($settings['items_count']); ?>">
 				<?php
			foreach ( $settings['tabs'] as $index => $item ) :
				$tab_count = $index + 1;

				$tab_title_setting_key = $this->get_repeater_setting_key( 'tab_title', 'tabs', $index );

				$tab_content_setting_key = $this->get_repeater_setting_key( 'tab_content', 'tabs', $index );

				$this->add_render_attribute( $tab_title_setting_key, [
					'id' => 'elementor-tab-title-' . $id_int . $tab_count,
					'class' => [ 'elementor-tab-title' ],
					'data-tab' => $tab_count,
					'role' => 'tab',
					'aria-controls' => 'elementor-tab-content-' . $id_int . $tab_count,
					'aria-expanded' => 'false',
				] );

				$this->add_render_attribute( $tab_content_setting_key, [
					'id' => 'elementor-tab-content-' . $id_int . $tab_count,
					'class' => [ 'elementor-tab-content', 'elementor-clearfix' ],
					'data-tab' => $tab_count,
					'role' => 'tabpanel',
					'aria-labelledby' => 'elementor-tab-title-' . $id_int . $tab_count,
				] );

				$this->add_inline_editing_attributes( $tab_content_setting_key, 'advanced' );

				$category_id =  $item['specialities'];

				$term = get_term( $category_id, 'specialities' );
				if($term) {
				$category_url = get_term_link( $term );
 				$term_name = $term->name;
				 $post_count = $term->count;
				 $cover_idicon = get_term_meta($term->term_id,'_covericon',true);
				} else {
					$cover_idicon ='';
					$post_count= '0';
					$term_name = 'Name';
				}
  				?>
 
<div class="spaciality-item">
							<div class="spaciality-img">
  
								<?php if($item['backgroundimage']['url']) { ?>
							 <img src="<?php Utils::print_unescaped_internal_string( $this->parse_text_editor( $item['backgroundimage']['url']) ); ?>" alt="img">
 							<?php } ?>

								<span class="spaciality-icon">

								<?php if($item['iconimage']['url']) { ?>
							 <img src="<?php Utils::print_unescaped_internal_string( $this->parse_text_editor( $item['iconimage']['url']) ); ?>" alt="img">
 							<?php } ?>
							
								</span>
							</div>
							<h6><a href="<?php echo $category_url; ?>"><?php echo $term_name;?></a></h6>
							<p class="mb-0"><?php echo $post_count;?> <?php echo esc_html('Doctors', 'doccure_elementor'); ?></p>
						</div>
				 
			<?php endforeach; ?>
			</div>
			<div class="spciality-nav home_new nav-bottom owl-nav"></div>
 				</div>
			</section>
 		<?php
		
	}



	protected function get_taxonomy_terms( $taxonomy ) {
		$terms = get_terms( [
			'taxonomy' => $taxonomy,
			'hide_empty' => false,
		] );
	
		$options = [];
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->term_id ] = $term->name;
			}
		}
	
		return $options;
	}

	
	protected function get_terms($taxonomy) {
			$taxonomies = get_terms( array( 'taxonomy' =>$taxonomy,'hide_empty' => false) );

			$options = [ '' => '' ];
			
			if ( !empty($taxonomies) ) :
				foreach ( $taxonomies as $taxonomy ) {
					$options[ $taxonomy->term_id ] = $taxonomy->name;
				}
			endif;

			return $options;
		}
	
}