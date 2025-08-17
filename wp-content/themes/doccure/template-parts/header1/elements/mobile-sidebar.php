<?php
/**
 * Template part for header mobile sidebar.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package doccure
 */
?>
<aside class="doccure_aside">
    <div class="doccure_close aside-trigger">
        <i class="fas fa-times"></i>
    </div>
    <?php
    // mobile menu
    doccure_nav_menu('mobile-menu');
    wp_nav_menu( array( 
        'theme_location' => 'menu-right', 
        'container_class' => 'custom-menu-class' ) ); 
     ?>
       
</aside>
<div class="doccure_aside-overlay aside-trigger"></div>
