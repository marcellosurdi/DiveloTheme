<?php
/**
 * Title: Site name
 * Slug: divelo/site-name
 * Categories: text
 * Inserter: false
 */


$privacy_url = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );
?>

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|dvl-s","padding":{"top":"var:preset|spacing|dvl-m","bottom":"var:preset|spacing|dvl-m","left":"var:preset|spacing|dvl-m","right":"var:preset|spacing|dvl-m"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--dvl-m);padding-right:var(--wp--preset--spacing--dvl-m);padding-bottom:var(--wp--preset--spacing--dvl-m);padding-left:var(--wp--preset--spacing--dvl-m)">

  <!-- wp:site-title {"level":4} /-->

  <!-- wp:paragraph {"fontSize":"dvl-m"} -->
  <p class="has-dvl-m-font-size"><a href="<?php echo esc_url( $privacy_url ); ?>" data-type="page" data-id="3"><?php esc_html_e( 'Privacy policy', 'divelo' ); ?></a></p>
  <!-- /wp:paragraph -->

  <!-- wp:social-links {"iconColor":"dvl-grey-100","iconColorValue":"#f0f0f0","openInNewTab":true,"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|dvl-m"}}}} -->
  <ul class="wp-block-social-links has-icon-color is-style-logos-only">
    <!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /-->
    <!-- wp:social-link {"url":"https://github.com/","service":"github"} /-->
  </ul>
  <!-- /wp:social-links -->

</div>
<!-- /wp:group -->
