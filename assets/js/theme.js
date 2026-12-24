( () => {
	const toggle = document.querySelector( '.istt-nav-toggle' );
	const nav = document.getElementById( 'istt-nav' );
	const search = document.querySelector( '.istt-search' );

	const setOpen = ( open ) => {
		toggle.setAttribute( 'aria-expanded', String( open ) );
		nav.classList.toggle( 'is-open', open );
	};

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', () => setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) );

		// آیتم‌های والد منو به # اشاره می‌کنند و نباید صفحه را به بالا بپرانند.
		nav.addEventListener( 'click', ( event ) => {
			if ( event.target.closest( 'a[href="#"]' ) ) {
				event.preventDefault();
			}
		} );
	}

	if ( search ) {
		search.addEventListener( 'toggle', () => search.open && search.querySelector( 'input' ).focus() );
	}

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' ) {
			return;
		}
		if ( nav && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
		if ( search && search.open ) {
			search.open = false;
			search.querySelector( 'summary' ).focus();
		}
	} );
} )();
