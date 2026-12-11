<?php
/**
 * Title: Article metadata
 * Slug: divelo/metadata
 * Categories: text
 * Inserter: false
 */
?>

<!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Article metadata', 'Block name', 'divelo' ); ?>"},"className":"metadata","style":{"spacing":{"margin":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-m"},"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group metadata" style="margin-top:var(--wp--preset--spacing--dvl-l);margin-bottom:var(--wp--preset--spacing--dvl-m)">

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Published on', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}},"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
      <span class="icon">&#xf3e4;</span> <strong><?php esc_html_e( 'Published on', 'divelo' ); ?></strong>
    </p>
    <!-- /wp:paragraph -->

    <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"inline"} /-->
  
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Updated on', 'Block name', 'divelo' ); ?>"},"className":"post-modified-group","style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}},"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group post-modified-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
      <span class="icon">&#xf122;</span> <strong><?php esc_html_e( 'Updated on', 'divelo' ); ?></strong>
    </p>
    <!-- /wp:paragraph -->

    <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"modified"}}}},"className":"wp-block-post-date__modified-date inline"} /-->
     
  </div>
  <!-- /wp:group -->

  <!-- wp:pattern {"slug":"divelo/terms"} /-->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Time to read', 'Block name', 'divelo' ); ?>"},"style":{"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}},"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
      <span class="icon">&#xf5f5;</span> <strong><?php esc_html_e( 'Time to read', 'divelo' ); ?></strong>
    </p>
    <!-- /wp:paragraph -->

    <!-- wp:post-time-to-read {"className":"inline"} /-->
     
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Word count', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s","left":"var:preset|spacing|dvl-s","right":"var:preset|spacing|dvl-s"}},"border":{"radius":{"topLeft":"var:preset|border-radius|dvl-s","topRight":"var:preset|border-radius|dvl-s","bottomLeft":"var:preset|border-radius|dvl-s","bottomRight":"var:preset|border-radius|dvl-s"}}},"backgroundColor":"dvl-base","fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group has-dvl-base-background-color has-background has-dvl-m-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--dvl-s);border-top-right-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-left-radius:var(--wp--preset--border-radius--dvl-s);border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s);padding-top:var(--wp--preset--spacing--dvl-s);padding-right:var(--wp--preset--spacing--dvl-s);padding-bottom:var(--wp--preset--spacing--dvl-s);padding-left:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)">
      <span class="icon">&#xf454;</span> <strong><?php esc_html_e( 'Word count', 'divelo' ); ?></strong>
    </p>
    <!-- /wp:paragraph -->

    <!-- wp:post-time-to-read {"displayMode":"words","className":"inline"} /-->
     
  </div>
  <!-- /wp:group -->
  
</div>
<!-- /wp:group -->
