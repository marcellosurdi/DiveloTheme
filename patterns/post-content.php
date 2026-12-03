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

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Author', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
  <div class="wp-block-group">
    <!-- wp:avatar {"size":36,"isLink":true} /-->
    <!-- wp:post-author-name {"fontSize":"dvl-m"} /-->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Published on', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s","margin":{"top":"var:preset|spacing|dvl-l","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"flex","flexWrap":"nowrap"}} -->
  <div class="wp-block-group has-dvl-m-font-size" style="margin-top:var(--wp--preset--spacing--dvl-l);margin-bottom:var(--wp--preset--spacing--dvl-s)">
    <!-- wp:paragraph -->
    <p><span class="icon">&#xf3e4;</span> <?php esc_html_e( 'Published on', 'divelo' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Updated on', 'Block name', 'divelo' ); ?>"},"className":"post-modified-group","style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s","margin":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"flex","flexWrap":"nowrap"}} -->
  <div class="wp-block-group has-dvl-m-font-size post-modified-group" style="margin-top:var(--wp--preset--spacing--dvl-s);margin-bottom:var(--wp--preset--spacing--dvl-s)">
    <!-- wp:paragraph -->
    <p><span class="icon">&#xf122;</span> <?php esc_html_e( 'Updated on', 'divelo' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"modified"}}}},"className":"wp-block-post-date__modified-date"} /-->
  </div>
  <!-- /wp:group -->

  <!-- wp:pattern {"slug":"divelo/terms"} /-->

  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Time to read', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group has-dvl-m-font-size" style="margin-top:var(--wp--preset--spacing--dvl-s);margin-bottom:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)"><span class="icon">&#xf5f5;</span> <?php esc_html_e( 'Time to read', 'divelo' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:post-time-to-read {"className":"inline"} /-->
  
  </div>
  <!-- /wp:group -->


  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Word count', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|dvl-s","bottom":"var:preset|spacing|dvl-s"}}},"fontSize":"dvl-m","layout":{"type":"default"}} -->
  <div class="wp-block-group has-dvl-m-font-size" style="margin-top:var(--wp--preset--spacing--dvl-s);margin-bottom:var(--wp--preset--spacing--dvl-s)">
    
    <!-- wp:paragraph {"className":"inline","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"50px"},"spacing":{"padding":{"right":"var:preset|spacing|dvl-s"}}}} -->
    <p class="inline" style="padding-right:var(--wp--preset--spacing--dvl-s)"><span class="icon">&#xf454;</span> <?php esc_html_e( 'Word count', 'divelo' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:post-time-to-read {"displayMode":"words","className":"inline"} /-->

  </div>
  <!-- /wp:group -->


  <!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->

  <!-- wp:post-content /-->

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