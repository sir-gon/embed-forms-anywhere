( function () {
	const box = document.getElementById( 'emfa-embed' );

	if ( ! box || window.parent === window ) {
		return;
	}

	new ResizeObserver( function () {
		// Only the height is sent, so any parent origin is acceptable.
		window.parent.postMessage( { emfaHeight: Math.ceil( box.getBoundingClientRect().bottom ) }, '*' );
	} ).observe( box );
} )();
