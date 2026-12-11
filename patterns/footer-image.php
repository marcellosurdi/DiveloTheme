<?php
/**
 * Title: Footer with image
 * Slug: divelo/footer-image
 * Categories: footer
 * Inserter: false
 */

$privacy_url = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );
?>

<!-- wp:group {"className":"no-underline","backgroundColor":"dvl-grey-800","layout":{"type":"constrained"}} -->
<div class="wp-block-group no-underline has-dvl-grey-800-background-color has-background">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"className":"is-tablet-flex","style":{"elements":{"link":{"color":{"text":"var:preset|color|dvl-grey-100"}},"h4":{"color":{"text":"var:preset|color|dvl-grey-100"}}},"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"textColor":"dvl-grey-100","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
  <div class="wp-block-group is-tablet-flex has-dvl-grey-100-color has-text-color has-link-color" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"style":{"spacing":{"padding":{"right":"var:preset|spacing|dvl-m","left":"var:preset|spacing|dvl-m"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
    <div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--dvl-m);padding-left:var(--wp--preset--spacing--dvl-m)">
      
      <!-- wp:image {"sizeSlug":"full","linkDestination":"none","isDecorative":true} -->
      <figure class="wp-block-image size-full">
        <img src="<?php print esc_url( get_theme_file_uri( 'assets/images/placeholder.webp' ) ); ?>" alt="" role="none" />
      </figure>
      <!-- /wp:image -->

      <!-- wp:pattern {"slug":"divelo/site-name"} /-->

    </div>
    <!-- /wp:group -->

    <!-- wp:pattern {"slug":"divelo/wp-credits"} /-->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
