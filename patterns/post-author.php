<?php
/**
 * Title: Post author
 * Slug: divelo/post-author
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Author', 'Block name', 'divelo' ); ?>","patternName":"divelo/post-author","categories":["layout"]},"style":{"background":{"gradient":"var:preset|gradient|dvl-base"},"spacing":{"padding":{"top":"var:preset|spacing|dvl-m","bottom":"var:preset|spacing|dvl-m","left":"var:preset|spacing|dvl-m","right":"var:preset|spacing|dvl-m"},"margin":{"top":"var:preset|spacing|dvl-xxl"}},"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);margin-top:var(--wp--preset--spacing--dvl-xxl);padding-top:var(--wp--preset--spacing--dvl-m);padding-right:var(--wp--preset--spacing--dvl-m);padding-bottom:var(--wp--preset--spacing--dvl-m);padding-left:var(--wp--preset--spacing--dvl-m)">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Name', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
  <div class="wp-block-group">
    <!-- wp:avatar {"size":50,"isLink":true} /-->
    <!-- wp:post-author-name {"isLink":true,"className":"no-underline","fontSize":"dvl-xl"} /-->
  </div>
  <!-- /wp:group -->

  <!-- wp:post-author-biography /-->

</div>
<!-- /wp:group -->