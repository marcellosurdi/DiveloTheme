<?php
/**
 * Title: Mobile menu
 * Slug: divelo/overlay
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"aside","className":"overlay-menu","style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-xl","right":"var:preset|spacing|dvl-xl","bottom":"var:preset|spacing|dvl-xl","left":"var:preset|spacing|dvl-xl"}},"dimensions":{"minHeight":"100vh"},"background":{"gradient":"var:preset|gradient|dvl-contrast"}}} -->
<aside class="wp-block-group overlay-menu" style="min-height:100vh;padding-top:var(--wp--preset--spacing--dvl-xl);padding-right:var(--wp--preset--spacing--dvl-xl);padding-bottom:var(--wp--preset--spacing--dvl-xl);padding-left:var(--wp--preset--spacing--dvl-xl)">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Close button', 'Block name', 'divelo' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
  <div class="wp-block-group">
    <!-- wp:navigation-overlay-close {"style":{"elements":{"link":{"color":{"text":"var:preset|color|dvl-contrast"}}}},"textColor":"dvl-grey-100"} /-->
  </div>
  <!-- /wp:group -->

  <!-- wp:navigation {"textColor":"dvl-grey-100","showSubmenuIcon":false,"submenuVisibility":"always","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->

</aside>
<!-- /wp:group -->