<?php
/**
 * Title: Page body
 * Slug: divelo/index
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} -->
<main class="wp-block-group">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:0;padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Responsive section', 'Block name', 'divelo' ); ?>"},"className":"is-tablet-flex","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
    <div class="wp-block-group is-tablet-flex">
    
      <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Content', 'Block name', 'divelo' ); ?>"},"className":"content","style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"padding":{"bottom":"var:preset|spacing|dvl-xxl","top":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group content" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-xxl)">
        
        <!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[],"format":[],"excludeCurrent":null},"layout":{"type":"constrained"}} -->
        <div class="wp-block-query">
          
          <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( "Archive title", 'Block name', 'divelo' ); ?>"},"className":"archive-title-group","style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s","padding":{"bottom":"var:preset|spacing|dvl-m"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
          <div class="wp-block-group archive-title-group" style="padding-bottom:var(--wp--preset--spacing--dvl-m)">
            <!-- wp:html -->
            <span class="icon has-dvl-xl-font-size">&#xf846;</span>
            <!-- /wp:html -->

            <!-- wp:query-title {"type":"archive","fontSize":"dvl-xl"} /-->
          </div>
          <!-- /wp:group -->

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

      <!-- wp:template-part {"slug":"sidebar","className":"unwrap-part"} /-->

    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

</main>
<!-- /wp:group -->
