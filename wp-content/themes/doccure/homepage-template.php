<?php
/**
 * Template Name: Home Page Template
 * Template Post Type: page
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <?php
        // Start the loop to display the content of the Home Page
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                the_content(); // Display the content of the Home Page
            endwhile;
        endif;
        ?>
 
    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>
