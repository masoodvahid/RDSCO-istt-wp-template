/* دکمه‌های اسلایدر؛ خود جابه‌جایی با scroll-snap مرورگر انجام می‌شود. */
document.querySelectorAll( '.wp-block-istt-slider' ).forEach( ( slider ) => {
	const track = slider.querySelector( '.wp-block-istt-slider__track' );
	const nav = slider.querySelector( '.wp-block-istt-slider__nav' );

	if ( ! track || ! nav ) {
		return;
	}
	nav.hidden = false;

	nav.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( 'button' );
		if ( ! button ) {
			return;
		}
		const slides = [ ...track.children ];
		const start = track.getBoundingClientRect().left;
		const offsets = slides.map( ( slide ) => slide.getBoundingClientRect().left - start );
		const current = offsets.reduce( ( best, offset, i ) => ( Math.abs( offset ) < Math.abs( offsets[ best ] ) ? i : best ), 0 );
		const next = ( current + Number( button.dataset.step ) + slides.length ) % slides.length;

		track.scrollBy( {
			left: offsets[ next ],
			behavior: matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth',
		} );
	} );
} );
