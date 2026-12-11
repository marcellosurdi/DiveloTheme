<?php
/**
 * Title: 404 page
 * Slug: divelo/404
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"style":{"spacing":{"blockGap":"0"},"css":"height: calc((100vh - var(--wp-admin--admin-bar--height, 0px)) / 2);"},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"bottom"}} -->
<div class="wp-block-group has-custom-css">
  
  <!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|dvl-grey-500"}}},"css":"line-height: .8; font-size: 180px;"},"textColor":"dvl-grey-500","fontFamily":"dvl-oswald"} -->
  <p class="has-custom-css has-dvl-grey-500-color has-text-color has-link-color has-dvl-oswald-font-family">404</p>
  <!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"css":"min-height: 200px; height: calc((100vh - var(--wp-admin--admin-bar--height, 0px)) / 2); text-align: center;","spacing":{"padding":{"top":"var:preset|spacing|dvl-xl","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"backgroundColor":"dvl-grey-500","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-custom-css has-dvl-grey-500-background-color has-background" style="padding-top:var(--wp--preset--spacing--dvl-xl);padding-right:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
  
  <!-- wp:heading {"level":1} -->
  <h1 class="wp-block-heading"><?php esc_html_e( 'Oops! Page not found', 'divelo' ); ?></h1>
  <!-- /wp:heading -->

  <!-- wp:paragraph -->
  <p><?php esc_html_e( 'The page you requested does not exist or has been moved', 'divelo' ); ?></p>
  <!-- /wp:paragraph -->

  <!-- wp:buttons -->
  <div class="wp-block-buttons">
    <!-- wp:button -->
    <div class="wp-block-button">
      <a href="/" class="wp-block-button__link wp-element-button">
        <?php esc_html_e( 'Back to home', 'divelo' ); ?>
      </a>
    </div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->

</div>
<!-- /wp:group -->