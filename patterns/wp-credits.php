<?php
/**
 * Title: WordPress credits
 * Slug: divelo/wp-credits
 * Categories: text
 * Inserter: false
 */
?>

<!-- wp:group {"style":{"layout":{"columnSpan":1,"rowSpan":1,"selfStretch":"fixed","flexSize":"33.3%"},"spacing":{"padding":{"top":"var:preset|spacing|dvl-m","bottom":"var:preset|spacing|dvl-m","left":"var:preset|spacing|dvl-m","right":"var:preset|spacing|dvl-m"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-m);padding-right:var(--wp--preset--spacing--dvl-m);padding-bottom:var(--wp--preset--spacing--dvl-m);padding-left:var(--wp--preset--spacing--dvl-m)">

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