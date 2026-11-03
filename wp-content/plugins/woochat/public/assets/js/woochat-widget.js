/**
 * WooCHAT Widget JavaScript
 *
 * Vanilla JS IIFE with named modules:
 * WoochatState, WoochatUI, WoochatAPI, WoochatPolling, WoochatPush, WoochatFiles.
 *
 * Data contract (REST woochat/v1):
 *  GET  sessions                       -> { session?, messages[], history[], unread_count, agent_online, greeting, offline_message }
 *  POST sessions                       -> { session, messages[], created }   (lazy session creation; sets the guest cookie)
 *  GET  sessions/{id}/messages?since=N -> { messages[] asc, session_status, unread_count, last_read_message_id }
 *  POST sessions/{id}/messages         -> { message, session_status, session }
 *  GET  sessions/{id}/status           -> { status, unread_count, agent_is_typing, agent_online, last_read_message_id, rating, can_confirm_close }
 *  POST sessions/{id}/status | read | typing | rating | order-card/{message_id}
 *
 * Public API: window.WooChat = { open, close, toggle, isOpen, getUnreadCount }
 * Events on document: woochat:ready, woochat:open, woochat:close, woochat:unread (detail.count)
 *
 * @package WooCHAT
 */

(function () {
	'use strict';

	if ( typeof woochatData === 'undefined' ) {
		return;
	}

	var D = woochatData;
	var REST_URL = D.restUrl || '';
	var NONCE = D.nonce || '';
	var STRINGS = D.strings || {};
	var POLL_INTERVAL = parseInt( D.pollInterval, 10 ) || 4000;
	var IDLE_POLL_INTERVAL = parseInt( D.idlePollInterval, 10 ) || 20000;
	var INACTIVITY_TIMEOUT = parseInt( D.inactivityTimeout, 10 ) || 600000;
	var REQUEST_TIMEOUT = parseInt( D.requestTimeout, 10 ) || 15000;
	var UPLOAD_MAX_SIZE = parseInt( D.uploadMaxSize, 10 ) || 2097152;
	var ALLOWED_TYPES = D.allowedTypes || [];
	var ALLOWED_EXTENSIONS = D.allowedExtensions || [];
	var AGENT_ONLINE = !! D.agentOnline;
	var PUSH_ENABLED = !! D.pushNotificationsEnabled;
	var CHAT_RATING_ENABLED = !! D.chatRatingEnabled;
	var GUEST_PROMPT_ENABLED = !! D.guestNamePromptEnabled && ! D.isLoggedIn;
	var FILE_UPLOADS_ENABLED = !! D.fileUploadsEnabled;
	var TYPING_ENABLED = !! D.typingEnabled;
	var READ_RECEIPTS_ENABLED = !! D.readReceiptsEnabled;
	var VAPID_PUBLIC_KEY = D.vapidPublicKey || '';
	var PUSH_SW_URL = D.pushSwUrl || '';
	var LOCALE = D.locale || undefined;
	var PAGE_CONTEXT = D.context || null;
	var TITLE = D.title || STRINGS.panelTitle || '';
	var AVATAR_URL = D.avatarUrl || '';

	var SVG_NS = 'http://www.w3.org/2000/svg';

	/**
	 * Central state store with get/set/on/emit.
	 */
	var WoochatState = (function () {
		var state = {
			isOpen: false,
			currentView: 'loading',
			loadError: null,
			session: null,
			messages: [],
			history: [],
			presence: {
				agentOnline: AGENT_ONLINE,
				agentTyping: false,
				lastReadMessageId: 0,
			},
			notifications: {
				unreadCount: 0,
			},
			guest: {
				name: '',
				email: '',
				promptShown: false,
			},
			lastActivity: Date.now(),
		};

		var listeners = {};

		function get( key ) {
			if ( typeof key === 'undefined' ) {
				return state;
			}
			var keys = key.split( '.' );
			var value = state;
			for ( var i = 0; i < keys.length; i++ ) {
				if ( ! value || typeof value !== 'object' || ! ( keys[ i ] in value ) ) {
					return undefined;
				}
				value = value[ keys[ i ] ];
			}
			return value;
		}

		function set( key, value ) {
			var keys = key.split( '.' );
			var target = state;
			for ( var i = 0; i < keys.length - 1; i++ ) {
				if ( ! target[ keys[ i ] ] || typeof target[ keys[ i ] ] !== 'object' ) {
					target[ keys[ i ] ] = {};
				}
				target = target[ keys[ i ] ];
			}
			var oldValue = target[ keys[ keys.length - 1 ] ];
			target[ keys[ keys.length - 1 ] ] = value;
			emit( 'change:' + key, value, oldValue );
		}

		function on( event, callback ) {
			if ( ! listeners[ event ] ) {
				listeners[ event ] = [];
			}
			listeners[ event ].push( callback );
		}

		function emit( event ) {
			if ( ! listeners[ event ] ) {
				return;
			}
			var args = Array.prototype.slice.call( arguments, 1 );
			for ( var i = 0; i < listeners[ event ].length; i++ ) {
				try {
					listeners[ event ][ i ].apply( null, args );
				} catch ( e ) {
					// eslint-disable-next-line no-console
					console.error( 'WooCHAT state listener error:', e );
				}
			}
		}

		return { get: get, set: set, on: on, emit: emit };
	})();

	function touch() {
		WoochatState.set( 'lastActivity', Date.now() );
		if ( typeof WoochatPolling !== 'undefined' && WoochatPolling ) {
			WoochatPolling.ensure();
		}
	}

	function svg( viewBox, paths, size ) {
		var el = document.createElementNS( SVG_NS, 'svg' );
		el.setAttribute( 'viewBox', viewBox || '0 0 24 24' );
		el.setAttribute( 'fill', 'none' );
		el.setAttribute( 'stroke', 'currentColor' );
		el.setAttribute( 'stroke-width', '1.75' );
		el.setAttribute( 'stroke-linecap', 'round' );
		el.setAttribute( 'stroke-linejoin', 'round' );
		el.setAttribute( 'width', String( size || 24 ) );
		el.setAttribute( 'height', String( size || 24 ) );
		el.setAttribute( 'aria-hidden', 'true' );
		el.setAttribute( 'focusable', 'false' );
		paths.forEach( function ( d ) {
			var p = document.createElementNS( SVG_NS, 'path' );
			p.setAttribute( 'd', d );
			el.appendChild( p );
		} );
		return el;
	}

	var ICONS = {
		chat: [ 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z' ],
		close: [ 'M18 6 6 18', 'm6 6 12 12' ],
		send: [ 'm22 2-7 20-4-9-9-4Z', 'M22 2 11 13' ],
		clip: [ 'm21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48' ],
		file: [ 'M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z', 'M14 2v4a2 2 0 0 0 2 2h4' ],
		thumbUp: [ 'M7 10v12', 'M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z' ],
		thumbDown: [ 'M17 14V2', 'M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z' ],
		check: [ 'M20 6 9 17l-5-5' ],
		package: [ 'm7.5 4.27 9 5.15', 'M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z', 'm3.3 7 8.7 5 8.7-5', 'M12 22V12' ],
		headset: [ 'M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H3z', 'M21 11h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3z', 'M3 11a9 9 0 0 1 18 0' ],
		arrowDown: [ 'M12 5v14', 'm19 12-7 7-7-7' ],
		plus: [ 'M5 12h14', 'M12 5v14' ],
	};

	/**
	 * UI rendering and DOM manipulation.
	 */
	var WoochatUI = (function () {
		var root = null;
		var widget = null;
		var bubble = null;
		var panel = null;
		var header = null;
		var body = null;
		var footer = null;
		var views = {};
		var lastFocused = null;

		function init() {
			root = document.getElementById( 'woochat-widget-root' );
			if ( ! root ) {
				return false;
			}
			renderWidget();
			attachEvents();
			updateBubbleState();
			return true;
		}

		function renderWidget() {
			widget = document.createElement( 'div' );
			widget.className = 'woochat-widget';

			bubble = document.createElement( 'button' );
			bubble.className = 'woochat-widget__bubble';
			bubble.type = 'button';
			bubble.setAttribute( 'aria-label', STRINGS.openChat || '' );
			bubble.setAttribute( 'aria-expanded', 'false' );
			bubble.setAttribute( 'aria-haspopup', 'dialog' );
			bubble.setAttribute( 'data-woochat-toggle', '' );

			var chatIcon = svg( null, ICONS.chat, 26 );
			chatIcon.classList.add( 'woochat-widget__bubble-icon', 'woochat-widget__bubble-icon--chat' );
			var closeIcon = svg( null, ICONS.close, 26 );
			closeIcon.classList.add( 'woochat-widget__bubble-icon', 'woochat-widget__bubble-icon--close' );

			var badge = document.createElement( 'span' );
			badge.className = 'woochat-widget__bubble-badge';
			badge.setAttribute( 'aria-hidden', 'true' );

			bubble.appendChild( chatIcon );
			bubble.appendChild( closeIcon );
			bubble.appendChild( badge );

			panel = document.createElement( 'div' );
			panel.className = 'woochat-widget__panel';
			panel.setAttribute( 'role', 'dialog' );
			panel.setAttribute( 'aria-modal', 'false' );
			panel.setAttribute( 'aria-label', TITLE );
			panel.setAttribute( 'aria-hidden', 'true' );
			panel.id = 'woochat-widget-panel';
			bubble.setAttribute( 'aria-controls', panel.id );

			header = renderHeader();
			body = renderBody();
			footer = renderFooter();

			panel.appendChild( header );
			panel.appendChild( body );
			panel.appendChild( footer );

			widget.appendChild( bubble );
			widget.appendChild( panel );
			root.appendChild( widget );
		}

		function renderHeader() {
			var el = document.createElement( 'div' );
			el.className = 'woochat-widget__header';

			var avatar = document.createElement( 'span' );
			avatar.className = 'woochat-widget__avatar';
			avatar.setAttribute( 'aria-hidden', 'true' );
			if ( AVATAR_URL ) {
				var img = document.createElement( 'img' );
				img.src = AVATAR_URL;
				img.alt = '';
				img.width = 40;
				img.height = 40;
				avatar.appendChild( img );
			} else {
				avatar.appendChild( svg( null, ICONS.headset, 22 ) );
			}

			var info = document.createElement( 'div' );
			info.className = 'woochat-widget__header-info';

			var title = document.createElement( 'span' );
			title.className = 'woochat-widget__title';
			title.textContent = TITLE;

			var status = document.createElement( 'span' );
			status.className = 'woochat-widget__header-status';
			status.setAttribute( 'aria-live', 'polite' );
			var dot = document.createElement( 'span' );
			dot.className = 'woochat-widget__header-status-dot';
			var statusText = document.createElement( 'span' );
			statusText.className = 'woochat-widget__header-status-text';
			status.appendChild( dot );
			status.appendChild( statusText );

			var chatStatus = document.createElement( 'span' );
			chatStatus.className = 'woochat-widget__header-chat-status';

			info.appendChild( title );
			info.appendChild( status );
			info.appendChild( chatStatus );

			var closeBtn = document.createElement( 'button' );
			closeBtn.className = 'woochat-widget__header-close';
			closeBtn.type = 'button';
			closeBtn.setAttribute( 'aria-label', STRINGS.closeChat || '' );
			closeBtn.appendChild( svg( null, ICONS.close, 20 ) );

			el.appendChild( avatar );
			el.appendChild( info );
			el.appendChild( closeBtn );
			return el;
		}

		function renderBody() {
			var el = document.createElement( 'div' );
			el.className = 'woochat-widget__body';

			var loadingView = document.createElement( 'div' );
			loadingView.className = 'woochat-widget__view woochat-widget__view--loading';
			var spinner = document.createElement( 'div' );
			spinner.className = 'woochat-widget__spinner';
			spinner.setAttribute( 'role', 'status' );
			spinner.setAttribute( 'aria-label', STRINGS.sending || '' );
			loadingView.appendChild( spinner );
			views.loading = loadingView;

			var chatView = document.createElement( 'div' );
			chatView.className = 'woochat-widget__view woochat-widget__view--chat';
			var greeting = document.createElement( 'p' );
			greeting.className = 'woochat-widget__greeting';
			chatView.appendChild( greeting );
			var messages = document.createElement( 'div' );
			messages.className = 'woochat-widget__messages';
			messages.setAttribute( 'role', 'log' );
			messages.setAttribute( 'aria-live', 'polite' );
			messages.setAttribute( 'aria-relevant', 'additions' );
			messages.setAttribute( 'aria-label', STRINGS.chatMessages || '' );
			messages.setAttribute( 'tabindex', '0' );
			chatView.appendChild( messages );
			var typing = document.createElement( 'div' );
			typing.className = 'woochat-widget__typing';
			typing.setAttribute( 'role', 'status' );
			typing.setAttribute( 'aria-live', 'polite' );
			var typingText = document.createElement( 'span' );
			typingText.textContent = STRINGS.supportIsTyping || '';
			var dots = document.createElement( 'span' );
			dots.className = 'woochat-widget__typing-dots';
			dots.setAttribute( 'aria-hidden', 'true' );
			for ( var i = 0; i < 3; i++ ) {
				var d = document.createElement( 'span' );
				d.className = 'woochat-widget__typing-dot';
				dots.appendChild( d );
			}
			typing.appendChild( dots );
			typing.appendChild( typingText );
			chatView.appendChild( typing );
			var newBtn = document.createElement( 'button' );
			newBtn.type = 'button';
			newBtn.className = 'woochat-widget__new-messages';
			newBtn.hidden = true;
			newBtn.appendChild( svg( null, ICONS.arrowDown, 16 ) );
			newBtn.appendChild( document.createTextNode( STRINGS.newMessages || '' ) );
			newBtn.addEventListener( 'click', function () {
				scrollToBottom();
				newBtn.hidden = true;
			} );
			chatView.appendChild( newBtn );
			views.active_chat = chatView;

			var historyView = document.createElement( 'div' );
			historyView.className = 'woochat-widget__view woochat-widget__view--history';
			var historyTitle = document.createElement( 'h3' );
			historyTitle.className = 'woochat-widget__history-title';
			historyTitle.textContent = STRINGS.historyTitle || '';
			var historyList = document.createElement( 'div' );
			historyList.className = 'woochat-widget__history-list';
			historyList.setAttribute( 'role', 'list' );
			var newConv = document.createElement( 'button' );
			newConv.type = 'button';
			newConv.className = 'woochat-widget__button woochat-widget__button--primary woochat-widget__history-new';
			newConv.appendChild( svg( null, ICONS.plus, 18 ) );
			newConv.appendChild( document.createTextNode( STRINGS.startNew || '' ) );
			newConv.addEventListener( 'click', function () {
				WoochatState.emit( 'start-new' );
			} );
			historyView.appendChild( historyTitle );
			historyView.appendChild( historyList );
			historyView.appendChild( newConv );
			views.history_list = historyView;

			var emptyView = document.createElement( 'div' );
			emptyView.className = 'woochat-widget__view woochat-widget__view--empty';
			var emptyState = document.createElement( 'div' );
			emptyState.className = 'woochat-widget__empty-state';
			var emptyIcon = document.createElement( 'span' );
			emptyIcon.className = 'woochat-widget__empty-icon';
			emptyIcon.appendChild( svg( null, ICONS.chat, 28 ) );
			var emptyTitle = document.createElement( 'p' );
			emptyTitle.className = 'woochat-widget__empty-title';
			emptyTitle.textContent = STRINGS.emptyTitle || '';
			var emptyText = document.createElement( 'p' );
			emptyText.className = 'woochat-widget__empty-text';
			emptyText.textContent = STRINGS.emptyText || '';
			emptyState.appendChild( emptyIcon );
			emptyState.appendChild( emptyTitle );
			emptyState.appendChild( emptyText );
			emptyView.appendChild( emptyState );
			views.empty_input = emptyView;

			var errorView = document.createElement( 'div' );
			errorView.className = 'woochat-widget__view woochat-widget__view--error';
			var errorState = document.createElement( 'div' );
			errorState.className = 'woochat-widget__error-state';
			errorState.setAttribute( 'role', 'alert' );
			var errorText = document.createElement( 'p' );
			errorText.className = 'woochat-widget__error-text';
			errorText.textContent = STRINGS.loadError || '';
			var errorRetry = document.createElement( 'button' );
			errorRetry.className = 'woochat-widget__button woochat-widget__button--primary woochat-widget__error-retry';
			errorRetry.textContent = STRINGS.retry || '';
			errorRetry.type = 'button';
			errorState.appendChild( errorText );
			errorState.appendChild( errorRetry );
			errorView.appendChild( errorState );
			views.error = errorView;

			el.appendChild( loadingView );
			el.appendChild( chatView );
			el.appendChild( historyView );
			el.appendChild( emptyView );
			el.appendChild( errorView );
			return el;
		}

		function renderFooter() {
			var el = document.createElement( 'div' );
			el.className = 'woochat-widget__footer';

			var statusBar = document.createElement( 'div' );
			statusBar.className = 'woochat-widget__status-bar';
			statusBar.hidden = true;
			el.appendChild( statusBar );

			var rating = document.createElement( 'div' );
			rating.className = 'woochat-widget__rating';
			rating.hidden = true;
			el.appendChild( rating );

			var error = document.createElement( 'div' );
			error.className = 'woochat-widget__upload-error';
			error.setAttribute( 'role', 'alert' );
			error.hidden = true;
			el.appendChild( error );

			var inputArea = document.createElement( 'div' );
			inputArea.className = 'woochat-widget__input-area';

			var textarea = document.createElement( 'textarea' );
			textarea.className = 'woochat-widget__input';
			textarea.setAttribute( 'placeholder', STRINGS.typeMessage || '' );
			textarea.setAttribute( 'aria-label', STRINGS.typeYourMessage || '' );
			textarea.setAttribute( 'rows', '1' );
			textarea.setAttribute( 'maxlength', '4000' );
			textarea.setAttribute( 'enterkeyhint', 'send' );

			var uploadBtn = document.createElement( 'button' );
			uploadBtn.className = 'woochat-widget__upload-btn';
			uploadBtn.type = 'button';
			uploadBtn.setAttribute( 'aria-label', STRINGS.uploadFile || '' );
			uploadBtn.appendChild( svg( null, ICONS.clip, 20 ) );
			if ( ! FILE_UPLOADS_ENABLED ) {
				uploadBtn.hidden = true;
			}

			var sendBtn = document.createElement( 'button' );
			sendBtn.className = 'woochat-widget__send-btn';
			sendBtn.type = 'button';
			sendBtn.setAttribute( 'aria-label', STRINGS.send || '' );
			sendBtn.appendChild( svg( null, ICONS.send, 20 ) );

			inputArea.appendChild( textarea );
			inputArea.appendChild( uploadBtn );
			inputArea.appendChild( sendBtn );
			el.appendChild( inputArea );
			return el;
		}

		function getFocusable() {
			return Array.prototype.filter.call(
				panel.querySelectorAll( 'button, [href], input, textarea, select, [tabindex]:not([tabindex="-1"])' ),
				function ( el ) {
					return ! el.disabled && ! el.hidden && el.offsetParent !== null;
				}
			);
		}

		function attachEvents() {
			bubble.addEventListener( 'click', function () {
				touch();
				if ( WoochatState.get( 'isOpen' ) ) {
					closePanel();
				} else {
					openPanel();
				}
			} );

			header.querySelector( '.woochat-widget__header-close' ).addEventListener( 'click', closePanel );

			views.error.querySelector( '.woochat-widget__error-retry' ).addEventListener( 'click', function () {
				WoochatState.emit( 'retry-load' );
			} );

			panel.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Escape' ) {
					e.preventDefault();
					closePanel();
					return;
				}
				if ( e.key === 'Tab' ) {
					var items = getFocusable();
					if ( ! items.length ) {
						return;
					}
					var first = items[ 0 ];
					var last = items[ items.length - 1 ];
					if ( e.shiftKey && document.activeElement === first ) {
						e.preventDefault();
						last.focus();
					} else if ( ! e.shiftKey && document.activeElement === last ) {
						e.preventDefault();
						first.focus();
					}
				}
			} );

			panel.addEventListener( 'pointerdown', touch );

			var textarea = footer.querySelector( '.woochat-widget__input' );
			textarea.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' && ! e.shiftKey ) {
					e.preventDefault();
					handleSend();
				}
			} );
			textarea.addEventListener( 'input', function () {
				touch();
				autoResizeTextarea( textarea );
				WoochatState.emit( 'typing' );
			} );

			footer.querySelector( '.woochat-widget__send-btn' ).addEventListener( 'click', handleSend );

			var uploadBtn = footer.querySelector( '.woochat-widget__upload-btn' );
			uploadBtn.addEventListener( 'click', function () {
				var fileInput = document.getElementById( 'woochat-file-input' );
				if ( ! fileInput ) {
					fileInput = document.createElement( 'input' );
					fileInput.type = 'file';
					fileInput.id = 'woochat-file-input';
					fileInput.hidden = true;
					if ( ALLOWED_EXTENSIONS.length ) {
						fileInput.setAttribute( 'accept', ALLOWED_EXTENSIONS.map( function ( ext ) { return '.' + ext; } ).join( ',' ) );
					}
					fileInput.addEventListener( 'change', onFileSelect );
					document.body.appendChild( fileInput );
				}
				fileInput.click();
			} );
		}

		function handleSend() {
			var textarea = footer.querySelector( '.woochat-widget__input' );
			var content = textarea.value.trim();
			if ( ! content || textarea.disabled ) {
				return;
			}
			var session = WoochatState.get( 'session' );
			if ( session && session.status === 'closed' ) {
				return;
			}
			touch();
			textarea.value = '';
			autoResizeTextarea( textarea );
			WoochatState.emit( 'send-message', { content: content, type: 'text' } );
		}

		function autoResizeTextarea( textarea ) {
			textarea.style.height = 'auto';
			textarea.style.height = Math.min( textarea.scrollHeight, 120 ) + 'px';
		}

		function onFileSelect( e ) {
			var file = e.target.files[ 0 ];
			e.target.value = '';
			if ( ! file ) {
				return;
			}
			var validation = WoochatFiles.validate( file );
			if ( ! validation.valid ) {
				showInlineError( validation.error );
				return;
			}
			touch();
			WoochatState.emit( 'send-file', { file: file } );
		}

		function showInlineError( message ) {
			var el = footer.querySelector( '.woochat-widget__upload-error' );
			el.textContent = message || '';
			el.hidden = ! message;
			clearTimeout( el._timer );
			if ( message ) {
				el._timer = setTimeout( function () {
					el.hidden = true;
				}, 5000 );
			}
		}

		function openPanel() {
			if ( WoochatState.get( 'isOpen' ) ) {
				return;
			}
			lastFocused = document.activeElement;
			WoochatState.set( 'isOpen', true );
			updatePanelVisibility();
			touch();
			WoochatState.emit( 'panel-open' );
			document.dispatchEvent( new CustomEvent( 'woochat:open' ) );
		}

		function closePanel() {
			if ( ! WoochatState.get( 'isOpen' ) ) {
				return;
			}
			WoochatState.set( 'isOpen', false );
			updatePanelVisibility();
			WoochatState.emit( 'panel-close' );
			document.dispatchEvent( new CustomEvent( 'woochat:close' ) );
			var target = lastFocused && typeof lastFocused.focus === 'function' && document.contains( lastFocused ) ? lastFocused : bubble;
			target.focus( { preventScroll: true } );
		}

		function focusPanel() {
			var textarea = footer.querySelector( '.woochat-widget__input' );
			var target = textarea && ! textarea.disabled ? textarea : header.querySelector( '.woochat-widget__header-close' );
			setTimeout( function () {
				if ( WoochatState.get( 'isOpen' ) && target ) {
					target.focus( { preventScroll: true } );
				}
			}, 50 );
		}

		function updatePanelVisibility() {
			var isOpen = WoochatState.get( 'isOpen' );
			panel.classList.toggle( 'woochat-widget__panel--open', isOpen );
			panel.setAttribute( 'aria-hidden', isOpen ? 'false' : 'true' );
			bubble.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			bubble.setAttribute( 'aria-label', isOpen ? ( STRINGS.closeChat || '' ) : ( STRINGS.openChat || '' ) );
			bubble.classList.toggle( 'woochat-widget__bubble--open', isOpen );
			root.classList.toggle( 'woochat-widget-root--open', isOpen );
			document.documentElement.classList.toggle( 'woochat-open', isOpen );
		}

		function updateBubbleState() {
			var agentOnline = WoochatState.get( 'presence.agentOnline' );
			bubble.classList.toggle( 'woochat-widget__bubble--online', !! agentOnline );
			bubble.classList.toggle( 'woochat-widget__bubble--offline', ! agentOnline );
		}

		function switchView( viewName ) {
			Object.keys( views ).forEach( function ( key ) {
				views[ key ].classList.toggle( 'woochat-widget__view--active', key === viewName );
			} );
			var showInput = viewName === 'active_chat' || viewName === 'empty_input';
			footer.querySelector( '.woochat-widget__input-area' ).hidden = ! showInput;
			panel.setAttribute( 'data-view', viewName );
		}

		/**
		 * "%d unread messages" in the right plural form. PHP evaluates _n() for
		 * one representative count per CLDR category (zero/one/two/few/many/other,
		 * see woochatData.strings.unreadCount); Intl.PluralRules picks the
		 * category for the live count, so Arabic gets all six forms and English
		 * its two. Digits stay Western because the count is inserted as given.
		 */
		function unreadLabel( count ) {
			var forms = STRINGS.unreadCount;
			if ( ! forms || typeof forms !== 'object' ) {
				return count + ' ' + ( STRINGS.unreadMessages || '' );
			}
			var category = count === 1 ? 'one' : 'other';
			if ( typeof Intl !== 'undefined' && typeof Intl.PluralRules === 'function' ) {
				try {
					category = new Intl.PluralRules( LOCALE ).select( count );
				} catch ( e ) {
					category = count === 1 ? 'one' : 'other';
				}
			}
			var template = forms[ category ] || forms.other || '';
			return template.replace( '%d', String( count ) );
		}

		function setDotBadge( count ) {
			var badge = bubble.querySelector( '.woochat-widget__bubble-badge' );
			var visible = count > 0;
			badge.classList.toggle( 'woochat-widget__bubble-badge--visible', visible );
			badge.textContent = visible && count < 100 ? String( count ) : '';
			if ( visible ) {
				bubble.setAttribute( 'aria-label', ( STRINGS.openChat || '' ) + ' (' + unreadLabel( count ) + ')' );
			} else if ( ! WoochatState.get( 'isOpen' ) ) {
				bubble.setAttribute( 'aria-label', STRINGS.openChat || '' );
			}
		}

		function getMessagesContainer() {
			return views.active_chat.querySelector( '.woochat-widget__messages' );
		}

		function updateHeaderState( agentOnline ) {
			var status = header.querySelector( '.woochat-widget__header-status' );
			status.classList.toggle( 'woochat-widget__header-status--offline', ! agentOnline );
			status.querySelector( '.woochat-widget__header-status-text' ).textContent = agentOnline ? ( STRINGS.weAreOnline || '' ) : ( STRINGS.weAreOffline || '' );
			var greeting = views.active_chat.querySelector( '.woochat-widget__greeting' );
			greeting.textContent = agentOnline ? ( STRINGS.onlineGreeting || '' ) : ( STRINGS.offlineMessage || '' );
			greeting.classList.toggle( 'woochat-widget__greeting--offline', ! agentOnline );
			var emptyText = views.empty_input.querySelector( '.woochat-widget__empty-text' );
			emptyText.textContent = agentOnline ? ( STRINGS.emptyText || '' ) : ( STRINGS.offlineMessage || '' );
		}

		function statusLabel( status ) {
			switch ( status ) {
				case 'pending_close':
					return STRINGS.pendingClose || '';
				case 'waiting_for_customer':
					return STRINGS.waitingForCustomer || '';
				case 'closed':
					return STRINGS.closed || '';
				default:
					return STRINGS.open || '';
			}
		}

		function updateHeaderChatStatus( status ) {
			var el = header.querySelector( '.woochat-widget__header-chat-status' );
			el.textContent = status ? statusLabel( status ) : '';
			el.className = 'woochat-widget__header-chat-status' + ( status ? ' woochat-widget__header-chat-status--' + status : '' );
		}

		function formatDate( iso ) {
			var d = new Date( iso );
			if ( isNaN( d.getTime() ) ) {
				return '';
			}
			try {
				return d.toLocaleDateString( LOCALE, { year: 'numeric', month: 'short', day: 'numeric' } );
			} catch ( e ) {
				return d.toLocaleDateString();
			}
		}

		function formatTime( iso ) {
			var d = new Date( iso );
			if ( isNaN( d.getTime() ) ) {
				return '';
			}
			try {
				return d.toLocaleTimeString( LOCALE, { hour: '2-digit', minute: '2-digit' } );
			} catch ( e ) {
				return d.toLocaleTimeString( [], { hour: '2-digit', minute: '2-digit' } );
			}
		}

		function renderHistoryList( sessions ) {
			var container = views.history_list.querySelector( '.woochat-widget__history-list' );
			container.innerHTML = '';

			sessions.forEach( function ( session ) {
				var item = document.createElement( 'button' );
				item.type = 'button';
				item.className = 'woochat-widget__history-item';
				item.setAttribute( 'role', 'listitem' );

				var preview = document.createElement( 'span' );
				preview.className = 'woochat-widget__history-preview';
				var title = document.createElement( 'span' );
				title.className = 'woochat-widget__history-name';
				title.textContent = STRINGS.conversation || '';
				var snippet = document.createElement( 'span' );
				snippet.className = 'woochat-widget__history-snippet';
				snippet.textContent = session.last_message_preview || '';
				preview.appendChild( title );
				preview.appendChild( snippet );

				var meta = document.createElement( 'span' );
				meta.className = 'woochat-widget__history-meta';
				var date = document.createElement( 'span' );
				date.className = 'woochat-widget__history-date';
				date.textContent = session.last_message_at ? formatDate( session.last_message_at ) : '';
				var statusBadge = document.createElement( 'span' );
				statusBadge.className = 'woochat-widget__history-status woochat-widget__history-status--' + ( session.status || 'open' );
				statusBadge.textContent = statusLabel( session.status );
				meta.appendChild( date );
				meta.appendChild( statusBadge );

				item.appendChild( preview );
				item.appendChild( meta );
				item.addEventListener( 'click', function () {
					WoochatState.emit( 'open-history', session );
				} );
				container.appendChild( item );
			} );
		}

		function renderOrderCard( msg ) {
			var meta = msg.metadata || {};
			var card = document.createElement( 'div' );
			card.className = 'woochat-widget__order-card';

			var head = document.createElement( 'div' );
			head.className = 'woochat-widget__order-card-head';
			head.appendChild( svg( null, ICONS.package, 18 ) );
			var headText = document.createElement( 'strong' );
			headText.textContent = STRINGS.orderCardTitle || '';
			head.appendChild( headText );
			card.appendChild( head );

			var rows = [
				[ STRINGS.orderNumber, meta.order_number ],
				[ STRINGS.orderDate, meta.order_date ],
				[ STRINGS.orderItems, meta.product_summary ],
				[ STRINGS.orderTotal, meta.total ],
				[ STRINGS.orderStatus, meta.status_label || meta.status ],
			];
			var dl = document.createElement( 'dl' );
			dl.className = 'woochat-widget__order-card-rows';
			rows.forEach( function ( row ) {
				if ( ! row[ 1 ] ) {
					return;
				}
				var dt = document.createElement( 'dt' );
				dt.textContent = row[ 0 ] || '';
				var dd = document.createElement( 'dd' );
				dd.textContent = String( row[ 1 ] );
				dl.appendChild( dt );
				dl.appendChild( dd );
			} );
			card.appendChild( dl );

			var session = WoochatState.get( 'session' );
			var response = meta.response || null;
			if ( response ) {
				var done = document.createElement( 'p' );
				done.className = 'woochat-widget__order-card-response';
				done.textContent = response === 'confirmed' ? ( STRINGS.orderConfirmed || '' ) : ( STRINGS.orderRejected || '' );
				card.appendChild( done );
			} else if ( session && session.status !== 'closed' ) {
				var actions = document.createElement( 'div' );
				actions.className = 'woochat-widget__order-card-actions';
				var yes = document.createElement( 'button' );
				yes.type = 'button';
				yes.className = 'woochat-widget__button woochat-widget__button--primary';
				yes.appendChild( svg( null, ICONS.check, 16 ) );
				yes.appendChild( document.createTextNode( STRINGS.orderYes || '' ) );
				var no = document.createElement( 'button' );
				no.type = 'button';
				no.className = 'woochat-widget__button';
				no.textContent = STRINGS.orderNo || '';
				var respond = function ( confirmed ) {
					yes.disabled = true;
					no.disabled = true;
					WoochatState.emit( 'order-card-respond', { messageId: msg.id, confirmed: confirmed } );
				};
				yes.addEventListener( 'click', function () { respond( true ); } );
				no.addEventListener( 'click', function () { respond( false ); } );
				actions.appendChild( yes );
				actions.appendChild( no );
				card.appendChild( actions );
			}
			return card;
		}

		function renderMessage( msg ) {
			var el = document.createElement( 'div' );
			el.className = 'woochat-widget__message';
			el.setAttribute( 'data-message-id', String( msg.id || msg.tempId || '' ) );

			var senderType = msg.sender_type || 'customer';
			if ( senderType === 'customer' ) {
				el.classList.add( 'woochat-widget__message--customer' );
			} else if ( senderType === 'agent' || senderType === 'ai' ) {
				el.classList.add( 'woochat-widget__message--agent' );
			} else {
				el.classList.add( 'woochat-widget__message--system' );
			}
			if ( msg.type ) {
				el.classList.add( 'woochat-widget__message--' + String( msg.type ).replace( /_/g, '-' ) );
			}

			var bubbleEl = document.createElement( 'div' );
			bubbleEl.className = 'woochat-widget__message-bubble';
			bubbleEl.setAttribute( 'dir', 'auto' );

			if ( msg.type === 'order_card' ) {
				bubbleEl.appendChild( renderOrderCard( msg ) );
			} else if ( msg.type === 'image' && msg.file_path ) {
				var link = document.createElement( 'a' );
				link.href = msg.file_path;
				link.target = '_blank';
				link.rel = 'noopener';
				var img = document.createElement( 'img' );
				img.src = msg.file_path;
				img.alt = msg.file_name || STRINGS.attachment || '';
				img.className = 'woochat-widget__file-image';
				img.loading = 'lazy';
				link.appendChild( img );
				bubbleEl.appendChild( link );
			} else if ( msg.type === 'file' && msg.file_path ) {
				var fileLink = document.createElement( 'a' );
				fileLink.className = 'woochat-widget__file-attachment';
				fileLink.href = msg.file_path;
				fileLink.target = '_blank';
				fileLink.rel = 'noopener';
				fileLink.appendChild( svg( null, ICONS.file, 22 ) );
				var fileInfo = document.createElement( 'span' );
				fileInfo.className = 'woochat-widget__file-info';
				var fileName = document.createElement( 'span' );
				fileName.className = 'woochat-widget__file-name';
				fileName.textContent = msg.file_name || STRINGS.attachment || '';
				var fileSize = document.createElement( 'span' );
				fileSize.className = 'woochat-widget__file-size';
				fileSize.textContent = formatFileSize( msg.file_size || 0 );
				fileInfo.appendChild( fileName );
				fileInfo.appendChild( fileSize );
				fileLink.appendChild( fileInfo );
				bubbleEl.appendChild( fileLink );
			} else {
				bubbleEl.textContent = msg.content || '';
			}

			el.appendChild( bubbleEl );

			if ( senderType !== 'system' ) {
				var meta = document.createElement( 'div' );
				meta.className = 'woochat-widget__message-meta';

				if ( msg.created_at ) {
					var time = document.createElement( 'time' );
					time.setAttribute( 'datetime', msg.created_at );
					time.textContent = formatTime( msg.created_at );
					meta.appendChild( time );
				}

				if ( msg._state === 'sending' ) {
					var status = document.createElement( 'span' );
					status.className = 'woochat-widget__message-status';
					status.textContent = STRINGS.sending || '';
					meta.appendChild( status );
				} else if ( msg._state === 'failed' ) {
					var retryBtn = document.createElement( 'button' );
					retryBtn.className = 'woochat-widget__message-status woochat-widget__message-status--failed';
					retryBtn.type = 'button';
					retryBtn.textContent = STRINGS.retry || '';
					retryBtn.addEventListener( 'click', function () {
						WoochatState.emit( 'retry-message', msg.tempId );
					} );
					meta.appendChild( retryBtn );
				} else if ( senderType === 'customer' && READ_RECEIPTS_ENABLED ) {
					var readStatus = document.createElement( 'span' );
					readStatus.className = 'woochat-widget__message-status';
					readStatus.setAttribute( 'data-read-status', 'true' );
					meta.appendChild( readStatus );
				}

				el.appendChild( meta );
			}
			return el;
		}

		function appendMessages( messages ) {
			var container = getMessagesContainer();
			var wasNearBottom = isNearBottom( container );
			var fragment = document.createDocumentFragment();
			var newCount = 0;
			var fromAgent = false;
			messages.forEach( function ( msg ) {
				var key = String( msg.id || msg.tempId );
				var existing = container.querySelector( '[data-message-id="' + key + '"]' );
				if ( ! existing && msg.tempId && msg.id && msg.id !== msg.tempId ) {
					existing = container.querySelector( '[data-message-id="' + String( msg.tempId ) + '"]' );
				}
				if ( existing ) {
					existing.replaceWith( renderMessage( msg ) );
					return;
				}
				fragment.appendChild( renderMessage( msg ) );
				newCount++;
				if ( msg.sender_type === 'agent' ) {
					fromAgent = true;
				}
			} );
			if ( newCount ) {
				container.appendChild( fragment );
				if ( wasNearBottom || ! fromAgent ) {
					scrollToBottom();
				} else {
					views.active_chat.querySelector( '.woochat-widget__new-messages' ).hidden = false;
				}
			}
		}

		function rerenderMessage( msg ) {
			var container = getMessagesContainer();
			var existing = container.querySelector( '[data-message-id="' + String( msg.id ) + '"]' );
			if ( existing ) {
				existing.replaceWith( renderMessage( msg ) );
			}
		}

		function clearMessages() {
			getMessagesContainer().innerHTML = '';
		}

		function scrollToBottom() {
			var container = getMessagesContainer();
			container.scrollTop = container.scrollHeight;
			views.active_chat.querySelector( '.woochat-widget__new-messages' ).hidden = true;
		}

		function isNearBottom( container ) {
			container = container || getMessagesContainer();
			return container.scrollHeight - container.scrollTop - container.clientHeight <= 80;
		}

		function showTypingIndicator( visible ) {
			var typingEl = views.active_chat.querySelector( '.woochat-widget__typing' );
			typingEl.classList.toggle( 'woochat-widget__typing--visible', !! visible );
			if ( visible && isNearBottom() ) {
				scrollToBottom();
			}
		}

		function updateReadReceipts( lastReadMessageId ) {
			var container = getMessagesContainer();
			var customerMessages = container.querySelectorAll( '.woochat-widget__message--customer' );
			var lastReadEl = null;
			Array.prototype.forEach.call( customerMessages, function ( el ) {
				var id = parseInt( el.getAttribute( 'data-message-id' ), 10 );
				var statusEl = el.querySelector( '[data-read-status]' );
				if ( statusEl ) {
					statusEl.textContent = '';
					statusEl.className = 'woochat-widget__message-status';
					statusEl.removeAttribute( 'aria-label' );
				}
				if ( id > 0 && lastReadMessageId && id <= lastReadMessageId ) {
					lastReadEl = el;
				}
			} );
			if ( lastReadEl ) {
				var statusEl = lastReadEl.querySelector( '[data-read-status]' );
				if ( statusEl ) {
					statusEl.textContent = '';
					statusEl.appendChild( svg( null, ICONS.check, 14 ) );
					statusEl.appendChild( document.createTextNode( STRINGS.read || '' ) );
					statusEl.classList.add( 'woochat-widget__message-status--read' );
				}
			}
		}

		function bindGuestPrompt() {
			var promptEl = document.getElementById( 'woochat-guest-prompt' );
			if ( ! promptEl ) {
				return null;
			}
			if ( promptEl.parentNode !== views.empty_input ) {
				views.empty_input.appendChild( promptEl );
			}
			if ( promptEl._bound ) {
				return promptEl;
			}
			promptEl._bound = true;

			promptEl.querySelector( '.woochat-widget__guest-prompt-heading' ).textContent = STRINGS.guestPromptHeading || '';
			promptEl.querySelector( '.woochat-widget__guest-prompt-intro' ).textContent = STRINGS.guestPromptIntro || '';
			var labels = promptEl.querySelectorAll( '.woochat-widget__guest-prompt-label' );
			if ( labels[ 0 ] ) {
				labels[ 0 ].textContent = STRINGS.guestNameLabel || '';
			}
			if ( labels[ 1 ] ) {
				labels[ 1 ].textContent = STRINGS.guestEmailLabel || '';
			}
			var skipBtn = document.getElementById( 'woochat-guest-prompt-skip' );
			var continueBtn = document.getElementById( 'woochat-guest-prompt-continue' );
			skipBtn.textContent = STRINGS.skip || '';
			continueBtn.textContent = STRINGS.continue || '';

			var finish = function () {
				WoochatState.set( 'guest.promptShown', true );
				try {
					sessionStorage.setItem( 'woochat_guest', JSON.stringify( WoochatState.get( 'guest' ) ) );
				} catch ( e ) {
					// Storage may be unavailable.
				}
				promptEl.hidden = true;
				views.empty_input.querySelector( '.woochat-widget__empty-state' ).hidden = false;
				focusPanel();
			};
			skipBtn.addEventListener( 'click', finish );
			continueBtn.addEventListener( 'click', function () {
				var nameInput = document.getElementById( 'woochat-guest-name' );
				var emailInput = document.getElementById( 'woochat-guest-email' );
				WoochatState.set( 'guest.name', nameInput ? nameInput.value.trim().slice( 0, 100 ) : '' );
				WoochatState.set( 'guest.email', emailInput ? emailInput.value.trim().slice( 0, 100 ) : '' );
				finish();
			} );
			promptEl.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' && e.target.tagName === 'INPUT' ) {
					e.preventDefault();
					continueBtn.click();
				}
			} );
			return promptEl;
		}

		function showGuestPrompt() {
			var promptEl = bindGuestPrompt();
			if ( ! promptEl ) {
				return false;
			}
			promptEl.hidden = false;
			views.empty_input.querySelector( '.woochat-widget__empty-state' ).hidden = true;
			setTimeout( function () {
				var nameInput = document.getElementById( 'woochat-guest-name' );
				if ( nameInput ) {
					nameInput.focus( { preventScroll: true } );
				}
			}, 50 );
			return true;
		}

		function updateInputDisabled( status ) {
			var isDisabled = status === 'closed';
			var textarea = footer.querySelector( '.woochat-widget__input' );
			textarea.disabled = isDisabled;
			footer.querySelector( '.woochat-widget__send-btn' ).disabled = isDisabled;
			footer.querySelector( '.woochat-widget__upload-btn' ).disabled = isDisabled;
			footer.querySelector( '.woochat-widget__input-area' ).classList.toggle( 'woochat-widget__input-area--disabled', isDisabled );
		}

		function formatFileSize( bytes ) {
			if ( bytes < 1024 ) {
				return bytes + ' B';
			}
			if ( bytes < 1024 * 1024 ) {
				return ( bytes / 1024 ).toFixed( 0 ) + ' KB';
			}
			return ( bytes / ( 1024 * 1024 ) ).toFixed( 1 ) + ' MB';
		}

		function renderStatusBar( session ) {
			var bar = footer.querySelector( '.woochat-widget__status-bar' );
			bar.innerHTML = '';
			bar.className = 'woochat-widget__status-bar';
			var status = session ? session.status : null;
			if ( ! session || ! session.id || status === 'open' && ! WoochatState.get( 'messages' ).length ) {
				bar.hidden = true;
				return;
			}
			bar.hidden = false;
			bar.classList.add( 'woochat-widget__status-bar--' + status );

			var label = document.createElement( 'span' );
			label.className = 'woochat-widget__status-bar-label';
			label.textContent = status === 'closed' ? ( STRINGS.closedNotice || '' ) : statusLabel( status );
			bar.appendChild( label );

			var action = null;
			if ( status === 'open' ) {
				action = document.createElement( 'button' );
				action.textContent = STRINGS.markAsResolved || '';
				action.addEventListener( 'click', function () {
					action.disabled = true;
					WoochatState.emit( 'change-status', 'pending_close' );
				} );
			} else if ( status === 'pending_close' && session.canConfirmClose ) {
				action = document.createElement( 'button' );
				action.textContent = STRINGS.confirmClose || '';
				action.addEventListener( 'click', function () {
					action.disabled = true;
					WoochatState.emit( 'change-status', 'closed' );
				} );
			} else if ( status === 'closed' ) {
				action = document.createElement( 'button' );
				action.textContent = STRINGS.reopenChat || '';
				action.addEventListener( 'click', function () {
					action.disabled = true;
					WoochatState.emit( 'change-status', 'open' );
				} );
			}
			if ( action ) {
				action.type = 'button';
				action.className = 'woochat-widget__button woochat-widget__status-action';
				bar.appendChild( action );
			}
		}

		function renderRatingPrompt( session ) {
			var el = footer.querySelector( '.woochat-widget__rating' );
			el.innerHTML = '';
			if ( ! CHAT_RATING_ENABLED || ! session || session.status !== 'closed' ) {
				el.hidden = true;
				return;
			}
			el.hidden = false;
			if ( session.rating === 0 || session.rating === 1 ) {
				var thanks = document.createElement( 'span' );
				thanks.className = 'woochat-widget__rating-thanks';
				thanks.appendChild( svg( null, ICONS.check, 16 ) );
				thanks.appendChild( document.createTextNode( STRINGS.thankYou || '' ) );
				el.appendChild( thanks );
				return;
			}

			var text = document.createElement( 'span' );
			text.className = 'woochat-widget__rating-text';
			text.textContent = STRINGS.rateChat || '';
			el.appendChild( text );

			var buttons = document.createElement( 'div' );
			buttons.className = 'woochat-widget__rating-buttons';
			[ [ 1, ICONS.thumbUp, STRINGS.thumbsUp ], [ 0, ICONS.thumbDown, STRINGS.thumbsDown ] ].forEach( function ( def ) {
				var btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = 'woochat-widget__rating-btn';
				btn.setAttribute( 'aria-label', def[ 2 ] || '' );
				btn.appendChild( svg( null, def[ 1 ], 22 ) );
				btn.addEventListener( 'click', function () {
					Array.prototype.forEach.call( buttons.children, function ( b ) {
						b.disabled = true;
					} );
					WoochatState.emit( 'submit-rating', def[ 0 ] );
				} );
				buttons.appendChild( btn );
			} );
			el.appendChild( buttons );
		}

		return {
			init: init,
			openPanel: openPanel,
			closePanel: closePanel,
			focusPanel: focusPanel,
			switchView: switchView,
			setDotBadge: setDotBadge,
			updateBubbleState: updateBubbleState,
			updateHeaderState: updateHeaderState,
			updateHeaderChatStatus: updateHeaderChatStatus,
			renderHistoryList: renderHistoryList,
			appendMessages: appendMessages,
			rerenderMessage: rerenderMessage,
			clearMessages: clearMessages,
			scrollToBottom: scrollToBottom,
			showTypingIndicator: showTypingIndicator,
			updateReadReceipts: updateReadReceipts,
			showGuestPrompt: showGuestPrompt,
			updateInputDisabled: updateInputDisabled,
			renderStatusBar: renderStatusBar,
			renderRatingPrompt: renderRatingPrompt,
			showInlineError: showInlineError,
		};
	})();

	/**
	 * REST API wrapper.
	 */
	var WoochatAPI = (function () {
		function buildHeaders( isJson ) {
			var headers = { 'X-WP-Nonce': NONCE };
			if ( isJson ) {
				headers[ 'Content-Type' ] = 'application/json';
			}
			var session = WoochatState.get( 'session' );
			if ( session && session.token ) {
				headers[ 'X-Woochat-Session' ] = session.token;
			}
			return headers;
		}

		function parse( text ) {
			try {
				return JSON.parse( text );
			} catch ( e ) {
				return null;
			}
		}

		function request( method, endpoint, body, onProgress ) {
			return new Promise( function ( resolve, reject ) {
				var xhr = new XMLHttpRequest();
				var isForm = typeof FormData !== 'undefined' && body instanceof FormData;
				xhr.open( method, REST_URL + endpoint, true );
				var headers = buildHeaders( ! isForm && !! body );
				Object.keys( headers ).forEach( function ( key ) {
					xhr.setRequestHeader( key, headers[ key ] );
				} );
				xhr.timeout = isForm ? REQUEST_TIMEOUT * 4 : REQUEST_TIMEOUT;
				xhr.withCredentials = true;
				if ( onProgress && xhr.upload ) {
					xhr.upload.onprogress = onProgress;
				}

				xhr.onload = function () {
					var data = parse( xhr.responseText );
					if ( xhr.status >= 200 && xhr.status < 300 ) {
						resolve( data || {} );
						return;
					}
					var err = { status: xhr.status, code: data && data.code ? data.code : 'error', message: STRINGS.somethingWentWrong || '' };
					if ( xhr.status === 401 || xhr.status === 403 ) {
						err.code = xhr.status === 401 ? 'unauthorized' : 'forbidden';
					} else if ( xhr.status === 404 ) {
						err.code = 'not_found';
					} else if ( xhr.status === 429 ) {
						err.code = 'rate_limited';
						err.message = STRINGS.rateLimited || err.message;
						err.retryAfter = data && data.data && data.data.retry_after_seconds ? parseInt( data.data.retry_after_seconds, 10 ) : 30;
					} else if ( xhr.status === 413 ) {
						err.message = STRINGS.fileTooLarge || err.message;
					} else if ( xhr.status === 415 ) {
						err.message = STRINGS.invalidFileType || err.message;
					}
					reject( err );
				};
				xhr.onerror = function () {
					reject( { code: 'network', message: STRINGS.somethingWentWrong || '' } );
				};
				xhr.ontimeout = function () {
					reject( { code: 'timeout', message: STRINGS.loadError || '' } );
				};
				xhr.send( body || null );
			} );
		}

		return {
			fetchSession: function () {
				return request( 'GET', 'sessions' );
			},
			createSession: function ( payload ) {
				return request( 'POST', 'sessions', JSON.stringify( payload || {} ) );
			},
			fetchMessages: function ( sessionId, since, perPage ) {
				var url = 'sessions/' + sessionId + '/messages?per_page=' + ( perPage || 50 );
				url += since ? '&since=' + since : '&order=asc';
				return request( 'GET', url );
			},
			sendMessage: function ( sessionId, payload ) {
				return request( 'POST', 'sessions/' + sessionId + '/messages', JSON.stringify( payload ) );
			},
			sendFile: function ( sessionId, formData, onProgress ) {
				return request( 'POST', 'sessions/' + sessionId + '/messages', formData, onProgress );
			},
			postStatus: function ( sessionId, status ) {
				return request( 'POST', 'sessions/' + sessionId + '/status', JSON.stringify( { status: status } ) );
			},
			postRead: function ( sessionId, upToMessageId ) {
				return request( 'POST', 'sessions/' + sessionId + '/read', JSON.stringify( { up_to_message_id: upToMessageId || 0 } ) );
			},
			postTyping: function ( sessionId, isTyping ) {
				return request( 'POST', 'sessions/' + sessionId + '/typing', JSON.stringify( { is_typing: !! isTyping } ) );
			},
			postRating: function ( sessionId, rating ) {
				return request( 'POST', 'sessions/' + sessionId + '/rating', JSON.stringify( { rating: rating } ) );
			},
			respondOrderCard: function ( sessionId, messageId, confirmed ) {
				return request( 'POST', 'sessions/' + sessionId + '/order-card/' + messageId, JSON.stringify( { confirmed: !! confirmed } ) );
			},
			fetchAgentStatus: function () {
				return request( 'GET', 'agents/status' );
			},
			fetchSessionStatus: function ( sessionId ) {
				return request( 'GET', 'sessions/' + sessionId + '/status' );
			},
			postPushSubscribe: function ( payload ) {
				return request( 'POST', 'push/subscribe', JSON.stringify( payload ) );
			},
		};
	})();

	/**
	 * Bounded polling: 4 s while the panel is open and visible, 20 s unread
	 * checks while it is closed, nothing while the tab is hidden, and a full
	 * stop after 10 minutes without interaction (resumed by any interaction
	 * or by the tab becoming visible again).
	 */
	var WoochatPolling = (function () {
		var timer = null;
		var errors = 0;
		var tick = 0;
		var inFlight = false;

		function mode() {
			if ( document.hidden ) {
				return 'hidden';
			}
			if ( Date.now() - WoochatState.get( 'lastActivity' ) > INACTIVITY_TIMEOUT ) {
				return 'dormant';
			}
			var session = WoochatState.get( 'session' );
			if ( WoochatState.get( 'isOpen' ) ) {
				return session && session.id ? 'active' : 'presence';
			}
			return session && session.id ? 'idle' : 'off';
		}

		function delay( m ) {
			var base = m === 'active' ? POLL_INTERVAL : IDLE_POLL_INTERVAL;
			return Math.min( base * Math.pow( 2, errors ), 60000 );
		}

		function schedule() {
			clearTimeout( timer );
			var m = mode();
			if ( m === 'hidden' || m === 'dormant' || m === 'off' ) {
				timer = null;
				return;
			}
			timer = setTimeout( run, delay( m ) );
		}

		function run() {
			if ( inFlight ) {
				schedule();
				return;
			}
			var m = mode();
			var session = WoochatState.get( 'session' );
			var p;
			tick++;
			inFlight = true;

			if ( m === 'active' ) {
				var messages = WoochatState.get( 'messages' ) || [];
				var lastId = 0;
				messages.forEach( function ( msg ) {
					var id = parseInt( msg.id, 10 );
					if ( id > lastId ) {
						lastId = id;
					}
				} );
				p = WoochatAPI.fetchMessages( session.id, lastId ).then( function ( res ) {
					var d = res && res.data ? res.data : null;
					if ( ! d ) {
						return;
					}
					if ( d.messages && d.messages.length ) {
						WoochatState.emit( 'new-messages', d.messages );
					}
					if ( d.session_status && d.session_status !== WoochatState.get( 'session.status' ) ) {
						WoochatState.emit( 'session-status', d.session_status );
					}
					if ( typeof d.last_read_message_id !== 'undefined' ) {
						WoochatState.set( 'presence.lastReadMessageId', parseInt( d.last_read_message_id, 10 ) || 0 );
					}
				} );
				if ( tick % 2 === 0 ) {
					p = p.then( function () {
						return WoochatAPI.fetchSessionStatus( session.id ).then( function ( res ) {
							var d = res && res.data ? res.data : null;
							if ( ! d ) {
								return;
							}
							WoochatState.set( 'presence.agentTyping', !! d.agent_is_typing );
							if ( typeof d.agent_online !== 'undefined' ) {
								WoochatState.set( 'presence.agentOnline', !! d.agent_online );
							}
							if ( typeof d.can_confirm_close !== 'undefined' ) {
								WoochatState.set( 'session.canConfirmClose', !! d.can_confirm_close );
							}
							if ( d.status && d.status !== WoochatState.get( 'session.status' ) ) {
								WoochatState.emit( 'session-status', d.status );
							}
						} );
					} );
				}
			} else if ( m === 'idle' ) {
				p = WoochatAPI.fetchSessionStatus( session.id ).then( function ( res ) {
					var d = res && res.data ? res.data : null;
					if ( ! d ) {
						return;
					}
					WoochatState.set( 'notifications.unreadCount', parseInt( d.unread_count, 10 ) || 0 );
					if ( typeof d.agent_online !== 'undefined' ) {
						WoochatState.set( 'presence.agentOnline', !! d.agent_online );
					}
					if ( d.status && d.status !== WoochatState.get( 'session.status' ) ) {
						WoochatState.emit( 'session-status', d.status );
					}
				} );
			} else if ( m === 'presence' ) {
				p = WoochatAPI.fetchAgentStatus().then( function ( res ) {
					var d = res && res.data ? res.data : null;
					if ( d ) {
						WoochatState.set( 'presence.agentOnline', !! d.team_online );
					}
				} );
			} else {
				inFlight = false;
				schedule();
				return;
			}

			p.then( function () {
				errors = 0;
			} ).catch( function ( err ) {
				errors = Math.min( errors + 1, 4 );
				if ( err && ( err.code === 'forbidden' || err.code === 'not_found' ) ) {
					// Session no longer valid (merged on login, deleted): bootstrap again.
					WoochatState.emit( 'session-invalid' );
				}
			} ).then( function () {
				inFlight = false;
				schedule();
			} );
		}

		function restart( immediate ) {
			errors = 0;
			clearTimeout( timer );
			if ( immediate ) {
				run();
			} else {
				schedule();
			}
		}

		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				clearTimeout( timer );
				timer = null;
			} else {
				touch();
				restart( true );
			}
		} );

		function ensure() {
			if ( ! timer && ! inFlight ) {
				schedule();
			}
		}

		return {
			restart: restart,
			ensure: ensure,
			stop: function () {
				clearTimeout( timer );
				timer = null;
			},
		};
	})();

	/**
	 * Push notification manager (inert unless the push feature is enabled and a
	 * VAPID key exists; delivery is not implemented in this build).
	 */
	var WoochatPush = (function () {
		function init() {
			if ( ! PUSH_ENABLED || ! VAPID_PUBLIC_KEY || ! ( 'Notification' in window ) ) {
				return;
			}
			WoochatState.on( 'panel-open', function () {
				var asked = false;
				try {
					asked = localStorage.getItem( 'woochat_push_asked' ) === '1';
				} catch ( e ) {
					// Storage may be unavailable.
				}
				if ( Notification.permission === 'default' && ! asked ) {
					try {
						localStorage.setItem( 'woochat_push_asked', '1' );
					} catch ( e ) {
						// Storage may be unavailable.
					}
					Notification.requestPermission().then( function ( permission ) {
						if ( permission === 'granted' ) {
							subscribe();
						}
					} );
				} else if ( Notification.permission === 'granted' ) {
					subscribe();
				}
			} );
		}

		function subscribe() {
			var session = WoochatState.get( 'session' );
			if ( ! PUSH_SW_URL || ! ( 'serviceWorker' in navigator ) || ! session || ! session.id ) {
				return;
			}
			navigator.serviceWorker.register( PUSH_SW_URL, { scope: '/' } )
				.then( function ( registration ) {
					return registration.pushManager.subscribe( {
						userVisibleOnly: true,
						applicationServerKey: urlBase64ToUint8Array( VAPID_PUBLIC_KEY ),
					} );
				} )
				.then( function ( subscription ) {
					return WoochatAPI.postPushSubscribe( {
						session_id: session.id,
						subscription: {
							endpoint: subscription.endpoint,
							keys: subscription.toJSON().keys,
						},
					} );
				} )
				.catch( function () {
					// Silently fail on push subscription errors.
				} );
		}

		function urlBase64ToUint8Array( base64String ) {
			var padding = '='.repeat( ( 4 - base64String.length % 4 ) % 4 );
			var base64 = ( base64String + padding ).replace( /-/g, '+' ).replace( /_/g, '/' );
			var rawData = window.atob( base64 );
			var outputArray = new Uint8Array( rawData.length );
			for ( var i = 0; i < rawData.length; ++i ) {
				outputArray[ i ] = rawData.charCodeAt( i );
			}
			return outputArray;
		}

		return { init: init };
	})();

	/**
	 * File upload validation.
	 */
	var WoochatFiles = (function () {
		function validate( file ) {
			if ( file.size > UPLOAD_MAX_SIZE || file.size <= 0 ) {
				return { valid: false, error: STRINGS.fileTooLarge || '' };
			}
			var ext = ( file.name.split( '.' ).pop() || '' ).toLowerCase();
			if ( ALLOWED_EXTENSIONS.length && ALLOWED_EXTENSIONS.indexOf( ext ) === -1 ) {
				return { valid: false, error: STRINGS.invalidFileType || '' };
			}
			if ( file.type && ALLOWED_TYPES.length && ALLOWED_TYPES.indexOf( file.type ) === -1 ) {
				return { valid: false, error: STRINGS.invalidFileType || '' };
			}
			return { valid: true };
		}
		return { validate: validate };
	})();

	/**
	 * Main initialization.
	 */
	function init() {
		if ( ! WoochatUI.init() ) {
			return;
		}
		WoochatPush.init();

		try {
			var storedGuest = JSON.parse( sessionStorage.getItem( 'woochat_guest' ) || 'null' );
			if ( storedGuest && typeof storedGuest === 'object' ) {
				WoochatState.set( 'guest.name', storedGuest.name || '' );
				WoochatState.set( 'guest.email', storedGuest.email || '' );
				WoochatState.set( 'guest.promptShown', !! storedGuest.promptShown );
			}
		} catch ( e ) {
			// Storage may be unavailable.
		}

		var typingTimer = null;
		var typingSentAt = 0;
		var sessionLoaded = false;

		function dispatchUnread( count ) {
			document.dispatchEvent( new CustomEvent( 'woochat:unread', { detail: { count: count } } ) );
		}

		function applyStatus( status ) {
			var session = WoochatState.get( 'session' );
			WoochatUI.updateInputDisabled( status );
			WoochatUI.updateHeaderChatStatus( session && session.id ? status : null );
			WoochatUI.renderStatusBar( session );
			WoochatUI.renderRatingPrompt( session );
		}

		function setSession( data ) {
			if ( ! data ) {
				WoochatState.set( 'session', null );
				applyStatus( null );
				return;
			}
			var current = WoochatState.get( 'session' ) || {};
			var session = {
				id: parseInt( data.id, 10 ) || null,
				token: data.token || current.token || '',
				status: data.status || 'open',
				guestName: data.guest_name || current.guestName || '',
				guestEmail: data.guest_email || current.guestEmail || '',
				rating: data.rating === 0 || data.rating === 1 ? data.rating : null,
				canConfirmClose: !! data.can_confirm_close,
			};
			WoochatState.set( 'session', session );
			applyStatus( session.status );
			WoochatPolling.restart();
		}

		function showMessages( messages ) {
			WoochatState.set( 'messages', messages || [] );
			WoochatUI.clearMessages();
			if ( messages && messages.length ) {
				WoochatUI.appendMessages( messages );
			}
			WoochatState.set( 'currentView', 'active_chat' );
			WoochatUI.scrollToBottom();
			var lastRead = 0;
			( messages || [] ).forEach( function ( msg ) {
				if ( msg.sender_type === 'customer' && msg.read_at && parseInt( msg.id, 10 ) > lastRead ) {
					lastRead = parseInt( msg.id, 10 );
				}
			} );
			WoochatState.set( 'presence.lastReadMessageId', lastRead );
		}

		function markReadIfOpen() {
			var session = WoochatState.get( 'session' );
			if ( ! session || ! session.id || ! WoochatState.get( 'isOpen' ) || ! READ_RECEIPTS_ENABLED ) {
				return;
			}
			var messages = WoochatState.get( 'messages' ) || [];
			var last = 0;
			messages.forEach( function ( msg ) {
				var id = parseInt( msg.id, 10 );
				if ( id > last ) {
					last = id;
				}
			} );
			WoochatState.set( 'notifications.unreadCount', 0 );
			WoochatAPI.postRead( session.id, last ).catch( function () {} );
		}

		function showEmpty() {
			WoochatState.set( 'messages', [] );
			WoochatUI.clearMessages();
			WoochatState.set( 'currentView', 'empty_input' );
			var session = WoochatState.get( 'session' );
			var promptShown = WoochatState.get( 'guest.promptShown' );
			if ( GUEST_PROMPT_ENABLED && ! promptShown && ( ! session || ! session.guestName ) && WoochatUI.showGuestPrompt() ) {
				return;
			}
			WoochatUI.focusPanel();
		}

		function loadSession() {
			WoochatState.set( 'currentView', 'loading' );
			return WoochatAPI.fetchSession().then( function ( res ) {
				var d = res && res.data ? res.data : {};
				sessionLoaded = true;
				if ( d.greeting ) {
					STRINGS.onlineGreeting = d.greeting;
				}
				if ( d.offline_message ) {
					STRINGS.offlineMessage = d.offline_message;
				}
				if ( typeof d.agent_online !== 'undefined' ) {
					WoochatState.set( 'presence.agentOnline', !! d.agent_online );
				}
				WoochatUI.updateHeaderState( WoochatState.get( 'presence.agentOnline' ) );
				WoochatState.set( 'history', d.history || [] );

				if ( d.session && d.session.id ) {
					setSession( d.session );
					showMessages( d.messages || [] );
					WoochatState.set( 'notifications.unreadCount', parseInt( d.unread_count, 10 ) || 0 );
					markReadIfOpen();
					WoochatUI.focusPanel();
				} else if ( d.history && d.history.length ) {
					setSession( null );
					WoochatUI.renderHistoryList( d.history );
					WoochatState.set( 'currentView', 'history_list' );
				} else {
					setSession( null );
					showEmpty();
				}
			} ).catch( function () {
				WoochatState.set( 'currentView', 'error' );
			} );
		}

		function ensureSession() {
			var session = WoochatState.get( 'session' );
			if ( session && session.id ) {
				return Promise.resolve( session );
			}
			var guest = WoochatState.get( 'guest' );
			return WoochatAPI.createSession( {
				guest_name: guest.name || '',
				guest_email: guest.email || '',
			} ).then( function ( res ) {
				var d = res && res.data ? res.data : null;
				if ( ! d || ! d.session || ! d.session.id ) {
					throw { code: 'error', message: STRINGS.somethingWentWrong || '' };
				}
				setSession( d.session );
				if ( d.messages && d.messages.length ) {
					showMessages( d.messages );
				} else {
					WoochatState.set( 'currentView', 'active_chat' );
				}
				return WoochatState.get( 'session' );
			} );
		}

		function upsertMessage( msg ) {
			var all = WoochatState.get( 'messages' ) || [];
			var idx = -1;
			for ( var i = 0; i < all.length; i++ ) {
				if ( ( msg.tempId && all[ i ].tempId === msg.tempId ) || ( msg.id && all[ i ].id === msg.id ) ) {
					idx = i;
					break;
				}
			}
			if ( idx === -1 ) {
				all.push( msg );
			} else {
				all[ idx ] = msg;
			}
			WoochatState.set( 'messages', all );
			WoochatUI.appendMessages( [ msg ] );
		}

		WoochatState.on( 'change:currentView', function ( view ) {
			WoochatUI.switchView( view );
		} );

		WoochatState.on( 'change:notifications.unreadCount', function ( count ) {
			count = parseInt( count, 10 ) || 0;
			WoochatUI.setDotBadge( WoochatState.get( 'isOpen' ) ? 0 : count );
			dispatchUnread( WoochatState.get( 'isOpen' ) ? 0 : count );
		} );

		WoochatState.on( 'change:presence.agentOnline', function ( agentOnline ) {
			WoochatUI.updateBubbleState();
			WoochatUI.updateHeaderState( agentOnline );
		} );

		WoochatState.on( 'change:presence.agentTyping', function ( isTyping ) {
			WoochatUI.showTypingIndicator( isTyping );
		} );

		WoochatState.on( 'change:presence.lastReadMessageId', function ( id ) {
			if ( READ_RECEIPTS_ENABLED ) {
				WoochatUI.updateReadReceipts( id );
			}
		} );

		WoochatState.on( 'change:session.canConfirmClose', function () {
			applyStatus( WoochatState.get( 'session.status' ) );
		} );

		WoochatState.on( 'session-status', function ( status ) {
			WoochatState.set( 'session.status', status );
			applyStatus( status );
			if ( status === 'closed' ) {
				WoochatState.set( 'presence.agentTyping', false );
			}
		} );

		WoochatState.on( 'session-invalid', function () {
			WoochatPolling.stop();
			setSession( null );
			if ( WoochatState.get( 'isOpen' ) ) {
				loadSession();
			}
		} );

		WoochatState.on( 'retry-load', function () {
			touch();
			loadSession();
		} );

		WoochatState.on( 'start-new', function () {
			touch();
			setSession( null );
			showEmpty();
		} );

		WoochatState.on( 'open-history', function ( item ) {
			touch();
			WoochatState.set( 'currentView', 'loading' );
			var id = parseInt( item.session_id || item.id, 10 );
			setSession( { id: id, status: item.status || 'closed' } );
			WoochatAPI.fetchMessages( id, 0, 50 ).then( function ( res ) {
				var d = res && res.data ? res.data : {};
				if ( d.session_status ) {
					WoochatState.set( 'session.status', d.session_status );
				}
				showMessages( d.messages || [] );
				applyStatus( WoochatState.get( 'session.status' ) );
				markReadIfOpen();
			} ).catch( function () {
				WoochatState.set( 'currentView', 'error' );
			} );
		} );

		WoochatState.on( 'change-status', function ( status ) {
			var session = WoochatState.get( 'session' );
			if ( ! session || ! session.id ) {
				return;
			}
			touch();
			WoochatAPI.postStatus( session.id, status ).then( function ( res ) {
				var d = res && res.data ? res.data : {};
				WoochatState.emit( 'session-status', d.status || status );
				if ( d.system_message && d.system_message.content ) {
					upsertMessage( d.system_message.id ? d.system_message : {
						id: 'sys-' + Date.now(),
						sender_type: 'system',
						type: 'system_event',
						content: d.system_message.content,
						created_at: new Date().toISOString(),
					} );
				}
				WoochatUI.focusPanel();
			} ).catch( function ( err ) {
				WoochatUI.showInlineError( err && err.message ? err.message : ( STRINGS.somethingWentWrong || '' ) );
				applyStatus( session.status );
			} );
		} );

		WoochatState.on( 'submit-rating', function ( value ) {
			var session = WoochatState.get( 'session' );
			if ( ! session || ! session.id ) {
				return;
			}
			touch();
			WoochatAPI.postRating( session.id, value ).then( function () {
				WoochatState.set( 'session.rating', value );
				WoochatUI.renderRatingPrompt( WoochatState.get( 'session' ) );
			} ).catch( function ( err ) {
				WoochatUI.showInlineError( err && err.message ? err.message : '' );
				WoochatUI.renderRatingPrompt( session );
			} );
		} );

		WoochatState.on( 'order-card-respond', function ( data ) {
			var session = WoochatState.get( 'session' );
			if ( ! session || ! session.id ) {
				return;
			}
			touch();
			WoochatAPI.respondOrderCard( session.id, data.messageId, data.confirmed ).then( function ( res ) {
				var d = res && res.data ? res.data : {};
				var all = WoochatState.get( 'messages' ) || [];
				all.forEach( function ( msg ) {
					if ( msg.id === data.messageId ) {
						msg.metadata = Object.assign( {}, msg.metadata || {}, { response: d.response || ( data.confirmed ? 'confirmed' : 'rejected' ) } );
						WoochatUI.rerenderMessage( msg );
					}
				} );
				if ( d.message ) {
					upsertMessage( d.message );
				}
			} ).catch( function ( err ) {
				WoochatUI.showInlineError( err && err.message ? err.message : '' );
				var all = WoochatState.get( 'messages' ) || [];
				all.forEach( function ( msg ) {
					if ( msg.id === data.messageId ) {
						WoochatUI.rerenderMessage( msg );
					}
				} );
			} );
		} );

		WoochatState.on( 'new-messages', function ( newMessages ) {
			var existing = WoochatState.get( 'messages' ) || [];
			var idMap = {};
			existing.forEach( function ( m ) {
				idMap[ m.id ] = true;
			} );
			var fresh = [];
			newMessages.forEach( function ( m ) {
				if ( ! idMap[ m.id ] ) {
					existing.push( m );
					idMap[ m.id ] = true;
					fresh.push( m );
				}
			} );
			if ( ! fresh.length ) {
				return;
			}
			WoochatState.set( 'messages', existing );
			WoochatUI.appendMessages( fresh );
			var hasAgent = fresh.some( function ( m ) {
				return m.sender_type === 'agent';
			} );
			if ( hasAgent ) {
				WoochatState.set( 'presence.agentTyping', false );
				if ( WoochatState.get( 'isOpen' ) && ! document.hidden ) {
					markReadIfOpen();
				}
			}
		} );

		WoochatState.on( 'typing', function () {
			var session = WoochatState.get( 'session' );
			if ( ! TYPING_ENABLED || ! session || ! session.id || session.status === 'closed' ) {
				return;
			}
			var now = Date.now();
			if ( now - typingSentAt > 3000 ) {
				typingSentAt = now;
				WoochatAPI.postTyping( session.id, true ).catch( function () {} );
			}
			clearTimeout( typingTimer );
			typingTimer = setTimeout( function () {
				typingSentAt = 0;
				WoochatAPI.postTyping( session.id, false ).catch( function () {} );
			}, 4000 );
		} );

		WoochatState.on( 'send-message', function ( data ) {
			clearTimeout( typingTimer );
			typingSentAt = 0;
			var tempId = '-' + Date.now();
			var optimistic = {
				id: tempId,
				tempId: tempId,
				sender_type: 'customer',
				type: 'text',
				content: data.content,
				created_at: new Date().toISOString(),
				_state: 'sending',
			};
			WoochatState.set( 'currentView', 'active_chat' );
			upsertMessage( optimistic );
			WoochatUI.scrollToBottom();

			ensureSession().then( function ( session ) {
				var payload = { content: data.content, type: 'text' };
				var guest = WoochatState.get( 'guest' );
				if ( guest.name && ! session.guestName ) {
					payload.guest_name = guest.name;
				}
				if ( guest.email && ! session.guestEmail ) {
					payload.guest_email = guest.email;
				}
				var others = ( WoochatState.get( 'messages' ) || [] ).filter( function ( m ) {
					return m.tempId !== tempId && m.sender_type === 'customer';
				} );
				if ( ! others.length && PAGE_CONTEXT ) {
					payload.metadata = PAGE_CONTEXT;
				}
				return WoochatAPI.sendMessage( session.id, payload );
			} ).then( function ( res ) {
				var d = res && res.data ? res.data : {};
				var serverMsg = d.message || {};
				upsertMessage( Object.assign( {}, optimistic, serverMsg, { tempId: tempId, _state: null } ) );
				if ( d.session_status ) {
					WoochatState.emit( 'session-status', d.session_status );
				} else {
					applyStatus( WoochatState.get( 'session.status' ) );
				}
			} ).catch( function ( err ) {
				upsertMessage( Object.assign( {}, optimistic, { _state: 'failed' } ) );
				WoochatUI.showInlineError( err && err.message ? err.message : ( STRINGS.somethingWentWrong || '' ) );
			} );
		} );

		WoochatState.on( 'send-file', function ( data ) {
			var file = data.file;
			var tempId = '-' + Date.now();
			var optimistic = {
				id: tempId,
				tempId: tempId,
				sender_type: 'customer',
				type: file.type && file.type.indexOf( 'image/' ) === 0 ? 'image' : 'file',
				content: file.name,
				file_path: URL.createObjectURL( file ),
				file_name: file.name,
				file_size: file.size,
				created_at: new Date().toISOString(),
				_state: 'sending',
				_file: file,
			};
			WoochatState.set( 'currentView', 'active_chat' );
			upsertMessage( optimistic );
			WoochatUI.scrollToBottom();

			ensureSession().then( function ( session ) {
				var formData = new FormData();
				formData.append( 'file', file );
				formData.append( 'content', file.name );
				return WoochatAPI.sendFile( session.id, formData );
			} ).then( function ( res ) {
				var d = res && res.data ? res.data : {};
				upsertMessage( Object.assign( {}, optimistic, d.message || {}, { tempId: tempId, _state: null, _file: null } ) );
			} ).catch( function ( err ) {
				upsertMessage( Object.assign( {}, optimistic, { _state: 'failed' } ) );
				WoochatUI.showInlineError( err && err.message ? err.message : ( STRINGS.somethingWentWrong || '' ) );
			} );
		} );

		WoochatState.on( 'retry-message', function ( tempId ) {
			var all = WoochatState.get( 'messages' ) || [];
			var msg = null;
			for ( var i = 0; i < all.length; i++ ) {
				if ( all[ i ].tempId === tempId ) {
					msg = all.splice( i, 1 )[ 0 ];
					break;
				}
			}
			if ( ! msg ) {
				return;
			}
			WoochatState.set( 'messages', all );
			var el = document.querySelector( '#woochat-widget-root [data-message-id="' + tempId + '"]' );
			if ( el ) {
				el.remove();
			}
			touch();
			if ( msg._file ) {
				WoochatState.emit( 'send-file', { file: msg._file } );
			} else {
				WoochatState.emit( 'send-message', { content: msg.content, type: 'text' } );
			}
		} );

		WoochatState.on( 'panel-open', function () {
			WoochatUI.setDotBadge( 0 );
			dispatchUnread( 0 );
			if ( ! sessionLoaded ) {
				loadSession();
			} else {
				var view = WoochatState.get( 'currentView' );
				if ( view === 'loading' || view === 'error' ) {
					loadSession();
				} else {
					markReadIfOpen();
					WoochatUI.focusPanel();
				}
			}
			WoochatPolling.restart( sessionLoaded );
		} );

		WoochatState.on( 'panel-close', function () {
			clearTimeout( typingTimer );
			WoochatPolling.restart();
		} );

		// Initial render of static header/greeting text.
		WoochatUI.updateHeaderState( WoochatState.get( 'presence.agentOnline' ) );
		applyStatus( null );

		// Bootstrap silently when a session is known to exist (cookie/user), so the
		// unread dot works before the panel was ever opened on this page.
		if ( D.initialView === 'active_chat' ) {
			WoochatAPI.fetchSession().then( function ( res ) {
				var d = res && res.data ? res.data : {};
				if ( WoochatState.get( 'isOpen' ) || sessionLoaded ) {
					return;
				}
				if ( d.session && d.session.id ) {
					sessionLoaded = true;
					setSession( d.session );
					WoochatState.set( 'history', d.history || [] );
					showMessages( d.messages || [] );
					WoochatState.set( 'notifications.unreadCount', parseInt( d.unread_count, 10 ) || 0 );
					if ( typeof d.agent_online !== 'undefined' ) {
						WoochatState.set( 'presence.agentOnline', !! d.agent_online );
					}
				}
			} ).catch( function () {} );
		}

		window.WooChat = {
			open: WoochatUI.openPanel,
			close: WoochatUI.closePanel,
			toggle: function () {
				if ( WoochatState.get( 'isOpen' ) ) {
					WoochatUI.closePanel();
				} else {
					WoochatUI.openPanel();
				}
			},
			isOpen: function () {
				return !! WoochatState.get( 'isOpen' );
			},
			getUnreadCount: function () {
				return WoochatState.get( 'isOpen' ) ? 0 : ( parseInt( WoochatState.get( 'notifications.unreadCount' ), 10 ) || 0 );
			},
		};
		document.addEventListener( 'nabta:chat-open', WoochatUI.openPanel );
		document.dispatchEvent( new CustomEvent( 'woochat:ready' ) );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
})();
