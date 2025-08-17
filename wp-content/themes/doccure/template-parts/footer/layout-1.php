
 

 
<footer class="footer inner-footer footer-info <?php if ( !function_exists( 'activate_doccure' ) ) { ?>footer_default <?php } ?>" >
        <?php if ( function_exists( 'activate_doccure' ) ) { ?>

         
<div class="footer-top">
    <div class="container">
 
        <div class="row">

        <div class="col-lg-8 ">
        <div class="row">
            <div class="col-lg-3 col-md-3">
            <?php 
                    if ( is_active_sidebar( 'footer-style-1-column-1' ) ) : ?>

<div id="header-widget-area" class="chw-widget-area widget-area specality_menu" role="complementary">
                <?php dynamic_sidebar( 'footer-style-1-column-1' ); ?>
                </div>

                     <?php endif; ?>

            </div>

            <div class="col-lg-3 col-md-3">
            <?php 
                    if ( is_active_sidebar( 'footer-style-1-column-2' ) ) : ?>

<div id="header-widget-area" class="chw-widget-area widget-area specality_menu" role="complementary">
                <?php dynamic_sidebar( 'footer-style-1-column-2' ); ?>
                </div>

                     <?php endif; ?>

            </div>

            <div class="col-lg-3 col-md-3">
            <?php 
                    if ( is_active_sidebar( 'footer-style-1-column-3' ) ) : ?>

<div id="header-widget-area" class="chw-widget-area widget-area specality_menu" role="complementary">
                <?php dynamic_sidebar( 'footer-style-1-column-3' ); ?>
                </div>

                     <?php endif; ?>

            </div>

            <div class="col-lg-3 col-md-3">
            <?php 
                    if ( is_active_sidebar( 'footer-style-1-column-4' ) ) : ?>

<div id="header-widget-area" class="chw-widget-area widget-area specality_menu" role="complementary">
                <?php dynamic_sidebar( 'footer-style-1-column-4' ); ?>
                </div>

                     <?php endif; ?>

            </div>


        </div>
        </div>
             
            <div class="col-lg-4 col-md-7">

            <?php 
                if ( is_active_sidebar( 'footer-style-1-column-5' ) ) : ?>
                <div id="newsletter-widget-area" class="chw-widget-area widget-area" role="complementary">
                <?php dynamic_sidebar( 'footer-style-1-column-5' ); ?>
                </div>
                <?php endif; ?>
<?php if(doccure_get_option('display-footersocial')) { ?>

    <div class="social-icon">
										<h6 class="mb-3">Connect With Us</h6>
										<ul>

                                        <?php if(doccure_get_option('footer_social_facebook')) { ?> 
 											<li>
												<a href="<?php echo doccure_get_option('footer_social_facebook'); ?>" target="_blank"><i class="fa-brands fa-facebook"></i></a>
											</li>
                                          <?php } ?>

                                           
                                          
                                          <?php if(doccure_get_option('footer_social_twitter')) { ?> 
											<li>
												<a href="<?php echo doccure_get_option('footer_social_twitter'); ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
											</li>
                                            <?php } ?>
                                          
                                          <?php if(doccure_get_option('footer_social_instagram')) { ?> 
											<li>
												<a href="<?php echo doccure_get_option('footer_social_instagram'); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a>
											</li>
                                            <?php } ?>
                                          
                                          <?php if(doccure_get_option('footer_social_pinterest')) { ?> 
											<li>
												<a href="<?php echo doccure_get_option('footer_social_pinterest'); ?>" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
											</li>
                                            <?php } ?>
                                          
                                          <?php if(doccure_get_option('footer_social_linkedin')) { ?> 
											<li>
												<a href="<?php echo doccure_get_option('footer_social_linkedin'); ?>" target="_blank"><i class="fa-brands fa-pinterest"></i></a>
											</li>
                                            <?php } ?>
										</ul>
 </div>

    <?php } ?>


            
            </div>

  
          

 

        </div>
    </div>

    <div class="footer-bg">
    <img src='<?php echo esc_url( get_template_directory_uri() . "/assets/images/footer/footer-bg-01.png" ); ?>'  class="footer-bg-01">
<img src='<?php echo esc_url( get_template_directory_uri() . "/assets/images/footer/footer-bg-02.png" ); ?>' class="footer-bg-02">
<img src='<?php echo esc_url( get_template_directory_uri() . "/assets/images/footer/footer-bg-03.png" ); ?>'  class="footer-bg-03">
<img src='<?php echo esc_url( get_template_directory_uri() . "/assets/images/footer/footer-bg-04.png" ); ?>'  class="footer-bg-04">
<img src='<?php echo esc_url( get_template_directory_uri() . "/assets/images/footer/footer-bg-05.png" ); ?>' class="footer-bg-05">

 

 </div>

</div>
<?php } ?>
<div class="footer-bottom">
    <div class="container">
        <div class="copyright">
            
                 
                <div class="copyright-text">
                <p class="mb-0">
                <?php   if ( function_exists( 'activate_doccure' ) ) { ?>
                        <?php  echo esc_html(doccure_get_option('footer_copyright')); ?>
                        <?php } else { ?>
                             &copy; <?php echo esc_html('2025 Doccure. All rights reserved.', 'doccure'); ?>  
                         <?php }?> 
                        </p>
				</div>
               
                
                <?php if ( function_exists( 'activate_doccure' ) ) { ?>
                <div class="col-md-6 col-lg-6">
                    <?php 
                        wp_nav_menu( array( 
                    'theme_location' => 'header-privacy-menu', 
                    'container_class' => 'copyright-menu',
                    'menu_class' => 'policy-menu' // Add your custom class here
                     ) );
                    

                    ?> 
                </div>
                <?php }?> 
            
        </div>
    </div>
</div>
</footer>