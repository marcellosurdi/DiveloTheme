<?php
/**
 * Title: Crediti WordPress
 * Slug: divelo/wp-credits
 * Categories: text
 * Inserter: false
 */
?>

<!-- wp:group {"style":{"layout":{"columnSpan":1,"rowSpan":1},"spacing":{"padding":{"top":"var:preset|spacing|dvl-m"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"left"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-m)">
  
  <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
  <figure class="wp-block-image size-full">
    <img src="<?php print esc_url( get_theme_file_uri( 'assets/images/placeholder.png' ) ); ?>" alt=""/>
  </figure>
  <!-- /wp:image -->

  <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-m"}},"layout":{"type":"flex","orientation":"vertical"}} -->
  <div class="wp-block-group">
    <!-- wp:site-title {"level":4} /-->

    <!-- wp:paragraph {"fontSize":"dvl-m"} -->
    <p class="has-dvl-m-font-size">
      <?php printf(
        /* translators: %s: WordPress link. */
        esc_html__( 'Proudly powered by %s', 'divelo' ),
        '<a href="' . esc_url( __( 'https://wordpress.org', 'divelo' ) ) . '" target="_blank" rel="nofollow">WordPress</a>'
      );
      ?>
    </p>
    <!-- /wp:paragraph -->
  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->