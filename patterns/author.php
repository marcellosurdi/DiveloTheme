<?php
/**
 * Title: Page body
 * Slug: divelo/author
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"main","metadata":{"categories":["layout"]},"layout":{"type":"default"}} -->
<main class="wp-block-group">

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Header', 'Block name', 'divelo' ); ?>"},"style":{"background":{"gradient":"var:preset|gradient|dvl-base"},"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"},"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Narrow content', 'Block name', 'divelo' ); ?>"},"style":{"css":"max-width: var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dlayout\u002d\u002dnarrow-size);"},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group has-custom-css">

      <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Author name', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
      <div class="wp-block-group">
        <!-- wp:avatar {"size":50} /-->
        <!-- wp:post-author-name {"fontSize":"dvl-xl"} /-->
      </div>
      <!-- /wp:group -->

      <!-- wp:post-author-biography /-->

    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Narrow content', 'Block name', 'divelo' ); ?>"},"style":{"css":"max-width: var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dlayout\u002d\u002dnarrow-size);"},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group has-custom-css">

      <!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[],"format":[],"excludeCurrent":null},"layout":{"type":"constrained"}} -->
      <div class="wp-block-query">
        
        <!-- wp:post-template {"layout":{"type":"default","columnCount":3}} -->

          <!-- wp:group {"className":"loop-item","style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-m","bottom":"var:preset|spacing|dvl-m","left":"0","right":"0"}}},"layout":{"type":"default"}} -->
          <div class="wp-block-group loop-item" style="padding-top:var(--wp--preset--spacing--dvl-m);padding-right:0;padding-bottom:var(--wp--preset--spacing--dvl-m);padding-left:0">
            <!-- wp:post-title {"isLink":true} /-->
            <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
            <!-- wp:post-excerpt {"moreText":"<?php print esc_attr_x( 'Read more', 'Block name', 'divelo' ); ?>","className":"translate-hover"} /-->
          </div>
          <!-- /wp:group -->

        <!-- /wp:post-template -->

        <!-- wp:query-pagination {"paginationArrow":"chevron","className":"translate-hover","layout":{"type":"flex","justifyContent":"center"}} -->
          <!-- wp:query-pagination-previous {"className":"l-translate"} /-->
          <!-- wp:query-pagination-numbers /-->
          <!-- wp:query-pagination-next /-->
        <!-- /wp:query-pagination -->

        <!-- wp:query-no-results -->
          <!-- wp:paragraph -->
          <p><?php esc_html_e( 'There is no content in this section or matching your search yet', 'divelo' ); ?></p>
          <!-- /wp:paragraph -->
        <!-- /wp:query-no-results -->

      </div>
      <!-- /wp:query -->

    </div>
    <!-- /wp:group -->
  
  </div>
  <!-- /wp:group -->

</main>
<!-- /wp:group -->