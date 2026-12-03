<?php
/**
 * Title: Page body
 * Slug: divelo/single
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"main","metadata":{"patternName":"divelo/single-main","categories":["layout"]},"layout":{"type":"constrained"}} -->
<main class="wp-block-group">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:0;padding-left:var(--wp--preset--spacing--dvl-l)">

    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Responsive section', 'Block name', 'divelo' ); ?>"},"className":"is-tablet-flex","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
    <div class="wp-block-group is-tablet-flex">

      <!-- wp:pattern {"slug":"divelo/post-content"} /-->

      <!-- wp:template-part {"slug":"sidebar","className":"unwrap-part"} /-->
       
    </div>
    <!-- /wp:group -->
     
  </div>
  <!-- /wp:group -->

</main>
<!-- /wp:group -->