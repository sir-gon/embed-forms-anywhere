( function () {
	const box = document.getElementById( 'efcf7-embed' );

	if ( ! box || window.parent === window ) {
		return;
	}

	new ResizeObserver( function () {
		// Only the height is sent, so any parent origin is acceptable.
		window.parent.postMessage( { efcf7Height: box.scrollHeight }, '*' );
	} ).observe( box );
} )();
