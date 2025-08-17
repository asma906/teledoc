<?php
/**
 * Footer Settings
 *
 * @package doccure
 */
return array(
    'title' => esc_html('Footer Settings', 'doccure'),
    'id' => 'Footer_settings',
    'icon' => 'el el-file-edit',
    'fields' => array(

        array(
            'id' => 'footer-layout',
            'type' => 'select',
            'title' => esc_html__('Select Footer Layout', 'doccure'),
            'subtitle' => esc_html__('Please select the footer style to display.', 'doccure'),
            'options' => array(
                 'layout-1' => esc_html__('Header Footer 01', 'doccure'),
                 'layout-2' =>  esc_html__('Header Footer 02', 'doccure'),
            ),
            'default' => 'layout-1',
         ),


         array(
            'id' => 'display-footersocial',
            'type' => 'switch',
            'title' => esc_html__('Display social icons', 'doccure'),
            'default' => 0,
            'subtitle' => esc_html__('Enable to display the social icons.', 'doccure'),
         ),

         array(
            'id' => 'footer_social_title',
            'type' => 'text',
            'title' => esc_html__('Connect With Us', 'doccure'),
            'subtitle' => esc_html__('Please title.', 'doccure'),
            'default'=> esc_html__('Connect With Us', 'doccure'),
            'required' => array('display-footersocial', '=', '1'),
        ),

        array(
            'id' => 'footer_social_facebook',
            'type' => 'text',
            'title' => esc_html__('Facebook ', 'doccure'),
            'subtitle' => esc_html__('Please enter facebook url here.', 'doccure'),
            'default'=> esc_html__('#', 'doccure'),
            'required' => array('display-footersocial', '=', '1'),
        ),

        array(
            'id' => 'footer_social_twitter',
            'type' => 'text',
            'title' => esc_html__('Twitter ', 'doccure'),
            'subtitle' => esc_html__('Please enter twitter url here.', 'doccure'),
            'default'=> esc_html__('#', 'doccure'),
           'required' => array('display-footersocial', '=', '1'),
        ),

        array(
            'id' => 'footer_social_instagram',
            'type' => 'text',
            'title' => esc_html__('Instagram ', 'doccure'),
            'subtitle' => esc_html__('Please enter instagram url here.', 'doccure'),
            'default'=> esc_html__('#', 'doccure'),
            'required' => array('display-footersocial', '=', '1'),
        ),

        array(
            'id' => 'footer_social_pinterest',
            'type' => 'text',
            'title' => esc_html__('Pinterest ', 'doccure'),
            'subtitle' => esc_html__('Please enter pinterest url here.', 'doccure'),
            'default'=> esc_html__('#', 'doccure'),
            'required' => array('display-footersocial', '=', '1'),
        ),

        array(
            'id' => 'footer_social_linkedin',
            'type' => 'text',
            'title' => esc_html__('Linkedin ', 'doccure'),
            'subtitle' => esc_html__('Please enter linkedin url here.', 'doccure'),
            'default'=> esc_html__('#', 'doccure'),
           'required' => array('display-footersocial', '=','1'),
        ),


        array(
            'id' => 'footer_copyright',
            'type' => 'text',
            'title' => esc_html__('Footer copyright', 'doccure'),
            'description' => esc_html__('Copyright text here', 'doccure'),
            'default' => '© 2025 Doccure. All rights reserved.',
        ),
        
        
    ),
);
