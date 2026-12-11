<?php
/**
 * Title: Content
 * Slug: divelo/post-content
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"article","metadata":{"patternName":"divelo/post-content","name":"Contenuto","categories":["layout"]},"className":"content","style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-xxl"}}},"layout":{"type":"constrained"}} -->
<article class="wp-block-group content" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-bottom:var(--wp--preset--spacing--dvl-xxl)">
  
  <!-- wp:post-title {"level":1,"fontSize":"dvl-xxl"} /-->

  <!-- wp:pattern {"slug":"divelo/metadata"} /-->
  
  <!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->

  <!-- wp:post-content /-->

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

</article>
<!-- /wp:group -->