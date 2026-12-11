<?php
/**
 * Title: Page body
 * Slug: divelo/single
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

      <!-- wp:post-title {"level":1,"fontSize":"dvl-xxl"} /-->
      <!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->
      <!-- wp:pattern {"slug":"divelo/metadata"} /-->

    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|dvl-l","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"layout":{"type":"default"}} -->
  <div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-l);padding-left:var(--wp--preset--spacing--dvl-l)">
    
    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Content', 'Block name', 'divelo' ); ?>"},"className":"size-support","layout":{"type":"default"}} -->
    <div class="wp-block-group size-support">

      <!-- wp:post-content {"layout":{"type":"constrained"}} /-->

      <!-- wp:pattern {"slug":"divelo/post-author"} /-->

      <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Post navigation', 'Block name', 'divelo' ); ?>"},"className":"translate-hover","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
      <div class="wp-block-group translate-hover">
        <!-- wp:post-navigation-link {"type":"previous","className":"l-translate icon-before icon-chevron-left"} /-->
        <!-- wp:post-navigation-link {"className":"icon-after icon-chevron-right"} /-->
      </div>
      <!-- /wp:group -->
    
      <!-- wp:comments {"tagName":"section"} -->
      <section class="wp-block-comments">
        
        <!-- wp:comments-title {"level":3} /-->

        <!-- wp:comment-template -->

        <!-- wp:columns -->
        <div class="wp-block-columns">
          
          <!-- wp:column {"width":"40px"} -->
          <div class="wp-block-column" style="flex-basis:40px">
            <!-- wp:avatar {"size":40,"style":{"border":{"radius":"20px"}}} /-->
          </div>
          <!-- /wp:column -->

          <!-- wp:column -->
          <div class="wp-block-column">
            <!-- wp:comment-author-name {"fontSize":"dvl-m"} /-->

            <!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"flex"}} -->
            <div class="wp-block-group" style="margin-top:0px;margin-bottom:0px">
              <!-- wp:comment-date {"fontSize":"dvl-m"} /-->
              <!-- wp:comment-edit-link {"fontSize":"dvl-m"} /-->
            </div>
            <!-- /wp:group -->

            <!-- wp:comment-content /-->

            <!-- wp:comment-reply-link {"fontSize":"dvl-m"} /-->
          </div>
          <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

        <!-- /wp:comment-template -->

        <!-- wp:comments-pagination -->
          <!-- wp:comments-pagination-previous /-->
          <!-- wp:comments-pagination-numbers /-->
          <!-- wp:comments-pagination-next /-->
        <!-- /wp:comments-pagination -->

        <!-- wp:post-comments-form /-->
      
      </section>
      <!-- /wp:comments -->

    </div>
    <!-- /wp:group -->
  
  </div>
  <!-- /wp:group -->

</main>
<!-- /wp:group -->
