/* تب‌ها و انتخاب تصویر در صفحه تنظیمات قالب. بدون جاوااسکریپت همه بخش‌ها زیر هم دیده می‌شوند. */
( () => {
	const root = document.querySelector( '.istt-settings' );
	const form = root.querySelector( 'form' );
	const tabs = [ ...root.querySelectorAll( '.nav-tab' ) ];
	const sections = [ ...root.querySelectorAll( '[data-tab]' ) ];

	const show = () => {
		const slug = sections.some( ( s ) => '#' + s.dataset.tab === location.hash ) ? location.hash : tabs[ 0 ].hash;
		sections.forEach( ( s ) => ( s.hidden = '#' + s.dataset.tab !== slug ) );
		tabs.forEach( ( t ) => {
			const active = t.hash === slug;
			t.classList.toggle( 'nav-tab-active', active );
			active ? t.setAttribute( 'aria-current', 'page' ) : t.removeAttribute( 'aria-current' );
		} );
		// مرورگر hash را بعد از ذخیره نگه می‌دارد و همان تب باز می‌ماند.
		form.action = 'options.php' + slug;
	};

	root.classList.add( 'has-tabs' );
	root.querySelector( '.nav-tab-wrapper' ).hidden = false;
	window.addEventListener( 'hashchange', show );
	show();

	root.querySelectorAll( '[data-image]' ).forEach( ( box ) => {
		const input = box.querySelector( 'input' );
		const img = box.querySelector( 'img' );
		const reset = box.querySelector( '[data-reset]' );
		let frame;

		box.querySelector( '[data-pick]' ).addEventListener( 'click', () => {
			frame ??= wp.media( { library: { type: 'image' }, multiple: false } ).on( 'select', () => {
				const file = frame.state().get( 'selection' ).first().toJSON();
				input.value = file.id;
				img.src = file.sizes?.medium?.url ?? file.url;
				img.hidden = false;
				reset.hidden = false;
			} );
			frame.open();
		} );

		// پیش‌نمایش تصویر پیش‌فرض بعد از ذخیره برمی‌گردد.
		reset.addEventListener( 'click', () => {
			input.value = '0';
			img.hidden = true;
			reset.hidden = true;
		} );
	} );
} )();
