/* رفتار دو بخش صفحه اصلی: پنل شبکه‌های تخصصی و گردونه خبر. بدون این فایل هر دو خوانا می‌مانند. */
( () => {
	const button = ( className, label ) => {
		const el = document.createElement( 'button' );
		el.type = 'button';
		el.className = className;
		el.setAttribute( 'aria-label', label );
		return el;
	};

	document.querySelectorAll( '.istt-networks' ).forEach( ( root, r ) => {
		const items = [ ...root.children ].filter( ( item ) => item.querySelector( '.istt-network__copy' ) );
		if ( items.length < 2 ) {
			return;
		}

		const open = ( current ) =>
			items.forEach( ( item ) => {
				item.classList.toggle( 'is-open', item === current );
				item.querySelector( '.istt-network__toggle' ).setAttribute( 'aria-expanded', String( item === current ) );
			} );

		items.forEach( ( item, i ) => {
			const copy = item.querySelector( '.istt-network__copy' );
			const toggle = button( 'istt-network__toggle', copy.querySelector( 'h2, h3, h4' )?.textContent.trim() || `${ i + 1 }` );
			copy.id ||= `istt-network-${ r }-${ i }`;
			toggle.setAttribute( 'aria-controls', copy.id );
			toggle.addEventListener( 'click', () => open( item ) );
			item.prepend( toggle );
		} );
		open( items[ 0 ] );
		root.classList.add( 'is-ready' );
	} );

	document.querySelectorAll( '.istt-news-carousel' ).forEach( ( root ) => {
		const track = root.querySelector( '.wp-block-post-template' );
		const slides = track ? [ ...track.children ] : [];
		if ( slides.length < 2 ) {
			return;
		}

		// فاصله هر اسلاید تا لبه گردونه؛ علامت آن در راست‌به‌چپ هم درست است.
		const offset = ( slide ) => slide.getBoundingClientRect().left - track.getBoundingClientRect().left;
		const active = () => slides.reduce( ( best, slide, i ) => ( Math.abs( offset( slide ) ) < Math.abs( offset( slides[ best ] ) ) ? i : best ), 0 );
		const go = ( i ) =>
			track.scrollBy( {
				left: offset( slides[ ( i + slides.length ) % slides.length ] ),
				behavior: matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth',
			} );

		const arrow = ( step, label, path ) => {
			const el = button( 'istt-news-carousel__arrow', label );
			el.dataset.step = step;
			el.innerHTML = `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${ path }"/></svg>`;
			el.addEventListener( 'click', () => go( active() + step ) );
			return el;
		};

		const dots = document.createElement( 'div' );
		dots.className = 'istt-news-carousel__dots';
		slides.forEach( ( slide, i ) => {
			const dot = button( '', `خبر ${ ( i + 1 ).toLocaleString( 'fa-IR' ) } از ${ slides.length.toLocaleString( 'fa-IR' ) }` );
			dot.addEventListener( 'click', () => go( i ) );
			dots.append( dot );
		} );

		// فقط خبرِ دیده‌شده با Tab قابل دسترسی است.
		const update = () => {
			const current = active();
			slides.forEach( ( slide, i ) => {
				slide.inert = i !== current;
				dots.children[ i ].setAttribute( 'aria-current', String( i === current ) );
			} );
		};
		let timer;
		track.addEventListener(
			'scroll',
			() => {
				clearTimeout( timer );
				timer = setTimeout( update, 100 );
			},
			{ passive: true }
		);

		root.append( arrow( -1, 'خبر قبلی', 'm9 5 7 7-7 7' ), dots, arrow( 1, 'خبر بعدی', 'm15 5-7 7 7 7' ) );
		update();
	} );
} )();
