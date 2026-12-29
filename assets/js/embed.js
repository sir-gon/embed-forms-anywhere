( function () {
	const script = document.currentScript;
	const { site, form, height, title, auto } = script.dataset;

	if ( ! site || ! form ) {
		return;
	}

	const url = new URL( site );
	url.searchParams.set( 'efcf7_form', form );

	const frame = document.createElement( 'iframe' );
	frame.src = url.href;
	frame.title = title || 'Contact form';
	frame.style.cssText = 'width:100%;border:0;';
	frame.height = height || '500';
	script.after( frame );

	if ( auto === '0' ) {
		return;
	}

	window.addEventListener( 'message', function ( event ) {
		if ( event.origin !== url.origin || event.source !== frame.contentWindow ) {
			return;
		}

		const value = Number( event.data && event.data.efcf7Height );

		if ( value > 0 ) {
			frame.style.height = value + 'px';
		}
	} );
} )();
