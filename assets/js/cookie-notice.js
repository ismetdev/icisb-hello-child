/**
 * Cookie notice. The notice is in every page, hidden. This script shows it until
 * the visitor presses the button, then remembers that for about six months. The
 * page stays cacheable because the server never decides who sees it.
 */
( function () {
	var notice = document.getElementById( 'icisb-cookie' );
	var name = 'icisb_cookie_notice';

	if ( ! notice ) {
		return;
	}

	if ( document.cookie.split( '; ' ).indexOf( name + '=1' ) !== -1 ) {
		return;
	}

	var button = notice.querySelector( '[data-icisb-cookie-ok]' );

	notice.hidden = false;
	document.body.classList.add( 'icisb-has-cookie' );

	button.addEventListener( 'click', function () {
		document.cookie = name + '=1; max-age=15552000; path=/; SameSite=Lax' + ( location.protocol === 'https:' ? '; Secure' : '' );
		notice.hidden = true;
		document.body.classList.remove( 'icisb-has-cookie' );
	} );
}() );
