
 
<footer class="homepage_footer <?php if ( !function_exists( 'activate_doccure' ) ) { ?>footer_default <?php } ?>" >
        <?php if ( function_exists( 'activate_doccure' ) ) { ?>
<div class="footer-top">
    <div class="container">
 
        <div class="row">
            <div class="col-lg-3 col-md-4">
                <div class="homepage_firstsec">
                    <?php 
                    if ( is_active_sidebar( 'footer-column-1' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-column-1' ); ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
            <div class="row">

            <div class="col-lg-3 col-md-4">
                <?php 
                if ( is_active_sidebar( 'footer-column-2' ) ) : ?>
                <div id="header-widget-area" class="chw-widget-area widget-area specality_menu" role="complementary">
                <?php dynamic_sidebar( 'footer-column-2' ); ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-3 col-md-4">
            <?php 
                if ( is_active_sidebar( 'footer-column-3' ) ) : ?>
                <div id="header-widget-area" class="chw-widget-area widget-area" role="complementary">
                <?php dynamic_sidebar( 'footer-column-3' ); ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 col-md-4">
            <?php 
                if ( is_active_sidebar( 'footer-column-4' ) ) : ?>
                <div id="social-widget-area" class="chw-widget-area widget-area" role="complementary">
                <?php dynamic_sidebar( 'footer-column-4' ); ?>
                </div>
                <?php endif; ?>
            </div>

            </div>
            </div>

            <div class="col-lg-3 col-md-7">
 
            <?php 
                if ( is_active_sidebar( 'footer-column-5' ) ) : ?>
                <div id="newsletter-widget-area" class="chw-widget-area widget-area" role="complementary">
                <?php dynamic_sidebar( 'footer-column-5' ); ?>
                </div>
                <?php endif; ?>


 </div>

        </div>
    </div>
</div>
<?php } ?>
<div class="footer-bottom">
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 col-lg-6">
                <div class="copyright-text">
                <p class="mb-0">
                <?php   if ( function_exists( 'activate_doccure' ) ) { ?>
                        <?php  echo esc_html(doccure_get_option('footer_copyright')); ?>
                        <?php } else { ?>
                             &copy; <?php echo esc_html('2024 Doccure. All rights reserved.', 'doccure'); ?>  
                         <?php }?> 
                        </p>
				</div>
               
                </div>
                <?php if ( function_exists( 'activate_doccure' ) ) { ?>
                <div class="col-md-6 col-lg-6">
                    <?php 
                        wp_nav_menu( array( 
                    'theme_location' => 'header-privacy-menu', 
                    'container_class' => 'header-privacy-menu' ) );
                    ?> 
                </div>
                <?php }?> 
            </div>
        </div>
    </div>
</div>
</footer>