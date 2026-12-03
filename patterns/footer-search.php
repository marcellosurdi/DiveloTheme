<?php
/**
 * Title: Footer with search bar
 * Slug: divelo/footer-search
 * Categories: footer
 * Inserter: false
 */
?>

<!-- wp:group {"metadata":{"patternName":"divelo/footer-posts","categories":["footer"]},"className":"no-underline","backgroundColor":"dvl-grey-700","layout":{"type":"constrained"}} -->
<div class="wp-block-group no-underline has-dvl-grey-700-background-color has-background">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"className":"is-tablet-flex","style":{"elements":{"link":{"color":{"text":"var:preset|color|dvl-grey-100"}},"h4":{"color":{"text":"var:preset|color|dvl-grey-100"}}},"spacing":{"padding":{"top":"var:preset|spacing|dvl-xxl","bottom":"var:preset|spacing|dvl-xxl","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"textColor":"dvl-grey-100","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
  <div class="wp-block-group is-tablet-flex has-dvl-grey-100-color has-text-color has-link-color" style="padding-top:var(--wp--preset--spacing--dvl-xxl);padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-xxl);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group">
      <!-- wp:heading {"level":4,"className":"is-style-accent-underline"} -->
      <h4 class="wp-block-heading is-style-accent-underline">
        <?php esc_html_e( 'Recent posts', 'divelo' ); ?>
      </h4>
      <!-- /wp:heading -->

      <!-- wp:latest-posts {"postsToShow":5,"fontSize":"dvl-m"} /-->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"layout":{"columnSpan":1,"rowSpan":1},"spacing":{"padding":{"top":"var:preset|spacing|dvl-m","left":"var:preset|spacing|dvl-m"}},"dimensions":{"minWidth":"33%"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"left"}} -->
    <div class="wp-block-group" style="min-width:33%;padding-top:var(--wp--preset--spacing--dvl-m);padding-left:var(--wp--preset--spacing--dvl-m)">
      
      <!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
      <div class="wp-block-group">

        <!-- wp:heading {"level":4,"className":"is-style-accent-underline"} -->
        <h4 class="wp-block-heading is-style-accent-underline">
            <?php esc_html_e( 'Search', 'divelo' ); ?>
        </h4>
        <!-- /wp:heading -->

        <!-- wp:search {"showLabel":false,"placeholder":"<?php print esc_attr_x( 'Search', 'Block name', 'divelo' ); ?>","buttonUseIcon":true} /-->

        <!-- wp:heading {"level":4} -->
        <h4 class="wp-block-heading">
            <?php esc_html_e( 'Categories', 'divelo' ); ?>
        </h4>
        <!-- /wp:heading -->

        <!-- wp:categories {"showPostCounts":true,"style":{"css":"\u0026 {list-style-type: none; padding: 0;} \u0026 li { margin-bottom: var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dspacing\u002d\u002ddvl-m); }"}} /-->

      </div>
      <!-- /wp:group -->
    
    </div>
    <!-- /wp:group -->
  
  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
