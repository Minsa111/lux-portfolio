/**
 * Lux Portfolio: lets Yoast SEO analyse what the plugin's shortcodes show on the page.
 * Yoast only reads the editor's raw content, so a page that is just [luxport_blog] or
 * [luxport_location city="…"] would otherwise score "Not available".
 * The rendered HTML comes from /wp-json/luxport/v1/rendered/{post ID}. In the text Yoast
 * analyses (only there; nothing is saved), every luxport_/lux_ shortcode is removed and the
 * rendered HTML goes where the first one was, so the "first paragraph" is the real intro.
 * Breadcrumbs, eyebrows, backgrounds, scripts, styles and SVGs are stripped from that copy.
 * Yoast only accepts a modification once the plugin is "ready": register → ready → modify.
 */
( function ( $, wp ) {
	'use strict';
	var NAME = 'luxportShortcodes';
	var SHORTCODE = /\[\/?(?:luxport|lux)_[^\]]*\]/g;
	var RETRY_MS = 250;
	var RETRY_MAX_MS = 10000;
	var STRIP = 'nav.lux-crumbs, .lux-eyebrow, .lux-bg, .lux-cursor, script, style, svg';

	var rendered = '';
	var loaded = false;   // First fetch finished.
	var loading = false;
	var watching = false; // Save subscription added.
	var retryTimer = null;

	function getApp() {
		var app = window.YoastSEO && window.YoastSEO.app;
		return app && typeof app.registerPlugin === 'function' && typeof app.registerModification === 'function' ? app : null;
	}

	function pluggable( app ) {
		return app.pluggable || null;
	}

	function pluginEntry( app ) {
		var p = pluggable( app );
		return p && p.plugins ? p.plugins[ NAME ] : null;
	}

	function isRegistered( app ) {
		var p = pluggable( app );
		var list = p && p.modifications ? p.modifications.content : null;
		if ( ! list || ! list.length ) {
			return false;
		}
		for ( var i = 0; i < list.length; i++ ) {
			if ( list[ i ] && list[ i ].origin === NAME ) {
				return true;
			}
		}
		return false;
	}

	/** Shortcodes out, rendered HTML in at the first one's position. */
	function modify( content ) {
		content = String( content || '' );
		var first = true;
		return content.replace( SHORTCODE, function () {
			if ( first ) {
				first = false;
				return rendered ? '\n' + rendered + '\n' : '';
			}
			return '';
		} );
	}

	/** Registers the integration (status "loading") once, so Yoast waits for the fetch. */
	function registerPluginOnce( app ) {
		if ( pluginEntry( app ) ) {
			return true;
		}
		try {
			return false !== app.registerPlugin( NAME, { status: 'loading' } );
		} catch ( e ) {
			return false;
		}
	}

	/**
	 * Yoast rejects registerModification() until the plugin's status is "ready"
	 * (_validateOrigin), so the order is: registerPlugin → pluginReady → registerModification.
	 * Idempotent; returns true when the modification is in app.pluggable.modifications.content.
	 */
	function ensure() {
		var app = getApp();
		if ( ! app ) {
			return false;
		}
		if ( isRegistered( app ) ) {
			return true;
		}
		if ( ! registerPluginOnce( app ) ) {
			return false;
		}
		try {
			var entry = pluginEntry( app );
			if ( entry && entry.status !== 'ready' ) {
				app.pluginReady( NAME );
			}
			if ( false === app.registerModification( 'content', modify, NAME, 5 ) ) {
				return false;
			}
		} catch ( e ) {
			return false;
		}
		if ( ! isRegistered( app ) ) {
			return false;
		}
		reanalyse( app );
		return true;
	}

	function reanalyse( app ) {
		try {
			app.pluginReloaded( NAME );
		} catch ( e ) {}
	}

	/** Analysis copy only: drop chrome that would become Yoast's "first paragraph". */
	function clean( html ) {
		if ( ! html || typeof window.DOMParser !== 'function' ) {
			return html || '';
		}
		try {
			var doc = new window.DOMParser().parseFromString( '<!DOCTYPE html><html><body>' + html + '</body></html>', 'text/html' );
			var junk = doc.body.querySelectorAll( STRIP );
			for ( var i = 0; i < junk.length; i++ ) {
				if ( junk[ i ].parentNode ) {
					junk[ i ].parentNode.removeChild( junk[ i ] );
				}
			}
			return doc.body.innerHTML.trim();
		} catch ( e ) {
			return html;
		}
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

	function finish() {
		loaded = true;
		loading = false;
		var app = getApp();
		if ( ! app ) {
			return;
		}
		if ( isRegistered( app ) ) {
			reanalyse( app ); // Re-run with the fetched HTML.
		} else {
			ensure(); // ready → registerModification → pluginReloaded.
		}
	}

	function load() {
		if ( loading ) {
			return;
		}
		var id = postId();
		if ( ! id ) {
			return; // Editor not ready yet; the retry loop calls load() again.
		}
		loading = true;
		wp.apiFetch( { path: '/luxport/v1/rendered/' + id } ).then( function ( res ) {
			rendered = ( res && res.html ) ? clean( String( res.html ) ) : '';
		} ).catch( function () {
			rendered = '';
		} ).then( finish );
	}

	function watchSaves() {
		if ( watching || ! wp.data || ! wp.data.subscribe ) {
			return;
		}
		watching = true;
		// Re-fetch after each save, when the shortcode or its attributes may have changed.
		var wasSaving = false;
		wp.data.subscribe( function () {
			var ed = wp.data.select( 'core/editor' );
			if ( ! ed ) {
				return;
			}
			var saving = ed.isSavingPost() && ! ed.isAutosavingPost();
			if ( wasSaving && ! saving && hasLuxShortcode() ) {
				load();
			}
			wasSaving = saving;
		} );
	}

	/** Keep trying until the modification sticks in Yoast's pluggable, up to RETRY_MAX_MS. */
	function retry() {
		if ( retryTimer ) {
			return;
		}
		var waited = 0;
		retryTimer = setInterval( function () {
			waited += RETRY_MS;
			var app = getApp();
			if ( app ) {
				registerPluginOnce( app );
				if ( loaded ) {
					ensure(); // Re-adds the modification if Yoast reset its pluggable.
				} else {
					load();
				}
			}
			if ( waited >= RETRY_MAX_MS ) {
				clearInterval( retryTimer );
				retryTimer = null;
			}
		}, RETRY_MS );
	}

	function init() {
		var app = getApp();
		if ( app ) {
			registerPluginOnce( app ); // Status "loading" until the fetch is done.
			if ( loaded ) {
				ensure();
			} else {
				load();
			}
		}
		watchSaves();
		retry(); // Also catches Yoast resetting its pluggable shortly after start-up.
	}

	$( window ).on( 'YoastSEO:ready', init );
	$( init );
}( jQuery, window.wp ) );
