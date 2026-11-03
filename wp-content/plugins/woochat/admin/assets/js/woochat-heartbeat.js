'use strict';

(function() {
	document.addEventListener( 'DOMContentLoaded', function() {
		if ( typeof wp === 'undefined' || ! wp.heartbeat || typeof jQuery === 'undefined' ) {
			return;
		}

		var data = window.woochatHeartbeatData || {};
		var strings = data.strings || {};
		var baseTitle = document.title.replace( /^\(\d+\)\s*/, '' ) || strings.titleBase || 'Live Chat';
		var state = {
			currentSessionId: null,
			unreadTotal: 0,
			toasts: [],
			lastCheckedAt: new Date().toISOString(),
		};

		var urlParams = new URLSearchParams( window.location.search );
		if ( urlParams.has( 'session' ) ) {
			state.currentSessionId = parseInt( urlParams.get( 'session' ), 10 );
		}

		// jQuery is required for WordPress Heartbeat API event binding.
		jQuery( document ).on( 'heartbeat-send.woochat', function( e, payload ) {
			payload.woochat = {
				current_session_id: state.currentSessionId,
				last_checked_at: state.lastCheckedAt,
			};
		});

		jQuery( document ).on( 'heartbeat-tick.woochat', function( e, payload ) {
			// Advance the cursor on every tick, even quiet ones, so a later tick
			// never replays messages that arrived during a quiet window.
			state.lastCheckedAt = new Date().toISOString();

			var response = payload && payload.woochat;
			if ( ! response ) {
				// A quiet tick means nobody is typing either; say so, or the
				// conversation view would keep the last "typing" state for ever.
				document.title = baseTitle;
				updateSidebarBadge( 0 );
				if ( state.currentSessionId ) {
					document.dispatchEvent( new CustomEvent( 'woochat:typing', { detail: { isTyping: false } } ) );
				}
				document.dispatchEvent( new CustomEvent( 'woochat:tick', { detail: null } ) );
				return;
			}

			if ( response.unread_total && response.unread_total > 0 ) {
				document.title = '(' + response.unread_total + ') ' + baseTitle;
			} else {
				document.title = baseTitle;
			}

			updateSidebarBadge( response.sidebar_badge );

			if ( response.toasts && response.toasts.length > 0 ) {
				response.toasts.forEach( function( toast ) {
					showToast( toast );
				});
			}

			if ( response.typing_sessions && state.currentSessionId ) {
				var isTyping = response.typing_sessions.indexOf( state.currentSessionId ) !== -1;
				document.dispatchEvent( new CustomEvent( 'woochat:typing', { detail: { isTyping: isTyping } } ) );
			}

			if ( response.updated_sessions ) {
				document.dispatchEvent( new CustomEvent( 'woochat:sessions-updated', { detail: response.updated_sessions } ) );
			}

			if ( response.status_changes && response.status_changes.length ) {
				document.dispatchEvent( new CustomEvent( 'woochat:status-changes', { detail: response.status_changes } ) );
			}

			document.dispatchEvent( new CustomEvent( 'woochat:tick', { detail: response } ) );

			state.unreadTotal = response.unread_total || 0;
		});

		function updateSidebarBadge( count ) {
			var menuLink = document.querySelector( 'a[href*="page=woochat-inbox"]' );
			if ( ! menuLink ) {
				return;
			}

			var existingBadge = menuLink.querySelector( '.woochat-badge' );
			if ( existingBadge ) {
				existingBadge.remove();
			}

			if ( count && count > 0 ) {
				var badge = document.createElement( 'span' );
				badge.className = 'woochat-badge update-plugins count-' + count;
				var badgeCount = document.createElement( 'span' );
				badgeCount.className = 'plugin-count';
				badgeCount.textContent = count;
				badge.appendChild( badgeCount );
				menuLink.appendChild( badge );
			}
		}

		function showToast( toast ) {
			var container = document.getElementById( 'woochat-toast-container' );
			if ( ! container ) {
				container = document.createElement( 'div' );
				container.id = 'woochat-toast-container';
				container.className = 'woochat-toast-container';
				container.setAttribute( 'role', 'region' );
				container.setAttribute( 'aria-live', 'polite' );
				document.body.appendChild( container );
			}

			var name = toast.customer_name || strings.guest || 'Guest';
			var el = document.createElement( 'div' );
			el.className = 'woochat-toast';
			el.setAttribute( 'role', 'status' );

			var customer = document.createElement( 'div' );
			customer.className = 'woochat-toast__customer';
			customer.textContent = name;

			var preview = document.createElement( 'div' );
			preview.className = 'woochat-toast__preview';
			preview.textContent = toast.preview || strings.newMessage || 'New message';

			var view = document.createElement( 'button' );
			view.type = 'button';
			view.className = 'woochat-toast__view';
			view.textContent = strings.view || 'View';
			view.setAttribute( 'aria-label', ( strings.viewWith || 'View conversation with %s' ).replace( '%s', name ) );
			view.addEventListener( 'click', function() {
				window.location.href = 'admin.php?page=woochat-conversations&session=' + encodeURIComponent( toast.session_id );
			});

			el.appendChild( customer );
			el.appendChild( preview );
			el.appendChild( view );
			container.appendChild( el );

			var toastObj = { id: toast.session_id + '-' + Date.now(), el: el, timer: null };
			state.toasts.push( toastObj );

			toastObj.timer = setTimeout( function() {
				dismissToast( toastObj );
			}, 6000 );

			while ( state.toasts.length > 5 ) {
				dismissToast( state.toasts[0] );
			}
		}

		function dismissToast( toastObj ) {
			if ( ! toastObj || ! toastObj.el ) {
				return;
			}
			clearTimeout( toastObj.timer );
			toastObj.el.classList.add( 'woochat-toast--leaving' );
			setTimeout( function() {
				if ( toastObj.el.parentNode ) {
					toastObj.el.parentNode.removeChild( toastObj.el );
				}
			}, 300 );
			var idx = state.toasts.indexOf( toastObj );
			if ( idx !== -1 ) {
				state.toasts.splice( idx, 1 );
			}
		}

		// Escape key dismisses all toasts.
		document.addEventListener( 'keydown', function( e ) {
			if ( e.key === 'Escape' ) {
				while ( state.toasts.length > 0 ) {
					dismissToast( state.toasts[0] );
				}
			}
		});

		window.WoochatHeartbeat = {
			getCurrentSessionId: function() { return state.currentSessionId; },
			setCurrentSessionId: function( id ) { state.currentSessionId = id; },
		};
	});
})();
