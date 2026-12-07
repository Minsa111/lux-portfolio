/**
 * Lux Portfolio: lets Yoast SEO analyse what the plugin's shortcodes show on the page.
 * Yoast only reads the editor's raw content, so a page that is just [luxport_blog] or
 * [luxport_location city="…"] would otherwise score "Not available".
 * The rendered HTML comes from /wp-json/luxport/v1/rendered/{post ID} and is added to
 * the content Yoast analyses (only for the analysis; nothing is saved).
 */
( function ( $, wp ) {
	'use strict';
	var NAME = 'luxportShortcodes';
	var rendered = '';
	var started = false;
	var ready = false;

	function done( app ) {
		if ( ! ready ) {
			ready = true;
			app.pluginReady( NAME );
		}
		app.pluginReloaded( NAME );
	}

	function postId() {
		try {
			return wp.data.select( 'core/editor' ).getCurrentPostId();
		} catch ( e ) {
			return 0;
		}
	}

	function hasLuxShortcode() {
		try {
			var c = wp.data.select( 'core/editor' ).getEditedPostContent() || '';
			return /\[(luxport|lux)_[a-z_]+/.test( c );
		} catch ( e ) {
			return false;
		}
	}

	function load( app ) {
		var id = postId();
		if ( ! id ) {
			done( app );
			return;
		}
		wp.apiFetch( { path: '/luxport/v1/rendered/' + id } ).then( function ( res ) {
			rendered = ( res && res.html ) ? String( res.html ) : '';
		} ).catch( function () {
			rendered = '';
		} ).then( function () {
			done( app );
		} );
	}

	function init() {
		var app = window.YoastSEO && window.YoastSEO.app;
		if ( started || ! app || typeof app.registerPlugin !== 'function' ) {
			return;
		}
		started = true;
		app.registerPlugin( NAME, { status: 'loading' } );
		app.registerModification( 'content', function ( content ) {
			return rendered ? content + '\n' + rendered : content;
		}, NAME, 5 );
		load( app );

		// Re-fetch after each save, when the shortcode or its attributes may have changed.
		var wasSaving = false;
		wp.data.subscribe( function () {
			var ed = wp.data.select( 'core/editor' );
			if ( ! ed ) {
				return;
			}
			var saving = ed.isSavingPost() && ! ed.isAutosavingPost();
			if ( wasSaving && ! saving && hasLuxShortcode() ) {
				load( app );
			}
			wasSaving = saving;
		} );
	}

	$( window ).on( 'YoastSEO:ready', init );
	$( function () {
		setTimeout( init, 1500 );
	} );
}( jQuery, window.wp ) );
