<?php
/**
 * Title: Sidebar
 * Slug: divelo/sidebar
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"aside","className":"is-tablet-none","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"33.3%"},"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|dvl-m","right":"var:preset|spacing|dvl-m"}}},"backgroundColor":"dvl-grey-300","layout":{"type":"constrained"}} -->
<aside class="wp-block-group is-tablet-none has-dvl-grey-300-background-color has-background" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-m);padding-bottom:0;padding-left:var(--wp--preset--spacing--dvl-m)">
  
  <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-l"}},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
  <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l)">
         
    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading">
      <?php esc_html_e( 'Categories', 'divelo' ); ?>
    </h3>
    <!-- /wp:heading -->

    <!-- wp:categories {"className":"listview translate-hover"} /-->
  
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"padding":{"bottom":"var:preset|spacing|dvl-l"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"wrap"}} -->
  <div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading">
      <?php esc_html_e( 'Recent posts', 'divelo' ); ?>
    </h3>
    <!-- /wp:heading -->

    <!-- wp:latest-posts {"postsToShow":5,"className":"listview translate-hover"} /-->

  </div>
  <!-- /wp:group -->

</aside>
<!-- /wp:group -->
