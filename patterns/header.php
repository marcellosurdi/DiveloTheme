<?php
/**
 * Title: Header
 * Slug: divelo/header
 * Categories: header
 * Inserter: false
 */
?>

<!-- wp:group {"style":{"background":{"gradient":"var:preset|gradient|dvl-contrast"}},"layout":{"type":"constrained"},"anchor":"header"} -->
<div id="header" class="wp-block-group">
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s","padding":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}},"elements":{"link":{"color":{"text":"var:preset|color|dvl-grey-100"}}}},"textColor":"dvl-grey-100","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
  <div class="wp-block-group has-dvl-grey-100-color has-text-color has-link-color" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:site-title {"level":0,"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"dvl-xxxl","fontFamily":"dvl-oswald"} /-->

    <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group">
      
      <!-- wp:navigation {"overlay":"overlay","overlayBackgroundColor":"dvl-grey-700","overlayTextColor":"dvl-grey-100"} /-->

      <!-- wp:html -->
      <button type="button" class="dvl-theme-toggle">
          <span class="icon icon-sun">&#xf1dc;</span>
          <span class="icon icon-moon">&#xf023;</span>
      </button>
      <!-- /wp:html -->
    
    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->