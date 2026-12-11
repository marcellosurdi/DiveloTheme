<?php
/**
 * Title: Taxonomies
 * Slug: divelo/terms
 * Categories: text
 * Inserter: false
 */
?>

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Categories', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}},"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
<div class="wp-block-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
  
  <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"95px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
  <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
    <span class="icon">&#xf38c;</span> <strong><?php esc_html_e( 'Categories', 'divelo' ); ?></strong>
  </p>
  <!-- /wp:paragraph -->

  <!-- wp:post-terms {"term":"category","className":"inline no-underline"} /-->

</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Tags', 'Block name', 'divelo' ); ?>"},"className":"tags-group","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}},"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
<div class="wp-block-group tags-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
  
  <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
  <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
    <span class="icon">&#xf12f;</span> <strong><?php esc_html_e( 'Tags', 'divelo' ); ?></strong></p>
  <!-- /wp:paragraph -->

  <!-- wp:post-terms {"term":"post_tag","className":"inline no-underline"} /-->

</div>
<!-- /wp:group -->
