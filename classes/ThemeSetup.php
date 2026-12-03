<?php
/**
 * Main theme setup class.
 *
 * @package Divelo
 */

declare(strict_types=1);

namespace Divelo;

class ThemeSetup {
	/**
	 * Asset filename suffix ('.min' in production).
	 *
	 * @var string
	 */
  protected string $suffix;

	/**
	 * Absolute server path to the parent theme directory.
	 *
	 * @var string
	 */
  protected string $parent_dir;

	/**
	 * URI to the parent theme directory.
	 *
	 * @var string
	 */
  protected string $parent_uri;

	/**
	 * Initializes theme properties and registers WordPress hooks.
	 */
  public function __construct() {
    // Paths always pointing to the parent theme directory
    $this->suffix = SCRIPT_DEBUG ? '' : '.min';
    $this->parent_dir = get_template_directory();
    $this->parent_uri = get_template_directory_uri();

    // Localization, loads the theme's translated strings
    add_action( 'after_setup_theme', [ $this, 'loadDomain' ] );
    
    // Styles and scripts
    // Extracts and enqueues color palette and gradient values from styles/dark.json
    add_action( 'wp_enqueue_scripts', [ $this, 'enqueueDarkCSSVars' ], 20 );
    // Enqueues scripts for the color theme switcher
    add_action( 'wp_head', [ $this, 'enqueueThemeSwitcherScripts' ], 1 );
    // Enqueues the editor styles
    add_action( 'after_setup_theme', [ $this, 'enqueueEditorStyle' ] );
    // Enqueues the root style file for both the frontend and the block editor
    add_action( 'enqueue_block_assets', [ $this, 'enqueueRootStyle' ] );
    // Enqueues the home stylesheet for both the frontend and the block editor
    add_action( 'enqueue_block_assets', [ $this, 'enqueueHomeStyle' ] );
    // Enqueues frontend styles and scripts for the single-toc post template
    add_action( 'wp_enqueue_scripts', [ $this, 'enqueueSingleAssets' ] );
  }

  /**
   * Loads the theme's translated strings.
   *
   * Hooked to 'after_setup_theme'.
   *
   * @return void
   */
  public function loadDomain():void {
    load_theme_textdomain( 'divelo', $this->parent_dir . '/languages' );
  }
  
  /**
   * Extracts color palette and gradient values from styles/dark.json and appends them
   * as inline CSS custom properties to WordPress global styles.
   *
   * Uses a transient tied to the file's last modification timestamp to avoid
   * reading and parsing the JSON file on every page load.
   *
   * Supports both manual theme switching via the `data-theme="dark"` attribute
   * and automatic OS-level dark mode detection via `prefers-color-scheme`.
   * 
   * Hooked to 'wp_enqueue_scripts'.
   *
   * @return void
   */
  public function enqueueDarkCSSVars():void {
    $dark_json_path = get_theme_file_path( 'styles/dark.json' );

    if ( ! file_exists( $dark_json_path ) ) {
      return;
    }

    // Includes file modification time in the transient key for automatic cache busting.
    $file_mtime = filemtime( $dark_json_path );
    $transient_key = 'dvl_dark_css_vars_' . $file_mtime;
    $custom_css = get_transient( $transient_key );

    if ( false === $custom_css ) {
      $dark_data = json_decode( file_get_contents( $dark_json_path ), true );
      $css_vars  = '';

      // Extracts color palette variables.
      if ( ! empty( $dark_data['settings']['color']['palette'] ) ) {
        foreach ( $dark_data['settings']['color']['palette'] as $item ) {
          if ( isset( $item['slug'], $item['color'] ) ) {
            $css_vars .= sprintf(
              '--wp--preset--color--%s: %s;',
              sanitize_title( $item['slug'] ),
              esc_attr( $item['color'] )
            );
          }
        }
      }

      // Extracts gradient variables.
      if ( ! empty( $dark_data['settings']['color']['gradients'] ) ) {
        foreach ( $dark_data['settings']['color']['gradients'] as $item ) {
          if ( isset( $item['slug'], $item['gradient'] ) ) {
            $css_vars .= sprintf(
              '--wp--preset--gradient--%s: %s;',
              sanitize_title( $item['slug'] ),
              esc_attr( $item['gradient'] )
            );
          }
        }
      }

      if ( empty( $css_vars ) ) {
        return;
      }

      // Minifies whitespace slightly before caching.
      $custom_css = sprintf(
        ":root[data-theme='dark']{%1\$s}@media(prefers-color-scheme:dark){:root:not([data-theme='light']){%1\$s}}",
        $css_vars
      );

      set_transient( $transient_key, $custom_css, MONTH_IN_SECONDS );
    }

    // Appends inline styles to WordPress global styles (loaded after theme.json).
    wp_add_inline_style( 'global-styles', $custom_css );
  }

  /**
   * Outputs inline scripts to initialize the color theme before first paint
   * (preventing FOUC) and binds click handlers to theme toggle buttons.
   *
   * Reads the persisted preference from `localStorage` or falls back to the OS
   * `prefers-color-scheme` setting, updating the root `data-theme` attribute
   * accordingly.
   * 
   * Hooked to 'wp_head'.
   * 
   * @return void
   */
  public function enqueueThemeSwitcherScripts():void {
    ?>
    <script>
        (function() {
            const saved_theme = localStorage.getItem('dvl-theme');
            const system_dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved_theme === 'dark' || (!saved_theme && system_dark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else if (saved_theme === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', () => {
          const toggleButtons = document.querySelectorAll('.dvl-theme-toggle');
          const root = document.documentElement;

          const getCurrentTheme = () => {
              const attr = root.getAttribute('data-theme');
              if (attr) return attr;
              return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
          };

          toggleButtons.forEach(btn => {
              btn.addEventListener('click', () => {
                  const current = getCurrentTheme();
                  const next = current === 'dark' ? 'light' : 'dark';

                  root.setAttribute('data-theme', next);
                  localStorage.setItem('dvl-theme', next);
              });
          });
      });
    </script>
    <?php
  }

  /**
   * Enqueues the editor styles.
   * 
   * Hooked to 'after_setup_theme'.
   *
   * @return void
   */
  public function enqueueEditorStyle():void {
    add_editor_style( 'assets/css/editor' . $this->suffix . '.css' );
  }

  /**
   * Enqueues the root style file for both the frontend and the block editor.
   * 
   * Hooked to 'enqueue_block_assets'.
   *
   * @return void
   */
  public function enqueueRootStyle():void {
    wp_enqueue_style(
      'dvl-styles',
      $this->parent_uri . '/style' . $this->suffix . '.css',
      [],
      $this->getAssetVersion( $this->parent_dir . '/style' . $this->suffix . '.css' )
    );
  }

  /**
   * Enqueues the home stylesheet for both the frontend and the block editor.
   *
   * Hooked to 'enqueue_block_assets'.
   *
   * @return void
   */
  public function enqueueHomeStyle():void {
    if ( ! is_admin() && ! is_front_page() ) {
      return;
    }

    wp_enqueue_style(
      'dvl-home',
      $this->parent_uri . '/assets/css/home' . $this->suffix . '.css',
      [],
      $this->getAssetVersion( $this->parent_dir . '/assets/css/home' . $this->suffix . '.css' )
    );
  }

  /**
   * Enqueues frontend styles and scripts for the single-toc post template.
   *
   * Hooked to 'wp_enqueue_scripts'.
   *
   * @return void
   */
  public function enqueueSingleAssets():void {
    if( ! is_single() || ! is_page_template( 'single-toc' ) ) {
      return;
    }

    wp_enqueue_style(
      'dvl-single-toc',
      $this->parent_uri . '/assets/css/single-toc' . $this->suffix . '.css',
      [],
      $this->getAssetVersion( $this->parent_dir . '/assets/css/single-toc' . $this->suffix . '.css' ),
      'all'
    );

    wp_enqueue_script(
      'dvl-single-toc',
      $this->parent_uri . '/assets/js/single-toc' . $this->suffix . '.js',
      [],
      $this->getAssetVersion( $this->parent_dir . '/assets/js/single-toc' . $this->suffix . '.js' ),
      // Loads in footer
      true
    );
  }

  /**
   * Retrieves the asset version based on its last modification time.
   *
   * Uses the file modification timestamp for automatic cache busting.
   * Falls back to a default version string if the file does not exist on the server.
   *
   * @param string $server_path Absolute server path to the asset file.
   * @return string File modification timestamp or fallback version ('1.0.0').
   */
  protected function getAssetVersion( string $server_path ):string {
    return file_exists( $server_path ) ? (string)filemtime( $server_path ) : '1.0.0';
  }
}
