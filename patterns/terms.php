<?php
/**
 * Title: Taxonomies
 * Slug: divelo/terms
 * Categories: text
 * Inserter: false
 */
?>

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Categories', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-dvl-m-font-size" style="margin-top:var(--wp--preset--spacing--dvl-s);margin-bottom:var(--wp--preset--spacing--dvl-s)">

  <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"95px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
  <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
    <span class="icon">&#xf38c;</span> <?php esc_html_e( 'Categories', 'divelo' ); ?>
  </p>
  <!-- /wp:paragraph -->

  <!-- wp:post-terms {"term":"category","className":"inline"} /-->

</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Tag', 'Block name', 'divelo' ); ?>"},"className":"tags-group","style":{"spacing":{"margin":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"default"}} -->
<div class="wp-block-group tags-group has-dvl-m-font-size" style="margin-top:var(--wp--preset--spacing--dvl-s);margin-bottom:var(--wp--preset--spacing--dvl-s)">
  
  <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
  <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
    <span class="icon">&#xf12f;</span> <?php esc_html_e( 'Tag', 'divelo' ); ?>
  </p>
  <!-- /wp:paragraph -->

  <!-- wp:post-terms {"term":"post_tag","className":"inline"} /-->
  
</div>
<!-- /wp:group -->
