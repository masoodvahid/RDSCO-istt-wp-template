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
	}

	// آیتم‌های والد منو به # اشاره می‌کنند؛ این‌جا دکمه باز و بسته کردن زیرمنو می‌شوند.
	const parents = nav ? [ ...nav.querySelectorAll( '.menu-item-has-children > a[href="#"]' ) ] : [];
	const openParent = ( current ) =>
		parents.forEach( ( link ) => {
			link.parentElement.classList.toggle( 'is-open', link === current );
			link.setAttribute( 'aria-expanded', String( link === current ) );
		} );

	parents.forEach( ( link ) => {
		link.parentElement.classList.add( 'has-toggle' );
		link.setAttribute( 'role', 'button' );
		link.setAttribute( 'aria-expanded', 'false' );
		link.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			openParent( link.parentElement.classList.contains( 'is-open' ) ? null : link );
		} );
		link.addEventListener( 'keydown', ( event ) => {
			if ( event.key === ' ' ) {
				event.preventDefault();
				link.click();
			}
		} );
	} );

	// کلیک یا فوکوس بیرون از منو، زیرمنوی باز را می‌بندد.
	[ 'click', 'focusin' ].forEach( ( type ) =>
		document.addEventListener( type, ( event ) => {
			if ( nav && ! nav.contains( event.target ) && ! toggle.contains( event.target ) ) {
				openParent( null );
				setOpen( false );
			}
		} )
	);

	const clock = document.querySelector( '[data-istt-clock]' );
	if ( clock ) {
		const options = { timeZone: 'Asia/Tehran' };
		const date = new Intl.DateTimeFormat( 'fa-IR-u-ca-persian', { ...options, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' } );
		const time = new Intl.DateTimeFormat( 'fa-IR', { ...options, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' } );
		const tick = () => {
			const now = new Date();
			const part = Object.fromEntries( date.formatToParts( now ).map( ( { type, value } ) => [ type, value ] ) );
			clock.textContent = `${ part.weekday } ${ part.day } ${ part.month } ${ part.year } | ${ time.format( now ) }`;
			setTimeout( tick, 1000 - ( Date.now() % 1000 ) );
		};
		tick();
	}

	if ( search ) {
		search.addEventListener( 'toggle', () => search.open && search.querySelector( 'input' ).focus() );
	}

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' ) {
			return;
		}
		const opened = parents.find( ( link ) => link.parentElement.classList.contains( 'is-open' ) );
		if ( opened ) {
			openParent( null );
			opened.focus();
		} else if ( nav && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
		if ( search && search.open ) {
			search.open = false;
			search.querySelector( 'summary' ).focus();
		}
	} );
} )();
