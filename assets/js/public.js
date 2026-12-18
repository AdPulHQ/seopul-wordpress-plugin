( function () {
	var el = document.getElementById( 'seopul-top-fallback' );
	if ( ! el ) { return; }
	el.style.display = '';
	var header = document.querySelector(
		'#main-header, .site-header-wrap, header.site-header, header#masthead, #masthead, #header, .site-header, header[role="banner"], header'
	);
	if ( header && header.parentNode ) {
		header.parentNode.insertBefore( el, header.nextSibling );
	} else {
		document.body.insertBefore( el, document.body.firstChild );
	}
} )();
