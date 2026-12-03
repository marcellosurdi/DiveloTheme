<?php
/**
 * Title: Page body
 * Slug: divelo/single-toc
 * Categories: layout
 * Inserter: false
 */
?>

<!-- wp:group {"tagName":"main","metadata":{"patternName":"divelo/single-main","categories":["layout"]},"layout":{"type":"constrained"}} -->
<main class="wp-block-group">
  
  <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Centered section', 'Block name', 'divelo' ); ?>"},"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|dvl-l","right":"var:preset|spacing|dvl-l"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-l);padding-bottom:0;padding-left:var(--wp--preset--spacing--dvl-l)">

    <!-- wp:group {"metadata":{"name":"<?php print esc_attr_x( 'Responsive section', 'Block name', 'divelo' ); ?>"},"className":"is-tablet-flex","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
    <div class="wp-block-group is-tablet-flex">

      <!-- wp:pattern {"slug":"divelo/post-content"} /-->

      <!-- wp:group {"tagName":"aside","metadata":{"name":"<?php print esc_attr_x( 'Table of contents', 'Block name', 'divelo' ); ?>"},"className":"toc","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"33.3%"},"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|dvl-m","right":"var:preset|spacing|dvl-m"}}},"backgroundColor":"dvl-grey-300","layout":{"type":"constrained"}} -->
      <aside class="wp-block-group toc has-dvl-grey-300-background-color has-background" style="padding-top:0;padding-right:var(--wp--preset--spacing--dvl-m);padding-bottom:0;padding-left:var(--wp--preset--spacing--dvl-m)">

        <!-- wp:group {"className":"is-position-sticky","style":{"spacing":{"padding":{"top":"0"}},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
        <div class="wp-block-group is-position-sticky" style="padding-top:0">
          
          <!-- wp:heading {"level":3,"style":{"spacing":{"padding":{"top":"var:preset|spacing|dvl-l","bottom":"0"}}}} -->
          <h3 class="wp-block-heading" style="padding-top:var(--wp--preset--spacing--dvl-l);padding-bottom:0">
            <?php esc_html_e( 'Contents', 'divelo' ); ?>
          </h3>
          <!-- /wp:heading -->

          <!-- wp:html -->
          <nav>
              <ul>
                <li class="active">
                  <a href="#header"><?php esc_html_e( 'Back to top', 'divelo' ); ?></a>
                </li>
              </ul>
            </nav>
          <!-- /wp:html -->
        
        </div>
        <!-- /wp:group -->

        <!-- wp:buttons {"className":"btn-section","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}},"layout":{"type":"flex","justifyContent":"right"}} -->
        <div class="wp-block-buttons btn-section">
          
          <!-- wp:button {"className":"icon-after icon-chevron-down","style":{"border":{"radius":{"topLeft":"0","topRight":"0","bottomLeft":"5px","bottomRight":"var:preset|border-radius|dvl-s"}}}} -->
          <div class="wp-block-button icon-after icon-chevron-down">
            <a class="wp-block-button__link wp-element-button" style="border-top-left-radius:0;border-top-right-radius:0;border-bottom-left-radius:5px;border-bottom-right-radius:var(--wp--preset--border-radius--dvl-s)">
              <?php esc_html_e( 'Contents', 'divelo' ); ?>
            </a>
          </div>
          <!-- /wp:button -->
        
        </div>
        <!-- /wp:buttons -->
      
      </aside>
      <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
     
  </div>
  <!-- /wp:group -->

</main>
<!-- /wp:group -->