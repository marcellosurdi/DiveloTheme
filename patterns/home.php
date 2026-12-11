<?php
/**
 * Title: Page body
 * Slug: divelo/home
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Header', 'Block name', 'divelo' ); ?>"},"backgroundColor":"dvl-grey-300","layout":{"type":"constrained"}} -->
  <div class="wp-block-group has-dvl-grey-300-background-color has-background">
    
    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
      
      <!-- wp:group {"className":"is-tablet-flex","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
      <div class="wp-block-group is-tablet-flex">
        
        <!-- wp:group {"className":"is-tablet-none","style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
        <div class="wp-block-group is-tablet-none">
          
          <!-- wp:html -->
          <span class="icon has-dvl-xl-font-size">&#xf846;</span>
          <!-- /wp:html -->

          <!-- wp:heading {"level":1,"fontSize":"dvl-xl"} -->
          <h1 class="wp-block-heading has-dvl-xl-font-size">
            <?php esc_html_e( 'Recent posts', 'divelo' ); ?>
          </h1>
          <!-- /wp:heading -->
      
        </div>
        <!-- /wp:group -->

        <!-- wp:search {"showLabel":false,"placeholder":"<?php print esc_attr_e( 'Search', 'divelo' ); ?>","buttonUseIcon":true,"style":{"layout":{"selfStretch":"fixed","flexSize":"45%"}}} /--></div>
      <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
  
  </div>
  <!-- /wp:group -->

  <!-- wp:query {"queryId":1,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[],"format":[],"excludeCurrent":null},"layout":{"type":"constrained"}} -->
  <div class="wp-block-query">
    
    <!-- wp:post-template {"metadata":{"name":"<?php print esc_attr_x( 'Timeline wrapper', 'Block name', 'divelo' ); ?>"},"className":"timeline","layout":{"type":"default","columnCount":3}} -->
      
      <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Timeline item', 'Block name', 'divelo' ); ?>"},"className":"timeline-item","layout":{"type":"default"}} -->
      <div class="wp-block-group timeline-item">
        
        <!-- wp:post-date {"isLink":true,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"no-underline"} /-->
        <!-- wp:post-title {"isLink":true} /-->
        <!-- wp:post-featured-image {"isLink":true} /-->

        <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Article metadata', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-group">
          <!-- wp:pattern {"slug":"divelo/terms"} /-->
        </div>
        <!-- /wp:group -->

        <!-- wp:post-excerpt {"moreText":""} /-->
        <!-- wp:read-more {"content":"<?php print esc_attr_x( 'Read more', 'Block name', 'divelo' ); ?>"} /-->
      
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

</main>
<!-- /wp:group -->
