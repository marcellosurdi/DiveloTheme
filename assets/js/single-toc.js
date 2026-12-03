function toc() {
	const aside = document.querySelector( 'aside.toc' );
  if( ! aside ) return;

  const tocOverlay = document.createElement( 'DIV' );
  tocOverlay.className = 'toc-overlay';
  document.body.appendChild( tocOverlay );

  const titles = Array.from( document.querySelectorAll( 'h2[id], h3[id]' ) );
  // Adds the site header bar
  titles.unshift( document.querySelector( '#header' ) );

  const ul = aside.querySelector( 'ul' );
  const btnSection = aside.querySelector( '.btn-section' );
  const btn = btnSection.querySelector('.wp-block-button');

	// Reads the custom variable value from the theme.json file
	const documentRef = document.documentElement;
	const mdValue = +window.getComputedStyle( documentRef ).getPropertyValue('--wp--custom--viewport--tablet').trim();

  init();
  onScroll();

  // Click on a table of contents item
  ul.addEventListener( 'click', close );
  btnSection.addEventListener( 'click', toggle );

  window.addEventListener( 'scroll', debounceEvent( onScroll, 50 ) );
  window.addEventListener( 'resize', close );
  tocOverlay.addEventListener( 'click', close );

  /**
   * Dynamically generates the list of article headings
   */
  function init() {
    titles.forEach( title => {
      if( ! title.id || title.id === 'header' || title.id === 'comments' || title.id === 'reply-title' ) return;

      const li = document.createElement( 'LI' );
      const a = document.createElement( 'A' );
      a.href = `#${ title.id }`;
      a.textContent = title.textContent;

      li.appendChild( a );

      ul.appendChild( li );
    } );
  }

  /**
   * Calculates the active item in the table of contents.
	 * Adjusts button visibility on mobile devices.
   */
  function onScroll() {
		let currentScrolltop = window.pageYOffset || document.documentElement.scrollTop;
		const lis = ul.querySelectorAll( 'li' );

		const windowHeight = window.innerHeight;
		const documentHeight = document.documentElement.scrollHeight;

		lis.forEach( li => li.classList.remove( 'active' ) );

		// Automatically activates the last item when near the bottom of the page
		if ( currentScrolltop + windowHeight >= documentHeight - 10 ) {
			lis[ lis.length - 1 ].classList.add( 'active' );
		}
		else {
			let i = lis.length;
			while( --i && currentScrolltop + 50 < titles[ i ].offsetTop ) {}
			lis[ i ].classList.add( 'active' );
		}

		if ( document.documentElement.clientWidth <= mdValue ) {
			aside.classList.add( 'md' );

      ( currentScrolltop > titles[0].offsetHeight ) 
				? btnSection.classList.add( 'show' ) 
				: btnSection.classList.remove( 'show' );
    }
  }

  /**
   * Manages the visibility of the table of contents
   */
  function toggle() {
    ( ul.style.maxHeight && ul.style.maxHeight !== '0px' ) ? close() : open();
  }

  /**
   * Opens the table of contents
   */
  function open() {
    // Prevents page scrolling
    document.body.classList.add( 'no-scroll' );

    // Shows the overlay beneath the table of contents
    tocOverlay.classList.add( 'show' );

    // Dynamically reads the total height of the table of contents even when hidden
    const h = ul.scrollHeight;
    // Triggers the opening animation of the table of contents
    ul.style.maxHeight = h + 'px';

    // Rotates the toggle button icon
    btn.classList.remove( 'icon-chevron-down' );
    btn.classList.add( 'icon-chevron-up' );
  }

  /**
   * Closes the table of contents
   */
  function close() {
		document.documentElement.clientWidth <= mdValue 
			? aside.classList.add( 'md' ) 
			: aside.classList.remove( 'md' );

		// Runs the code only if the overlay is open
    if ( ! tocOverlay.classList.contains( 'show') ) return;

    document.body.classList.remove( 'no-scroll' );

    tocOverlay.classList.remove( 'show' );

    ul.style.maxHeight = '0';

    btn.classList.remove( 'icon-chevron-up' );
    btn.classList.add( 'icon-chevron-down' );
  }
}

/**
 * Executes a listener at the end of a stream of event updates such as 
 * `mousemove`, `resize`, and `scroll` after the specified delay
 */
function debounceEvent( listener, delay ) {
  let timeout;

  return function ( e ) {
    if ( timeout ) {
      clearTimeout( timeout );
    }

    timeout = setTimeout( listener, delay, e );
  };
}

toc();
