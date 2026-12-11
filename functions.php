<?php
/**
 * Theme functions and definitions.
 *
 * @package Divelo
 */

declare(strict_types=1);

namespace Divelo;

// Bootstraps the base theme setup if no child theme is handling the instance
if ( ! defined( 'DIVELO_CHILD_LOADED' ) ) {
  require_once get_template_directory() . '/classes/ThemeSetup.php';

  new ThemeSetup();
}