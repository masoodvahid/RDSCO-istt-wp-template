/* انتخاب رسانه، گالری و ردیف‌های تکرارشونده در پیشخوان. */
( ( $ ) => {
	const pick = ( options, done ) => {
		const frame = wp.media( options );
		frame.on( 'select', () => done( frame.state().get( 'selection' ).toJSON() ) ).open();
	};

	const setMedia = ( box, file ) => {
		const view = box.querySelector( 'img, a' );
		box.querySelector( 'input' ).value = file ? file.id : '';
		view.hidden = ! file;
		box.querySelector( '[data-clear]' ).hidden = ! file;
		if ( file && 'IMG' === view.tagName ) {
			view.src = file.sizes?.medium?.url ?? file.url;
		} else if ( file ) {
			view.href = file.url;
			view.textContent = file.filename;
		}
	};

	const addItem = ( list, prepare ) => {
		const holder = document.createElement( 'div' );
		holder.innerHTML = list.querySelector( ':scope > template' ).innerHTML.replaceAll( '__i__', 'n' + Date.now() );
		const item = holder.firstElementChild;
		prepare?.( item );
		list.querySelector( ':scope > [data-items]' ).append( item );
		return item;
	};

	const syncMax = ( list ) => {
		const max = Number( list.dataset.max );
		if ( max ) {
			list.querySelector( ':scope > [data-add]' ).disabled = list.querySelector( ':scope > [data-items]' ).children.length >= max;
		}
	};

	/* گروه‌های وابسته به دسته: پنهان و disabled می‌شوند تا مقدارشان ارسال نشود. */
	const showGroups = ( categories ) => {
		let simplify = false;
		document.querySelectorAll( '.istt-group[data-categories]' ).forEach( ( group ) => {
			const active = group.dataset.categories.split( ',' ).some( ( id ) => categories.includes( id ) );
			group.disabled = ! active;
			group.closest( '.postbox' )?.classList.toggle( 'istt-group-off', ! active );
			simplify ||= active && 'simplify' in group.dataset;
		} );
		document.body.classList.toggle( 'istt-simple-editor', simplify );
	};

	const watchCategories = () => {
		const editor = document.body.classList.contains( 'block-editor-page' ) && window.wp.data?.select( 'core/editor' );
		if ( editor ) {
			let last;
			const update = () => {
				const ids = ( editor.getEditedPostAttribute( 'categories' ) ?? [] ).map( String );
				if ( ids.join() !== last ) {
					last = ids.join();
					showGroups( ids );
				}
			};
			window.wp.data.subscribe( update );
			update();
			return;
		}

		const update = () => showGroups( [ ...document.querySelectorAll( '#categorychecklist input:checked' ) ].map( ( input ) => input.value ) );
		$( '#categorydiv' ).on( 'change click wpListAddEnd', () => setTimeout( update ) );
		update();
	};

	const sort = ( root ) =>
		$( root )
			.find( '[data-items]' )
			.each( function () {
				const handle = 'UL' === this.tagName ? false : '.istt-row__handle';
				$( this ).sortable( { items: '> *', handle, tolerance: 'pointer', forcePlaceholderSize: true } );
			} );

	document.addEventListener( 'click', ( e ) => {
		const button = e.target.closest( '[data-pick], [data-clear], [data-add], [data-remove]' );
		const box = button?.closest( '[data-istt-media]' );
		const list = button?.closest( '[data-istt-list]' );

		if ( box && 'pick' in button.dataset ) {
			const library = 'image' === box.dataset.isttMedia ? { type: 'image' } : {};
			pick( { library, multiple: false }, ( [ file ] ) => setMedia( box, file ) );
		} else if ( box && 'clear' in button.dataset ) {
			setMedia( box, null );
		} else if ( list && 'remove' in button.dataset ) {
			button.closest( '[data-items] > *' ).remove();
			syncMax( list );
		} else if ( list && 'add' in button.dataset ) {
			if ( 'gallery' === list.dataset.isttList ) {
				pick( { library: { type: 'image' }, multiple: 'add' }, ( files ) =>
					files.forEach( ( file ) =>
						addItem( list, ( item ) => {
							item.querySelector( 'input' ).value = file.id;
							item.querySelector( 'img' ).src = file.sizes?.thumbnail?.url ?? file.url;
						} )
					)
				);
			} else {
				addItem( list ).querySelector( 'input:not([type="hidden"]), select, textarea, button' )?.focus();
				syncMax( list );
			}
		}
	} );

	$( () => {
		sort( document );
		document.querySelectorAll( '[data-istt-list][data-max]' ).forEach( syncMax );
		if ( document.querySelector( '.istt-group' ) ) {
			watchCategories();
		}
	} );
} )( window.jQuery );
